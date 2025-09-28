package com.verifypay

import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import okhttp3.*
import okhttp3.MediaType.Companion.toMediaType
import okhttp3.RequestBody.Companion.toRequestBody
import org.json.JSONObject
import java.text.SimpleDateFormat
import java.util.*
import java.util.concurrent.TimeUnit

class ConexionServer {

    private val BASE_URL = "https://verifypay.ztx.es/api/transacciones"
    private val TEST_URL = "https://verifypay.ztx.es/api/test"
    private val DEVICE_INFO_URL = "https://verifypay.ztx.es/api/device-info"
    private val CLEAR_CACHE_URL = "https://verifypay.ztx.es/api/clear-device-cache"

    private val client = OkHttpClient.Builder()
        .connectTimeout(10, TimeUnit.SECONDS)
        .readTimeout(10, TimeUnit.SECONDS)
        .writeTimeout(10, TimeUnit.SECONDS)
        .followRedirects(true)
        .followSslRedirects(true)
        .build()

    suspend fun testConexion(): Boolean {
        return withContext(Dispatchers.IO) {
            try {
                val request = Request.Builder()
                    .url(TEST_URL)
                    .get()
                    .addHeader("Accept", "application/json")
                    .addHeader("User-Agent", "VerifyPay-Android/1.0")
                    .build()

                client.newCall(request).execute().use { response ->
                    val responseBody = response.body?.string()

                    when (response.code) {
                        200 -> {
                            try {
                                val jsonResponse = JSONObject(responseBody ?: "{}")
                                jsonResponse.optBoolean("success", false)
                            } catch (e: Exception) {
                                false
                            }
                        }
                        else -> false
                    }
                }
            } catch (e: Exception) {
                throw e
            }
        }
    }

    suspend fun enviarTransaccion(
        nombreTransferidor: String,
        descripcion: String,
        monto: String,
        codigoSeguridad: String,
        googleAccountId: Long,
        fechaTransaccion: String? = null,
        horaTransaccion: String? = null
    ): Boolean {
        return withContext(Dispatchers.IO) {
            try {
                val dateFormatter = SimpleDateFormat("dd/MM/yyyy", Locale.getDefault())
                val timeFormatter = SimpleDateFormat("HH:mm:ss", Locale.getDefault())
                val currentDate = Date()

                val fechaFinal = fechaTransaccion ?: dateFormatter.format(currentDate)
                val horaFinal = horaTransaccion ?: timeFormatter.format(currentDate)

                val json = JSONObject().apply {
                    put("nombre_transferidor", nombreTransferidor)
                    put("descripcion", descripcion)
                    put("monto", monto)
                    put("codigo_seguridad", codigoSeguridad)
                    put("fecha_transaccion", fechaFinal)
                    put("hora_transaccion", horaFinal)
                    put("google_account_id", googleAccountId)
                }

                val mediaType = "application/json; charset=utf-8".toMediaType()
                val requestBody = json.toString().toRequestBody(mediaType)

                val request = Request.Builder()
                    .url(BASE_URL)
                    .post(requestBody)
                    .addHeader("Content-Type", "application/json")
                    .addHeader("Accept", "application/json")
                    .addHeader("User-Agent", "VerifyPay-Android/1.0")
                    .build()

                client.newCall(request).execute().use { response ->
                    val responseBody = response.body?.string()

                    if (response.isSuccessful) {
                        try {
                            val jsonResponse = JSONObject(responseBody ?: "{}")
                            jsonResponse.optBoolean("success", false)
                        } catch (e: Exception) {
                            false
                        }
                    } else {
                        false
                    }
                }
            } catch (e: Exception) {
                throw e
            }
        }
    }

    fun enviarInfoDispositivo(
        googleAccountId: Long,
        deviceModel: String,
        deviceBrand: String,
        deviceStatus: String,
        lastVerification: String,
        avatarUrl: String? = null
    ): Boolean {
        return try {
            val json = JSONObject().apply {
                put("google_account_id", googleAccountId)
                put("device_model", deviceModel)
                put("device_brand", deviceBrand)
                put("device_status", deviceStatus)
                put("last_verification", lastVerification)
                if (avatarUrl != null) {
                    put("avatar_url", avatarUrl)
                }
            }

            val mediaType = "application/json; charset=utf-8".toMediaType()
            val requestBody = json.toString().toRequestBody(mediaType)

            val request = Request.Builder()
                .url(DEVICE_INFO_URL)
                .post(requestBody)
                .addHeader("Content-Type", "application/json")
                .addHeader("Accept", "application/json")
                .addHeader("User-Agent", "VerifyPay-Android/1.0")
                .build()

            client.newCall(request).execute().use { response ->
                val responseBody = response.body?.string()

                when (response.code) {
                    200 -> {
                        try {
                            val jsonResponse = JSONObject(responseBody ?: "{}")
                            jsonResponse.optBoolean("success", false)
                        } catch (e: Exception) {
                            false
                        }
                    }
                    else -> false
                }
            }
        } catch (e: java.net.UnknownHostException) {
            false
        } catch (e: java.net.ConnectException) {
            false
        } catch (e: java.net.SocketTimeoutException) {
            false
        } catch (e: Exception) {
            false
        }
    }

    fun limpiarCacheDispositivo(googleAccountId: Long): Boolean {
        return try {
            val json = JSONObject().apply {
                put("google_account_id", googleAccountId)
            }

            val mediaType = "application/json; charset=utf-8".toMediaType()
            val requestBody = json.toString().toRequestBody(mediaType)

            val request = Request.Builder()
                .url(CLEAR_CACHE_URL)
                .post(requestBody)
                .addHeader("Content-Type", "application/json")
                .addHeader("Accept", "application/json")
                .addHeader("User-Agent", "VerifyPay-Android/1.0")
                .build()

            client.newCall(request).execute().use { response ->
                val responseBody = response.body?.string()

                when (response.code) {
                    200 -> {
                        try {
                            val jsonResponse = JSONObject(responseBody ?: "{}")
                            jsonResponse.optBoolean("success", false)
                        } catch (e: Exception) {
                            false
                        }
                    }
                    else -> false
                }
            }
        } catch (e: java.net.UnknownHostException) {
            false
        } catch (e: java.net.ConnectException) {
            false
        } catch (e: java.net.SocketTimeoutException) {
            false
        } catch (e: Exception) {
            false
        }
    }
}
