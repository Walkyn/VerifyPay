package com.verifypay

import android.annotation.SuppressLint
import android.app.Notification
import android.app.NotificationChannel
import android.app.NotificationManager
import android.app.PendingIntent
import android.content.ComponentName
import android.content.Context
import android.content.Intent
import android.os.Build
import android.os.PowerManager
import android.service.notification.NotificationListenerService
import android.service.notification.StatusBarNotification
import android.util.Log
import androidx.core.app.NotificationCompat
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.launch
import java.text.SimpleDateFormat
import java.util.*
import java.util.regex.Pattern
import java.util.Timer
import java.util.TimerTask

class NotificationListener : NotificationListenerService() {

    private val TAG = "VerifyPayListener"
    private val FOREGROUND_ID = 2001
    private val CHANNEL_ID = "verify_pay_service"

    private val targetApps = listOf("yape")
    private val coroutineScope = CoroutineScope(Dispatchers.IO)
    private var notificationUpdateTimer: Timer? = null
    private var currentNotificationState = "activo"

    companion object {
        private var instance: NotificationListener? = null
        fun getInstance(): NotificationListener? = instance
    }

    override fun onCreate() {
        super.onCreate()
    }

    override fun onListenerConnected() {
        super.onListenerConnected()

        val prefs = applicationContext.getSharedPreferences("verify_pay_login", android.content.Context.MODE_PRIVATE)
        val isLoggedIn = prefs.getBoolean("is_logged_in", false)

        if (!isLoggedIn) {
            try {
                stopForeground(true)
            } catch (e: Exception) {
                // Ignorar error
            }
            stopSelf()
            return
        }

        instance = this
        currentNotificationState = "activo"

        startAsForegroundService()
        sendServiceStatusBroadcast(true)
        checkBatteryOptimizationStatus()
    }

    override fun onListenerDisconnected() {
        super.onListenerDisconnected()

        updateForegroundNotification("cerrada")
        sendServiceStatusBroadcast(false)

        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.N) {
            try {
                requestRebind(ComponentName(this, NotificationListener::class.java))
            } catch (e: Exception) {
                // Ignorar error de reconexión
            }
        }

