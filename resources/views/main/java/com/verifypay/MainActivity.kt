package com.verifypay

import android.Manifest
import android.annotation.SuppressLint
import android.app.NotificationChannel
import android.app.NotificationManager
import android.app.PendingIntent
import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent
import android.net.Uri
import android.os.Build
import android.os.Bundle
import android.os.PowerManager
import android.provider.Settings
import android.util.Log
import android.view.Gravity
import android.widget.Toast
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import androidx.activity.result.contract.ActivityResultContracts
import androidx.appcompat.app.AlertDialog
import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.offset
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ExitToApp
import androidx.compose.material.icons.filled.Add
import androidx.compose.material.icons.filled.CheckCircle
import androidx.compose.material.icons.filled.List
import androidx.compose.material.icons.filled.Person
import androidx.compose.material.icons.filled.Settings
import androidx.compose.material.icons.filled.Warning
import androidx.compose.material3.Button
import androidx.compose.material3.ButtonDefaults
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.ExperimentalMaterial3Api
import androidx.compose.material3.Icon
import androidx.compose.material3.Scaffold
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.DisposableEffect
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.blur
import androidx.compose.ui.draw.clip
import androidx.compose.ui.graphics.Brush
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.localbroadcastmanager.content.LocalBroadcastManager
import coil.compose.AsyncImage
import com.verifypay.ui.theme.VerifyPayTheme
import kotlinx.coroutines.delay
import okhttp3.OkHttpClient
import okhttp3.Request
import org.json.JSONObject
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale
import java.util.Timer
import java.util.TimerTask
import java.util.concurrent.TimeUnit
import android.graphics.Color as AndroidColor

class MainActivity : ComponentActivity() {

    private val TAG = "VerifyPay"
    private val CHANNEL_ID = "verify_pay_channel"
    private val STATUS_NOTIFICATION_ID = 1001
    private val PREFS_NAME = "verify_pay_login"
    private val KEY_IS_LOGGED_IN = "is_logged_in"
    private val KEY_USER_DISPLAY_NAME = "user_display_name"
    private val KEY_USER_AVATAR_URL = "user_avatar_url"
    private val KEY_GOOGLE_ID = "google_id"
    private val KEY_GOOGLE_ACCOUNT_ID = "user_id"

    private var deviceStatusTimer: Timer? = null
    private var isAppInForeground = true
    private var realServiceStatus = "inactive"

    private val serviceStatusReceiver = object : BroadcastReceiver() {
        override fun onReceive(context: Context?, intent: Intent?) {
            if (intent?.action == "com.verifypay.SERVICE_STATUS_UPDATE") {
                val isActive = intent.getBooleanExtra("service_active", false)
                val timestamp = intent.getLongExtra("timestamp", 0L)

                val newStatus = if (isActive) "active" else "inactive"

                if (realServiceStatus != newStatus) {
                    realServiceStatus = newStatus

                    if (isActive) {
                        try {
                            val notificationManager =
                                getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager
                            notificationManager.cancel(STATUS_NOTIFICATION_ID)
                        } catch (e: Exception) {
                            Log.w(TAG, "Error cancelando notificación del MainActivity", e)
                        }
                    }
                }
            }
        }
    }

    private val requestNotificationPermission =
        registerForActivityResult(ActivityResultContracts.RequestPermission()) { _ ->
        }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        enableEdgeToEdge()

        createNotificationChannel()
        requestPermissions()

        if (!isLoggedIn()) {
            val intent = Intent(this, LoginActivity::class.java)
            startActivity(intent)
            finish()
            return
        }

        checkBatteryOptimization()
        initializeRealServiceStatus()
        sendDeviceInfoToServer()
        startDeviceStatusTimer()