        try {
            startAsForegroundService()
            android.os.Handler(android.os.Looper.getMainLooper()).postDelayed({
                sendServiceStatusBroadcast(true)
                updateForegroundNotification("minimizada")
            }, 2000)
        } catch (e: Exception) {
            // Ignorar error
        }
    }

    override fun onDestroy() {
        super.onDestroy()

        try {
            stopForeground(true)
            stopNotificationUpdateTimer()
            instance = null
            sendFinalInactiveStatusToServer()
            sendServiceStatusBroadcast(false)
        } catch (e: Exception) {
            // Ignorar errores en destrucción
        }
    }

    override fun onStartCommand(intent: Intent?, flags: Int, startId: Int): Int {
        val prefs = applicationContext.getSharedPreferences("verify_pay_login", android.content.Context.MODE_PRIVATE)
        val isLoggedIn = prefs.getBoolean("is_logged_in", false)

        if (!isLoggedIn) {
            stopSelf()
            return START_NOT_STICKY
        }

        try {
            startAsForegroundService()
        } catch (e: Exception) {
            // Ignorar error
        }

        return START_STICKY
    }

    private fun keepServiceAlive() {
        try {
            updateForegroundNotification()
        } catch (e: Exception) {
            // Ignorar error
        }
    }

    private fun updateForegroundNotification(estado: String = "activo") {
        try {
            val timestamp = SimpleDateFormat("HH:mm:ss", Locale.getDefault()).format(Date())
            val notificationManager = getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager

            val intent = Intent(this, MainActivity::class.java).apply {
                flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK
            }
            val pendingIntent = PendingIntent.getActivity(
                this, 0, intent,
                PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
            )

            val (title, content, icon, color) = when (estado) {
                "activo" -> Tuple4(
                    "VerifyPay - Servicio Activo",
                    "Servicio Activo",
                    android.R.drawable.ic_dialog_info,
                    android.graphics.Color.parseColor("#4CAF50")
                )
                "minimizada" -> Tuple4(
                    "VerifyPay - App Minimizada",
                    "Funcionando en segundo plano - $timestamp",
                    android.R.drawable.ic_dialog_alert,
                    android.graphics.Color.parseColor("#FF9800")
                )
                "cerrada" -> Tuple4(
                    "VerifyPay - Servicio Desconectado",
                    "App cerrada - Servicio inactivo - $timestamp",
                    android.R.drawable.ic_dialog_alert,
                    android.graphics.Color.parseColor("#F44336")
                )
                else -> Tuple4(
                    "VerifyPay - Estado Desconocido",
                    "Verificando estado - $timestamp",
                    android.R.drawable.ic_dialog_info,
                    android.graphics.Color.parseColor("#2196F3")
                )
            }

            val notification = NotificationCompat.Builder(this, CHANNEL_ID)
                .setContentTitle(title)
                .setContentText(content)
                .setSmallIcon(icon)
                .setContentIntent(pendingIntent)
                .setOngoing(true)
                .setAutoCancel(false)
                .setPriority(NotificationCompat.PRIORITY_LOW)
                .setColor(color)
                .build()

            notificationManager.notify(FOREGROUND_ID, notification)

        } catch (e: Exception) {
            Log.e(TAG, "Error actualizando notificación", e)
        }
    }

    private data class Tuple4<A, B, C, D>(val first: A, val second: B, val third: C, val fourth: D)

    fun updateNotificationStatus(estado: String) {
        // El servicio maneja su propio estado
    }

    @SuppressLint("ForegroundServiceType")
    private fun startAsForegroundService() {
        val channelId = "verify_pay_service"
        val channelName = "VerifyPay Service"

        val notificationManager = getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager
        val channel = NotificationChannel(
            channelId,
            channelName,
            NotificationManager.IMPORTANCE_LOW
        ).apply {
            description = "Servicio de monitoreo de transacciones VerifyPay"
            setShowBadge(false)
            enableVibration(false)
            setSound(null, null)
        }
        notificationManager.createNotificationChannel(channel)

        val intent = Intent(this, MainActivity::class.java).apply {
            flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK
        }
        val pendingIntent = PendingIntent.getActivity(
            this, 0, intent,
            PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
        )

        val notification = NotificationCompat.Builder(this, channelId)
            .setContentTitle("VerifyPay - Servicio Activo")
            .setContentText("Servicio Activo")
            .setSmallIcon(android.R.drawable.ic_dialog_info)
            .setColor(android.graphics.Color.parseColor("#4CAF50"))
            .setContentIntent(pendingIntent)
            .setOngoing(true)
            .setAutoCancel(false)
            .setPriority(NotificationCompat.PRIORITY_LOW)
            .setForegroundServiceBehavior(NotificationCompat.FOREGROUND_SERVICE_IMMEDIATE)
            .build()

        try {
            startForeground(FOREGROUND_ID, notification)
            startNotificationUpdateTimer()
        } catch (e: Exception) {
            Log.e(TAG, "Error iniciando servicio foreground", e)
        }
    }

    private fun createServiceChannel() {
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
            val channel = NotificationChannel(
                CHANNEL_ID,
                "VerifyPay Service",
                NotificationManager.IMPORTANCE_LOW
            ).apply {
                description = "Servicio de captura de notificaciones"
                setShowBadge(false)
            }
            getSystemService(NotificationManager::class.java)?.createNotificationChannel(channel)
        }
    }

    override fun onNotificationPosted(sbn: StatusBarNotification?) {
        try {
            sbn?.let { notification ->
                val packageName = notification.packageName

                if (packageName == this.packageName) {
                    return
                }

                if (!isTargetApp(packageName)) {
                    return
                }

                val extras = notification.notification?.extras ?: return

                val title = extras.getString(Notification.EXTRA_TITLE) ?: "Sin título"
                val text = extras.getCharSequence(Notification.EXTRA_TEXT)?.toString()
                val bigText = extras.getCharSequence(Notification.EXTRA_BIG_TEXT)?.toString()

                val finalText = when {
                    !bigText.isNullOrBlank() -> bigText
                    !text.isNullOrBlank() -> text
                    else -> "Sin contenido"
                }

                if (isIgnorableNotification(packageName, title, finalText)) {
                    return
                }

                val timestamp = SimpleDateFormat("dd/MM/yyyy HH:mm:ss", Locale.getDefault()).format(Date())

                if (isPaymentRelatedNotification(title, finalText)) {
                    val transactionData = extractTransactionData(packageName, title, finalText, timestamp)
                    if (transactionData != null) {
                        enviarTransaccionAlServidor(transactionData)
                    }
                }

                try {
                    cancelNotification(notification.key)
                } catch (e: Exception) {
                    // Ignorar error
                }

                keepServiceAlive()

            }

        } catch (e: Exception) {
            Log.e(TAG, "Error procesando notificación", e)
        }
    }

    private fun isPaymentRelatedNotification(title: String, text: String): Boolean {
        val combinedText = "$title $text".lowercase()

        val yapePaymentPatterns = listOf(
            "confirmación de pago",
            "confirmacion de pago",
            "te envió un pago",
            "te envio un pago",
            "el cód. de seguridad es",
            "el cod. de seguridad es",
            "el código de seguridad es",
            "el codigo de seguridad es",
            "confirmación de pago.*te envió.*pago por s/",
            "confirmacion de pago.*te envio.*pago por s/"
        )

        val hasYapePattern = yapePaymentPatterns.any { combinedText.contains(it) }
        if (hasYapePattern) {
            return true
        }

        val paymentKeywords = listOf(
            "s/", "soles", "pago", "payment", "transferencia", "transfer",
            "dinero", "money", "recibiste", "received", "enviado", "sent",
            "yape", "plata", "cash", "efectivo", "depósito", "deposit",
            "confirmación", "confirmacion", "clave", "código", "codigo"
        )

        val hasPaymentKeyword = paymentKeywords.any { combinedText.contains(it) }
        val hasNumbers = combinedText.matches(Regex(".*\\d+.*"))
        val hasAmountPattern = combinedText.matches(Regex(".*s/\\s*\\d+.*", RegexOption.IGNORE_CASE))

        return hasPaymentKeyword && (hasNumbers || hasAmountPattern)
    }

    private fun extractTransactionData(packageName: String, title: String, text: String, timestamp: String): TransactionData? {
        try {
            val combinedText = "$title $text"

            val isYapeContent = combinedText.contains("Confirmación de Pago", ignoreCase = true) &&
                combinedText.contains("te envió un pago", ignoreCase = true)

            if (packageName.contains("yape", ignoreCase = true) || isYapeContent) {
                return extractYapeTransactionData(combinedText, timestamp)
            }

            return extractGenericTransactionData(packageName, title, text, combinedText, timestamp)

        } catch (e: Exception) {
            Log.e(TAG, "Error extrayendo datos de transacción", e)
            return null
        }
    }

    private fun extractYapeTransactionData(combinedText: String, timestamp: String): TransactionData? {
        try {
            val codigoPattern = Pattern.compile("El cód\\. de seguridad es:\\s*(\\d+)", Pattern.CASE_INSENSITIVE)
            val codigoMatcher = codigoPattern.matcher(combinedText)
            val codigoSeguridad = if (codigoMatcher.find()) {
                codigoMatcher.group(1) ?: "SIN_CODIGO"
            } else {
                "SIN_CODIGO"
            }

            val nombrePattern = Pattern.compile("Confirmación de Pago\\s+([^.]+?)\\s+te envió", Pattern.CASE_INSENSITIVE)
            val nombreMatcher = nombrePattern.matcher(combinedText)
            val nombreTransferidor = if (nombreMatcher.find()) {
                val nombre = nombreMatcher.group(1)?.trim() ?: "Usuario Yape"
                nombre.replace(Regex("[^a-zA-ZÀ-ÿ\\s.]"), "").trim()
            } else {
                // Patrón alternativo para casos donde el nombre viene después de "Confirmación de Pago"
                val altPattern = Pattern.compile("Confirmación de Pago\\s+([A-Za-zÀ-ÿ][A-Za-zÀ-ÿ\\s.]{2,50}?)\\s+te envió", Pattern.CASE_INSENSITIVE)
                val altMatcher = altPattern.matcher(combinedText)
                if (altMatcher.find()) {
                    val nombre = altMatcher.group(1)?.trim() ?: "Usuario Yape"
                    nombre.replace(Regex("\\s+"), " ").replace(Regex("[^a-zA-ZÀ-ÿ\\s.]"), "").trim()
                } else {
                    // Patrón de respaldo para nombres que terminan con punto
                    val lastPattern = Pattern.compile("([A-Za-zÀ-ÿ][A-Za-zÀ-ÿ\\s.]{2,50}?)\\s+te envió", Pattern.CASE_INSENSITIVE)
                    val lastMatcher = lastPattern.matcher(combinedText)
                    if (lastMatcher.find()) {
                        val nombre = lastMatcher.group(1)?.trim() ?: "Usuario Yape"
                        nombre.replace(Regex("\\s+"), " ").replace(Regex("[^a-zA-ZÀ-ÿ\\s.]"), "").trim()
                    } else "Usuario Yape"
                }
            }

            val montoPatterns = listOf(
                Pattern.compile("por\\s+S/\\s*([0-9]+(?:[.,]\\d{1,2})?)", Pattern.CASE_INSENSITIVE),
                Pattern.compile("S/\\s*([0-9]+(?:[.,]\\d{1,2})?)", Pattern.CASE_INSENSITIVE),
                Pattern.compile("pago.*?([0-9]+[.,]\\d{1,2})", Pattern.CASE_INSENSITIVE),
                Pattern.compile("pago.*?([0-9]+)(?!\\d)", Pattern.CASE_INSENSITIVE)
            )

            var monto = "0.00"
            for (pattern in montoPatterns) {
                val matcher = pattern.matcher(combinedText)
                if (matcher.find()) {
                    val montoStr = matcher.group(1)?.replace(",", ".") ?: "0.00"
                    monto = if (!montoStr.contains(".")) {
                        "$montoStr.00"
                    } else montoStr
                    break
                }
            }

            if (monto == "0.00") {
                return null
            }

            val timestampParts = timestamp.split(" ")
            val fecha = if (timestampParts.isNotEmpty()) timestampParts[0] else SimpleDateFormat("dd/MM/yyyy", Locale.getDefault()).format(Date())
            val hora = if (timestampParts.size > 1) timestampParts[1] else SimpleDateFormat("HH:mm:ss", Locale.getDefault()).format(Date())
            val descripcion = combinedText.trim()

            return TransactionData(
                nombreTransferidor = nombreTransferidor,
                descripcion = descripcion,
                monto = monto,
                codigoSeguridad = codigoSeguridad,
                fechaTransaccion = fecha,
                horaTransaccion = hora
            )

        } catch (e: Exception) {
            Log.e(TAG, "Error extrayendo datos de Yape", e)
            return null
        }
    }

    private fun extractGenericTransactionData(packageName: String, title: String, text: String, combinedText: String, timestamp: String): TransactionData? {
        try {
            val montoPattern = Pattern.compile("S/\\s*(\\d+(?:[.,]\\d{2})?)", Pattern.CASE_INSENSITIVE)
            val montoMatcher = montoPattern.matcher(combinedText)

            val monto = if (montoMatcher.find()) {
                montoMatcher.group(1)?.replace(",", ".") ?: "0.00"
            } else {
                val numeroPattern = Pattern.compile("(\\d+[.,]\\d{2})")
                val numeroMatcher = numeroPattern.matcher(combinedText)
                if (numeroMatcher.find()) {
                    numeroMatcher.group(1)?.replace(",", ".") ?: "0.00"
                } else {
                    val enteroPattern = Pattern.compile("(\\d{2,})")
                    val enteroMatcher = enteroPattern.matcher(combinedText)
                    if (enteroMatcher.find()) {
                        "${enteroMatcher.group(1)}.00"
                    } else "0.00"
                }
            }

            if (monto == "0.00") {
                return null
            }

            val nombreTransferidor = when {
                packageName.contains("yape", ignoreCase = true) -> {
                    val yapePattern = Pattern.compile("(?:recibiste de|enviaste a|de|from)\\s+([A-Za-z\\s]+)", Pattern.CASE_INSENSITIVE)
                    val yapeMatcher = yapePattern.matcher(combinedText)
                    if (yapeMatcher.find()) {
                        yapeMatcher.group(1)?.trim() ?: "Usuario Yape"
                    } else "Usuario Yape"
                }
                else -> "Usuario Desconocido"
            }

            val timestampParts = timestamp.split(" ")
            val fecha = if (timestampParts.isNotEmpty()) timestampParts[0] else SimpleDateFormat("dd/MM/yyyy", Locale.getDefault()).format(Date())
            val hora = if (timestampParts.size > 1) timestampParts[1] else SimpleDateFormat("HH:mm:ss", Locale.getDefault()).format(Date())
            val codigoSeguridad = "SN${System.currentTimeMillis()}"

            val descripcion = when {
                packageName.contains("yape", ignoreCase = true) -> "Transacción Yape: $combinedText"
                else -> "Notificación: $combinedText"
            }

            return TransactionData(
                nombreTransferidor = nombreTransferidor,
                descripcion = descripcion,
                monto = monto,
                codigoSeguridad = codigoSeguridad,
                fechaTransaccion = fecha,
                horaTransaccion = hora
            )

        } catch (e: Exception) {
            Log.e(TAG, "Error extrayendo datos de transacción", e)
            return null
        }
    }

    private fun enviarTransaccionAlServidor(transactionData: TransactionData) {
        coroutineScope.launch {
            try {
                val prefs = getSharedPreferences("verify_pay_login", Context.MODE_PRIVATE)
                val googleAccountId = prefs.getLong("google_account_id", 0L)

                if (googleAccountId == 0L) {
                    return@launch
                }

                val conexionServer = ConexionServer()
                val resultado = conexionServer.enviarTransaccion(
                    nombreTransferidor = transactionData.nombreTransferidor,
                    descripcion = transactionData.descripcion,
                    monto = transactionData.monto,
                    codigoSeguridad = transactionData.codigoSeguridad,
                    googleAccountId = googleAccountId,
                    fechaTransaccion = transactionData.fechaTransaccion,
                    horaTransaccion = transactionData.horaTransaccion
                )

                if (resultado) {
                    sendServiceStatusBroadcast(true)
                }

            } catch (e: Exception) {
                Log.e(TAG, "Error enviando transacción", e)
            }
        }
    }

    private fun isTargetApp(packageName: String): Boolean {
        return targetApps.any { packageName.contains(it, ignoreCase = true) }
    }

    private fun isIgnorableNotification(packageName: String, title: String, text: String): Boolean {
        val combinedText = "$title $text".lowercase()


        if (packageName.contains("yape", ignoreCase = true)) {
            val yapeIgnorePatterns = listOf(
                "\\d+\\s+notificaciones?",
                "\\d+\\s+transacciones?",
                "\\d+\\s+movimientos?"
            )

            for (pattern in yapeIgnorePatterns) {
                if (combinedText.matches(Regex(pattern, RegexOption.IGNORE_CASE))) {
                    return true
                }
            }
        }

        if (combinedText.length < 15 && !combinedText.contains("s/", ignoreCase = true)) {
            return true
        }

        return false
    }

    private fun getAppName(packageName: String): String {
        return when {
            packageName.contains("yape", ignoreCase = true) -> "Yape"
            else -> packageName.split(".").lastOrNull()?.replaceFirstChar { it.uppercase() } ?: "Desconocido"
        }
    }

    private fun checkBatteryOptimizationStatus() {
        try {
            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.M) {
                val powerManager = getSystemService(Context.POWER_SERVICE) as PowerManager
                powerManager.isIgnoringBatteryOptimizations(packageName)
            }
        } catch (e: Exception) {
            // Ignorar error
        }
    }

    private fun startNotificationUpdateTimer() {
        notificationUpdateTimer?.cancel()

        notificationUpdateTimer = Timer()
        notificationUpdateTimer?.scheduleAtFixedRate(object : TimerTask() {
            override fun run() {
                try {
                    val prefs = applicationContext.getSharedPreferences("verify_pay_login", android.content.Context.MODE_PRIVATE)
                    val isLoggedIn = prefs.getBoolean("is_logged_in", false)

                    if (!isLoggedIn) {
                        stopNotificationUpdateTimer()
                        try {
                            stopSelf()
                        } catch (e: Exception) {
                            // Ignorar error
                        }
                        return@run
                    }

                    currentNotificationState = "activo"
                    updateForegroundNotification(currentNotificationState)
                    sendServiceStatusBroadcast(true)

                } catch (e: Exception) {
                    // Ignorar error
                }
            }
        }, 10000, 30000)
    }

    private fun stopNotificationUpdateTimer() {
        notificationUpdateTimer?.cancel()
        notificationUpdateTimer?.purge()
        notificationUpdateTimer = null
    }

    private fun sendFinalInactiveStatusToServer() {
        Thread {
            try {
                val deviceModel = android.os.Build.MODEL
                val deviceBrand = android.os.Build.MANUFACTURER
                val currentTime = java.text.SimpleDateFormat("HH:mm", java.util.Locale.getDefault()).format(java.util.Date())

                val prefs = applicationContext.getSharedPreferences("verify_pay_login", android.content.Context.MODE_PRIVATE)
                var userId = prefs.getLong("user_id", -1L)

                if (userId == -1L) {
                    userId = 1L
                }

                val conexionServer = ConexionServer()
                conexionServer.enviarInfoDispositivo(
                    userId,
                    deviceModel,
                    deviceBrand,
                    "inactive",
                    currentTime
                )

            } catch (e: Exception) {
                // Ignorar error
            }
        }.start()
    }

    private fun sendServiceStatusBroadcast(isActive: Boolean) {
        try {
            val intent = Intent("com.verifypay.SERVICE_STATUS_UPDATE").apply {
                putExtra("service_active", isActive)
                putExtra("timestamp", System.currentTimeMillis())
            }

            androidx.localbroadcastmanager.content.LocalBroadcastManager
                .getInstance(this)
                .sendBroadcast(intent)

        } catch (e: Exception) {
            // Ignorar error
        }
    }
}

data class TransactionData(
    val nombreTransferidor: String,
    val descripcion: String,
    val monto: String,
    val codigoSeguridad: String,
    val fechaTransaccion: String,
    val horaTransaccion: String
)