        setContent {
            VerifyPayTheme {
                PaymentApp()
            }
        }
    }

    @SuppressLint("MissingSuperCall")
    @Deprecated("This method has been deprecated in favor of using the OnBackPressedDispatcher")
    override fun onBackPressed() {
    }

    override fun onResume() {
        super.onResume()
        isAppInForeground = true
        checkNotificationService()

        val filter = android.content.IntentFilter("com.verifypay.SERVICE_STATUS_UPDATE")
        LocalBroadcastManager.getInstance(this).registerReceiver(serviceStatusReceiver, filter)

        if (deviceStatusTimer == null) {
            startDeviceStatusTimer()
        }
    }

    override fun onPause() {
        super.onPause()
        isAppInForeground = false

        try {
            LocalBroadcastManager.getInstance(this).unregisterReceiver(serviceStatusReceiver)
        } catch (e: Exception) {
            Log.w(TAG, "Error desregistrando BroadcastReceiver", e)
        }
    }

    override fun onTrimMemory(level: Int) {
        super.onTrimMemory(level)

        when (level) {
            TRIM_MEMORY_UI_HIDDEN -> {
            }

            TRIM_MEMORY_BACKGROUND -> {
            }

            TRIM_MEMORY_COMPLETE -> {
                stopDeviceStatusTimer()
            }
        }
    }

    override fun onDestroy() {
        super.onDestroy()
        isAppInForeground = false

        if (isFinishing) {
            val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
            val isLoggedIn = prefs.getBoolean(KEY_IS_LOGGED_IN, false)

            if (isLoggedIn) {
                stopDeviceStatusTimer()
            }
        }
    }

    override fun onStop() {
        super.onStop()
        isAppInForeground = false
    }

    private fun getDeviceInfo(): Map<String, String> {
        val deviceModel = Build.MODEL
        val deviceBrand = Build.MANUFACTURER
        val currentTime = SimpleDateFormat("HH:mm", Locale.getDefault()).format(Date())

        return mapOf(
            "model" to deviceModel,
            "brand" to deviceBrand,
            "current_time" to currentTime
        )
    }

    private fun sendDeviceInfoToServer(status: String? = null) {
        Thread {
            try {
                val deviceInfo = getDeviceInfo()

                val googleId = getGoogleId()
                if (googleId.isEmpty()) {
                    return@Thread
                }

                val googleAccountId = getGoogleAccountIdByGoogleId(googleId)
                if (googleAccountId == -1L) {
                    return@Thread
                }

                val currentStatus = if (status != null) {
                    if (status == "inactive") status else getCurrentServiceStatus()
                } else {
                    getCurrentServiceStatus()
                }

                val conexionServer = ConexionServer()

                val resultado = conexionServer.enviarInfoDispositivo(
                    googleAccountId,
                    deviceInfo["model"] ?: "Desconocido",
                    deviceInfo["brand"] ?: "Desconocido",
                    currentStatus,
                    deviceInfo["current_time"] ?: "00:00",
                    getUserAvatarUrl()
                )

            } catch (e: Exception) {
                Log.e(TAG, "Error enviando información del dispositivo", e)
            }
        }.start()
    }

    private fun startDeviceStatusTimer() {
        deviceStatusTimer?.cancel()

        deviceStatusTimer = Timer()
        deviceStatusTimer?.scheduleAtFixedRate(object : TimerTask() {
            override fun run() {
                val newStatus = getCurrentServiceStatus()
                if (realServiceStatus != newStatus) {
                    realServiceStatus = newStatus
                }

                sendDeviceInfoToServer()
            }
        }, 0, 3000)
    }

    private fun stopDeviceStatusTimer() {
        deviceStatusTimer?.cancel()
        deviceStatusTimer?.purge()
        deviceStatusTimer = null
    }

    private fun initializeRealServiceStatus() {
        val serviceInstance = NotificationListener.getInstance()
        val permissionsEnabled = isNotificationServiceEnabled()

        realServiceStatus = when {
            permissionsEnabled && serviceInstance != null -> "active"
            permissionsEnabled && serviceInstance == null -> "connecting"
            else -> "inactive"
        }
    }

    private fun getCurrentServiceStatus(): String {
        val serviceInstance = NotificationListener.getInstance()
        val permissionsEnabled = isNotificationServiceEnabled()

        return when {
            permissionsEnabled && serviceInstance != null -> "active"
            permissionsEnabled && serviceInstance == null -> "connecting"
            else -> "inactive"
        }
    }

    fun updateRealServiceStatus(
        isServiceEnabled: Boolean,
        isConnecting: Boolean,
        connectionTimeout: Boolean
    ) {
        val newStatus = when {
            isServiceEnabled -> "active"
            isConnecting -> "connecting"
            connectionTimeout -> "inactive"
            else -> "inactive"
        }

        if (realServiceStatus != newStatus) {
            realServiceStatus = newStatus
        }
    }

    private fun isLoggedIn(): Boolean {
        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        return prefs.getBoolean(KEY_IS_LOGGED_IN, false)
    }

    fun getUserDisplayName(): String {
        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        return prefs.getString(KEY_USER_DISPLAY_NAME, "Usuario") ?: "Usuario"
    }

    fun getUserAvatarUrl(): String? {
        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        return prefs.getString(KEY_USER_AVATAR_URL, null)
    }

    fun getGoogleId(): String {
        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        return prefs.getString(KEY_GOOGLE_ID, "") ?: ""
    }

    private fun getGoogleAccountId(): Long {
        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        return prefs.getLong(KEY_GOOGLE_ACCOUNT_ID, -1L)
    }

    private fun getGoogleAccountIdByGoogleId(googleId: String): Long {
        return try {
            val client = OkHttpClient.Builder()
                .connectTimeout(10, TimeUnit.SECONDS)
                .readTimeout(10, TimeUnit.SECONDS)
                .build()

            val request = Request.Builder()
                .url("https://verifypay.ztx.es/api/google-account-by-google-id?google_id=$googleId")
                .get()
                .addHeader("Accept", "application/json")
                .addHeader("User-Agent", "VerifyPay-Android/1.0")
                .build()

            val response = client.newCall(request).execute()
            response.use {
                if (response.isSuccessful) {
                    val responseBody = response.body?.string()
                    val jsonResponse = JSONObject(responseBody ?: "{}")
                    val success = jsonResponse.optBoolean("success", false)

                    if (success) {
                        val googleAccountId = jsonResponse.optLong("google_account_id", -1L)
                        googleAccountId
                    } else {
                        -1L
                    }
                } else {
                    -1L
                }
            }
        } catch (e: Exception) {
            -1L
        }
    }

    fun logout() {
        // Mostrar toast con spinner de cerrando sesión
        runOnUiThread {
            Toast.makeText(
                this,
                "Cerrando sesión y desactivando servicios...",
                Toast.LENGTH_LONG
            ).apply {
                setGravity(Gravity.CENTER, 0, 0)
                show()
            }
        }

        stopDeviceStatusTimer()
        sendDeviceInfoToServer(status = "inactive")

        try {
            val notificationManager =
                getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager

            val notification =
                androidx.core.app.NotificationCompat.Builder(this, "verify_pay_service")
                    .setContentTitle("VerifyPay - Servicio Desactivado")
                    .setContentText("Sesión cerrada - Servicio inactivo")
                    .setSmallIcon(R.drawable.ic_launcher_foreground)
                    .setColor(android.graphics.Color.parseColor("#F44336"))
                    .setOngoing(false)
                    .setAutoCancel(true)
                    .setPriority(androidx.core.app.NotificationCompat.PRIORITY_LOW)
                    .build()

            notificationManager.notify(2001, notification)

            val serviceIntent = Intent(this, NotificationListener::class.java)
            stopService(serviceIntent)

            notificationManager.cancel(1001)

        } catch (e: Exception) {
            Log.w(TAG, "Error cambiando notificación del servicio: ${e.message}")
        }

        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        prefs.edit()
            .putBoolean(KEY_IS_LOGGED_IN, false)
            .remove(KEY_USER_DISPLAY_NAME)
            .remove(KEY_USER_AVATAR_URL)
            .remove(KEY_GOOGLE_ACCOUNT_ID)
            .apply()

        // Cerrar completamente la aplicación
        finishAffinity()
        System.exit(0)
    }

    private fun showAppMinimizedNotification() {
        val notificationManager =
            getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager

        val intent = Intent(this, MainActivity::class.java).apply {
            flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK
        }

        val pendingIntent = PendingIntent.getActivity(
            this, 0, intent,
            PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
        )

        val notification = androidx.core.app.NotificationCompat.Builder(this, CHANNEL_ID)
            .setContentTitle("VerifyPay - App Minimizada")
            .setContentText("No cierres la app completamente.")
            .setSmallIcon(android.R.drawable.ic_dialog_alert)
            .setColor(AndroidColor.parseColor("#FFA500"))
            .setContentIntent(pendingIntent)
            .setOngoing(true)
            .setAutoCancel(false)
            .setPriority(androidx.core.app.NotificationCompat.PRIORITY_HIGH)
            .build()

        notificationManager.notify(STATUS_NOTIFICATION_ID, notification)
    }

    private fun showAppClosedNotification() {
        val notificationManager =
            getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager

        val intent = Intent(this, MainActivity::class.java).apply {
            flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK
        }

        val pendingIntent = PendingIntent.getActivity(
            this, 0, intent,
            PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
        )

        val notification = androidx.core.app.NotificationCompat.Builder(this, CHANNEL_ID)
            .setContentTitle("VerifyPay - Servicio desconectado")
            .setContentText("Servicio inactivo.")
            .setSmallIcon(android.R.drawable.ic_dialog_alert)
            .setColor(AndroidColor.RED)
            .setContentIntent(pendingIntent)
            .setOngoing(true)
            .setAutoCancel(false)
            .setPriority(androidx.core.app.NotificationCompat.PRIORITY_HIGH)
            .build()

        notificationManager.notify(STATUS_NOTIFICATION_ID, notification)
    }

    private fun showServiceInactiveNotification() {
        val notificationManager =
            getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager

        val intent = Intent(this, LoginActivity::class.java).apply {
            flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK
        }

        val pendingIntent = PendingIntent.getActivity(
            this, 0, intent,
            PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
        )

        val notification = androidx.core.app.NotificationCompat.Builder(this, CHANNEL_ID)
            .setContentTitle("VerifyPay - Sesión Cerrada")
            .setContentText("Todos los servicios han sido detenidos. Toca para iniciar sesión nuevamente.")
            .setSmallIcon(android.R.drawable.ic_dialog_alert)
            .setColor(AndroidColor.RED)
            .setContentIntent(pendingIntent)
            .setOngoing(false)
            .setAutoCancel(true)
            .setPriority(androidx.core.app.NotificationCompat.PRIORITY_HIGH)
            .build()

        notificationManager.notify(STATUS_NOTIFICATION_ID, notification)
    }

    private fun requestPermissions() {
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
            if (checkSelfPermission(Manifest.permission.POST_NOTIFICATIONS) != android.content.pm.PackageManager.PERMISSION_GRANTED) {
                requestNotificationPermission.launch(Manifest.permission.POST_NOTIFICATIONS)
            }
        }
    }

    private fun checkNotificationService() {
        val serviceEnabled = isNotificationServiceEnabled()
        if (!serviceEnabled) {
            // Service is disabled
        } else {
            // Service is enabled
        }
    }

    private fun isNotificationServiceEnabled(): Boolean {
        try {
            val pkgName = packageName
            val flat = Settings.Secure.getString(contentResolver, "enabled_notification_listeners")
            val isEnabled = !flat.isNullOrEmpty() && flat.contains(pkgName)
            return isEnabled
        } catch (e: Exception) {
            return false
        }
    }

    private fun createNotificationChannel() {
        val channel = NotificationChannel(
            CHANNEL_ID,
            "VerifyPay",
            NotificationManager.IMPORTANCE_HIGH
        ).apply {
            description = "Canal para VerifyPay"
            setShowBadge(false)
        }
        getSystemService(NotificationManager::class.java)?.createNotificationChannel(channel)
    }

    fun showStatusNotification(
        isServiceActive: Boolean,
        isConnecting: Boolean,
        connectionTimeout: Boolean
    ) {
        val notificationManager =
            getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager

        if (isServiceActive) {
            notificationManager.cancel(STATUS_NOTIFICATION_ID)
            return
        }

        val title = when {
            isConnecting -> "VerifyPay - Conectando..."
            connectionTimeout -> "VerifyPay - Servicio No Responde"
            else -> "VerifyPay - Configuracion Requerida"
        }

        val content = when {
            isConnecting -> "Activando servicio de notificaciones..."
            connectionTimeout -> "El servicio no respondio. Toca para reactivar"
            else -> "Toca para activar el servicio"
        }

        val color = when {
            isConnecting -> AndroidColor.BLUE
            connectionTimeout -> AndroidColor.parseColor("#FF9800")
            else -> AndroidColor.RED
        }

        val intent = Intent(this, MainActivity::class.java).apply {
            flags = Intent.FLAG_ACTIVITY_SINGLE_TOP or Intent.FLAG_ACTIVITY_CLEAR_TOP
        }

        val pendingIntent = PendingIntent.getActivity(
            this, 0, intent,
            PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
        )

        val notification =
            androidx.core.app.NotificationCompat.Builder(this, CHANNEL_ID)
                .setContentTitle(title)
                .setContentText(content)
                .setSmallIcon(android.R.drawable.ic_dialog_info)
                .setColor(color)
                .setContentIntent(pendingIntent)
                .setOngoing(true)
                .setAutoCancel(false)
                .setPriority(androidx.core.app.NotificationCompat.PRIORITY_LOW)
                .build()

        notificationManager.notify(STATUS_NOTIFICATION_ID, notification)
    }

    fun hideStatusNotification() {
        val notificationManager =
            getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager
        notificationManager.cancel(STATUS_NOTIFICATION_ID)
    }

    fun openNotificationServiceSettings() {
        try {
            val intent = Intent(Settings.ACTION_NOTIFICATION_LISTENER_SETTINGS)
            intent.flags = Intent.FLAG_ACTIVITY_NEW_TASK

            val appSettingsIntent = Intent(Settings.ACTION_APPLICATION_DETAILS_SETTINGS).apply {
                data = Uri.parse("package:$packageName")
                flags = Intent.FLAG_ACTIVITY_NEW_TASK
            }

            startActivity(intent)

            android.os.Handler(android.os.Looper.getMainLooper()).postDelayed({
                try {
                    startActivity(appSettingsIntent)
                } catch (e: Exception) {
                }
            }, 1000)

        } catch (e: Exception) {
            val fallbackIntent = Intent(Settings.ACTION_SETTINGS)
            fallbackIntent.flags = Intent.FLAG_ACTIVITY_NEW_TASK
            startActivity(fallbackIntent)
        }
    }

    private fun checkBatteryOptimization() {
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.M) {
            val powerManager = getSystemService(Context.POWER_SERVICE) as PowerManager
            val packageName = packageName

            if (!powerManager.isIgnoringBatteryOptimizations(packageName)) {
                // App is subject to battery optimization
            } else {
                // App excluded from battery optimization
            }
        }
    }

    fun showBatteryOptimizationConfirmDialog() {
        try {
            val builder = AlertDialog.Builder(this)
            builder.setTitle("Optimización de Batería")
            builder.setMessage(
                "Para que VerifyPay funcione correctamente cuando el dispositivo no está conectado al PC, necesitas desactivar la optimización de batería.\n\n" +
                    "¿Quieres ir a la configuración ahora?\n\n" +
                    "Esto es IMPORTANTE para que la app funcione en segundo plano."
            )

            builder.setPositiveButton("Sí, ir a configuración") { dialog, _ ->
                dialog.dismiss()
                openBatteryOptimizationSettings()
            }

            builder.setNegativeButton("Cancelar") { dialog, _ ->
                dialog.dismiss()
            }

            builder.setCancelable(false)

            val dialog = builder.create()
            dialog.show()

        } catch (e: Exception) {
            openBatteryOptimizationSettings()
        }
    }

    private fun openBatteryOptimizationSettings() {
        try {
            val intent = Intent().apply {
                action = Settings.ACTION_REQUEST_IGNORE_BATTERY_OPTIMIZATIONS
                data = Uri.parse("package:$packageName")
                flags = Intent.FLAG_ACTIVITY_NEW_TASK
            }
            startActivity(intent)
        } catch (e: Exception) {
            try {
                val fallbackIntent = Intent(Settings.ACTION_IGNORE_BATTERY_OPTIMIZATION_SETTINGS)
                fallbackIntent.flags = Intent.FLAG_ACTIVITY_NEW_TASK
                startActivity(fallbackIntent)
            } catch (e2: Exception) {
            }
        }
    }

    fun showBatteryOptimizationDialog() {
        showBatteryOptimizationConfirmDialog()
    }

    public fun isBatteryOptimizationDisabled(): Boolean {
        return if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.M) {
            val powerManager = getSystemService(Context.POWER_SERVICE) as PowerManager
            powerManager.isIgnoringBatteryOptimizations(packageName)
        } else {
            true
        }
    }

    @Deprecated("El servicio NotificationListener maneja su propio estado automáticamente")
    private fun updateServiceNotificationStatus(estado: String) {
        // Deprecated function - service manages its own state automatically
    }

    private fun getActualServiceStatus(): String {
        return try {
            val permissionsEnabled = isNotificationServiceEnabled()
            val serviceInstance = NotificationListener.getInstance()
            val serviceInstanceExists = serviceInstance != null

            val status = when {
                !permissionsEnabled -> {
                    "inactive"
                }

                permissionsEnabled && serviceInstanceExists -> {
                    "active"
                }

                permissionsEnabled && !serviceInstanceExists -> {
                    "connecting"
                }

                else -> {
                    "inactive"
                }
            }

            status

        } catch (e: Exception) {
            "inactive"
        }
    }

    @OptIn(ExperimentalMaterial3Api::class)
    @Composable
    fun PaymentApp() {
        val context = LocalContext.current
        var isServiceEnabled by remember { mutableStateOf(false) }
        var isConnecting by remember { mutableStateOf(false) }
        var isServiceConfigured by remember { mutableStateOf(false) }
        var connectionTimeout by remember { mutableStateOf(false) }
        var connectionStartTime by remember { mutableStateOf(0L) }
        var userDisplayName by remember { mutableStateOf("Usuario") }
        var userAvatarUrl by remember { mutableStateOf<String?>(null) }

        val isDarkTheme = androidx.compose.foundation.isSystemInDarkTheme()

        val surfaceColor =
            if (isDarkTheme) Color.White.copy(alpha = 0.12f) else Color.White.copy(alpha = 0.9f)
        val textColor = if (isDarkTheme) Color.White else Color(0xFF1C1B1F)
        val secondaryTextColor =
            if (isDarkTheme) Color.White.copy(alpha = 0.7f) else Color(0xFF6B7280)
        val primaryColor = Color(0xFF4A90E2)

        val statusColor = when {
            isServiceEnabled -> Color(0xFF4CAF50)
            isConnecting -> Color(0xFF4A90E2)
            connectionTimeout -> Color(0xFFE53E3E)
            else -> Color(0xFFE53E3E)
        }

        LaunchedEffect(Unit) {
            userDisplayName = (context as MainActivity).getUserDisplayName()
            userAvatarUrl = (context as MainActivity).getUserAvatarUrl()

            val serviceInstance = NotificationListener.getInstance()
            val configured = isNotificationServiceEnabled(context)

            if (serviceInstance != null && configured) {
                isServiceEnabled = true
                isConnecting = false
                connectionTimeout = false
            }
        }

        LaunchedEffect(Unit) {
            val configured = isNotificationServiceEnabled(context)
            isServiceConfigured = configured

            if (configured && !isServiceEnabled && !connectionTimeout) {
                isConnecting = true
                connectionStartTime = System.currentTimeMillis()
            }
        }

        LaunchedEffect(Unit) {
            while (true) {
                val configured = isNotificationServiceEnabled(context)
                val wasConfigured = isServiceConfigured
                isServiceConfigured = configured

                val serviceInstance = NotificationListener.getInstance()
                val isServiceReallyActive = serviceInstance != null

                if (configured != wasConfigured) {
                    if (!configured) {
                        isConnecting = false
                        isServiceEnabled = false
                        connectionTimeout = false
                    } else if (configured && !isServiceEnabled) {
                        if (!isConnecting) {
                            isConnecting = true
                            connectionStartTime = System.currentTimeMillis()
                        }
                    }
                }

                if (configured && isServiceReallyActive && !isServiceEnabled) {
                    isServiceEnabled = true
                    isConnecting = false
                    connectionTimeout = false
                } else if (configured && !isServiceReallyActive && isServiceEnabled) {
                    isServiceEnabled = false
                    isConnecting = false
                    connectionTimeout = false
                }

                delay(2000)
            }
        }

        LaunchedEffect(isConnecting, connectionStartTime) {
            if (isConnecting && connectionStartTime > 0) {
                delay(15000)

                if (isConnecting && !isServiceEnabled) {
                    connectionTimeout = true
                    isConnecting = false
                }
            }
        }

        DisposableEffect(Unit) {
            val broadcastReceiver = object : BroadcastReceiver() {
                override fun onReceive(context: Context?, intent: Intent?) {
                    if (intent?.action == "com.verifypay.SERVICE_STATUS_UPDATE") {
                        val isActive = intent.getBooleanExtra("service_active", false)
                        val timestamp = intent.getLongExtra("timestamp", 0L)

                        if (isActive && !isServiceEnabled) {
                            isServiceEnabled = true
                            isConnecting = false
                            connectionTimeout = false
                        } else if (!isActive && isServiceEnabled) {
                            isServiceEnabled = false
                            isConnecting = false
                            connectionTimeout = false
                        }
                    }
                }
            }

            val filter = android.content.IntentFilter("com.verifypay.SERVICE_STATUS_UPDATE")
            LocalBroadcastManager.getInstance(context).registerReceiver(broadcastReceiver, filter)

            onDispose {
                try {
                    LocalBroadcastManager.getInstance(context).unregisterReceiver(broadcastReceiver)
                } catch (e: Exception) {
                }
            }
        }

        LaunchedEffect(isServiceEnabled, isConnecting, connectionTimeout, isServiceConfigured) {
            (context as MainActivity).updateRealServiceStatus(
                isServiceEnabled,
                isConnecting,
                connectionTimeout
            )

            if (isServiceConfigured || isServiceEnabled || isConnecting || connectionTimeout) {
                (context as MainActivity).showStatusNotification(
                    isServiceActive = isServiceEnabled,
                    isConnecting = isConnecting,
                    connectionTimeout = connectionTimeout
                )
            } else {
                (context as MainActivity).hideStatusNotification()
            }
        }

        Box(
            modifier = Modifier
                .fillMaxSize()
                .background(
                    brush = Brush.verticalGradient(
                        colors = if (isDarkTheme) {
                            listOf(
                                Color(0xFF0A0A0A),
                                Color(0xFF1A1A1A),
                                Color(0xFF2D2D2D),
                                Color(0xFF1A1A1A),
                                Color(0xFF0A0A0A)
                            )
                        } else {
                            listOf(
                                Color(0xFFF8F9FA),
                                Color(0xFFE5E7EB),
                                Color(0xFFD1D5DB),
                                Color(0xFFE5E7EB),
                                Color(0xFFF8F9FA)
                            )
                        }
                    )
                )
        ) {
            Box(
                modifier = Modifier
                    .fillMaxSize()
                    .blur(radius = 60.dp)
                    .background(
                        brush = Brush.radialGradient(
                            colors = listOf(
                                primaryColor.copy(alpha = if (isDarkTheme) 0.2f else 0.1f),
                                Color(0xFF2E5BBA).copy(alpha = if (isDarkTheme) 0.15f else 0.08f),
                                Color.Transparent
                            ),
                            radius = 1200f
                        )
                    )
            )

            Box(
                modifier = Modifier
                    .fillMaxSize()
                    .blur(radius = 40.dp)
                    .background(
                        brush = Brush.radialGradient(
                            colors = listOf(
                                Color(0xFF6A4C93).copy(alpha = if (isDarkTheme) 0.1f else 0.05f),
                                Color(0xFF3A2C5A).copy(alpha = if (isDarkTheme) 0.08f else 0.04f),
                                Color.Transparent
                            ),
                            radius = 800f
                        )
                    )
            )

            Scaffold(
                containerColor = Color.Transparent,
                topBar = {
                }

            ) { padding ->
                Column(
                    modifier = Modifier
                        .fillMaxSize()
                        .padding(padding)
                        .padding(horizontal = 24.dp),
                    horizontalAlignment = Alignment.CenterHorizontally
                ) {
                    Column(
                        horizontalAlignment = Alignment.CenterHorizontally,
                        modifier = Modifier.padding(bottom = 20.dp)
                    ) {
                        Box(
                            modifier = Modifier.fillMaxWidth()
                        ) {
                            Box(
                                modifier = Modifier
                                    .align(Alignment.CenterStart)
                                    .clickable {
                                        val intent = Intent(context, UserFormActivity::class.java)
                                        context.startActivity(intent)
                                    }
                                    .padding(8.dp)
                            ) {
                                Icon(
                                    imageVector = Icons.Filled.Add,
                                    contentDescription = "Agregar usuario",
                                    tint = primaryColor,
                                    modifier = Modifier.size(24.dp)
                                )
                            }

                            Box(
                                modifier = Modifier
                                    .align(Alignment.CenterStart)
                                    .offset(x = 60.dp)
                                    .clickable {
                                        val intent = Intent(context, UserListActivity::class.java)
                                        context.startActivity(intent)
                                    }
                                    .padding(8.dp)
                            ) {
                                Icon(
                                    imageVector = Icons.Filled.List,
                                    contentDescription = "Ver usuarios",
                                    tint = primaryColor,
                                    modifier = Modifier.size(24.dp)
                                )
                            }

                            Box(
                                modifier = Modifier
                                    .align(Alignment.CenterEnd)
                                    .clickable { (context as MainActivity).logout() }
                                    .padding(8.dp)
                            ) {
                                Icon(
                                    imageVector = Icons.AutoMirrored.Filled.ExitToApp,
                                    contentDescription = "Cerrar sesión",
                                    tint = textColor,
                                    modifier = Modifier.size(20.dp)
                                )
                            }

                            Text(
                                text = "VERIFY PAY",
                                color = secondaryTextColor,
                                fontSize = 16.sp,
                                fontWeight = FontWeight.Medium,
                                letterSpacing = 1.sp,
                                modifier = Modifier.align(Alignment.Center)
                            )
                        }

                        Spacer(modifier = Modifier.height(16.dp))

                        if (userAvatarUrl != null) {
                            AsyncImage(
                                model = userAvatarUrl,
                                contentDescription = "Avatar del usuario",
                                modifier = Modifier
                                    .size(50.dp)
                                    .clip(CircleShape),
                                contentScale = ContentScale.Crop
                            )
                        } else {
                            Icon(
                                imageVector = Icons.Filled.Person,
                                contentDescription = "Avatar por defecto",
                                modifier = Modifier
                                    .size(50.dp)
                                    .clip(CircleShape)
                                    .background(primaryColor.copy(alpha = 0.2f))
                                    .padding(14.dp),
                                tint = primaryColor
                            )
                        }

                        Spacer(modifier = Modifier.height(12.dp))

                        Text(
                            "Hola, $userDisplayName",
                            color = secondaryTextColor,
                            fontSize = 14.sp,
                            fontWeight = FontWeight.Medium
                        )
                    }

                    Card(
                        modifier = Modifier
                            .fillMaxWidth()
                            .padding(vertical = 8.dp),
                        shape = RoundedCornerShape(24.dp),
                        colors = CardDefaults.cardColors(
                            containerColor = statusColor.copy(alpha = if (isDarkTheme) 0.18f else 0.12f)
                        ),
                        elevation = CardDefaults.cardElevation(0.dp)
                    ) {
                        Column(
                            modifier = Modifier.padding(28.dp),
                            horizontalAlignment = Alignment.CenterHorizontally
                        ) {
                            if (isConnecting) {
                                Box(
                                    modifier = Modifier
                                        .size(48.dp)
                                        .padding(bottom = 12.dp),
                                    contentAlignment = Alignment.Center
                                ) {
                                    CircularProgressIndicator(
                                        modifier = Modifier.size(30.dp),
                                        color = statusColor,
                                        strokeWidth = 3.dp,
                                        trackColor = statusColor.copy(alpha = 0.2f)
                                    )
                                }
                            } else {
                                Icon(
                                    imageVector = when {
                                        isServiceEnabled -> Icons.Default.CheckCircle
                                        connectionTimeout -> Icons.Default.Warning
                                        else -> Icons.Default.Warning
                                    },
                                    contentDescription = "Estado del servicio",
                                    tint = statusColor,
                                    modifier = Modifier
                                        .size(48.dp)
                                        .padding(bottom = 12.dp)
                                )
                            }

                            Text(
                                text = when {
                                    isConnecting -> "Conectando..."
                                    isServiceEnabled -> "Servicio Activo"
                                    connectionTimeout -> "Servicio No Responde"
                                    else -> "Configuracion Requerida"
                                },
                                color = textColor,
                                fontSize = 20.sp,
                                fontWeight = FontWeight.Bold,
                                modifier = Modifier.padding(bottom = 16.dp)
                            )

                            Text(
                                text = when {
                                    isConnecting -> "Activando servicio... Por favor espera."
                                    isServiceEnabled -> "VerifyPay está activo. Recibirás todas las notificaciones automáticamente en tiempo real."
                                    connectionTimeout -> "El servicio no respondió. Es posible que necesites reactivarlo nuevamente."
                                    else -> "Para que VerifyPay funcione correctamente, necesitas activar el servicio de notificaciones."
                                },
                                color = secondaryTextColor,
                                fontSize = 15.sp,
                                lineHeight = 22.sp,
                                modifier = Modifier.padding(bottom = 24.dp)
                            )

                            if (connectionTimeout) {
                                Button(
                                    onClick = {
                                        (context as MainActivity).openNotificationServiceSettings()
                                    },
                                    modifier = Modifier
                                        .fillMaxWidth()
                                        .height(52.dp),
                                    shape = RoundedCornerShape(16.dp),
                                    colors = ButtonDefaults.buttonColors(
                                        containerColor = statusColor,
                                        contentColor = Color.White
                                    ),
                                    elevation = ButtonDefaults.buttonElevation(defaultElevation = 6.dp)
                                ) {
                                    Icon(
                                        imageVector = Icons.Default.Settings,
                                        contentDescription = null,
                                        modifier = Modifier.size(22.dp)
                                    )
                                    Spacer(modifier = Modifier.width(12.dp))
                                    Text(
                                        text = "REACTIVAR SERVICIO",
                                        fontWeight = FontWeight.Bold,
                                        fontSize = 13.sp,
                                        letterSpacing = 0.8.sp
                                    )
                                }
                            }
                        }
                    }

                    Column(
                        modifier = Modifier
                            .fillMaxWidth()
                            .padding(vertical = 16.dp),
                        verticalArrangement = Arrangement.spacedBy(12.dp)
                    ) {
                        if (!isServiceConfigured) {
                            Button(
                                onClick = {
                                    (context as MainActivity).openNotificationServiceSettings()
                                },
                                modifier = Modifier
                                    .fillMaxWidth()
                                    .height(52.dp),
                                shape = RoundedCornerShape(16.dp),
                                colors = ButtonDefaults.buttonColors(
                                    containerColor = statusColor,
                                    contentColor = Color.White
                                ),
                                elevation = ButtonDefaults.buttonElevation(defaultElevation = 6.dp)
                            ) {
                                Icon(
                                    imageVector = Icons.Default.Settings,
                                    contentDescription = null,
                                    modifier = Modifier.size(22.dp)
                                )
                                Spacer(modifier = Modifier.width(12.dp))
                                Text(
                                    text = "ACTIVAR SERVICIO",
                                    fontWeight = FontWeight.Bold,
                                    fontSize = 13.sp,
                                    letterSpacing = 0.8.sp
                                )
                            }
                        }

                        var isBatteryOptimized by remember { mutableStateOf(true) }

                        LaunchedEffect(Unit) {
                            isBatteryOptimized =
                                !(context as MainActivity).isBatteryOptimizationDisabled()
                        }

                        if (isBatteryOptimized) {
                            Button(
                                onClick = {
                                    (context as MainActivity).showBatteryOptimizationConfirmDialog()
                                },
                                modifier = Modifier
                                    .fillMaxWidth()
                                    .height(52.dp),
                                shape = RoundedCornerShape(16.dp),
                                colors = ButtonDefaults.buttonColors(
                                    containerColor = Color(0xFFFF9800),
                                    contentColor = Color.White
                                ),
                                elevation = ButtonDefaults.buttonElevation(defaultElevation = 6.dp)
                            ) {
                                Text(
                                    text = "🔋",
                                    fontSize = 22.sp
                                )
                                Spacer(modifier = Modifier.width(12.dp))
                                Text(
                                    text = "DESACTIVAR AHORRO DE BATERÍA",
                                    fontWeight = FontWeight.Bold,
                                    fontSize = 13.sp,
                                    letterSpacing = 0.6.sp
                                )
                            }

                            Card(
                                modifier = Modifier.fillMaxWidth(),
                                shape = RoundedCornerShape(16.dp),
                                colors = CardDefaults.cardColors(
                                    containerColor = Color(0xFFFF9800).copy(alpha = 0.12f)
                                ),
                                elevation = CardDefaults.cardElevation(0.dp)
                            ) {
                                Text(
                                    text = "Para que VerifyPay funcione correctamente cuando el dispositivo no está conectado al PC, necesitas desactivar la optimización de batería.",
                                    color = secondaryTextColor,
                                    fontSize = 14.sp,
                                    lineHeight = 20.sp,
                                    modifier = Modifier.padding(18.dp)
                                )
                            }
                        }
                    }
                }
            }
        }
    }

    private fun isNotificationServiceEnabled(context: Context): Boolean {
        val pkgName = context.packageName
        val flat =
            Settings.Secure.getString(context.contentResolver, "enabled_notification_listeners")
        return flat?.contains(pkgName) == true
    }
}
