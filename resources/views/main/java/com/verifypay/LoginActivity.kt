package com.verifypay

import android.content.Context
import android.content.Intent
import android.net.Uri
import android.os.Bundle
import android.widget.Toast
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import androidx.activity.result.contract.ActivityResultContracts
import androidx.compose.foundation.background
import androidx.compose.foundation.isSystemInDarkTheme
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.blur
import androidx.compose.ui.graphics.Brush
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.res.painterResource
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import com.google.android.gms.auth.api.signin.GoogleSignIn
import com.google.android.gms.auth.api.signin.GoogleSignInAccount
import com.google.android.gms.auth.api.signin.GoogleSignInClient
import com.google.android.gms.auth.api.signin.GoogleSignInOptions
import com.google.android.gms.common.api.ApiException
import com.google.android.gms.tasks.Task
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.launch
import kotlinx.coroutines.withContext
import okhttp3.*
import okhttp3.MediaType.Companion.toMediaType
import okhttp3.RequestBody.Companion.toRequestBody
import org.json.JSONObject
import java.util.concurrent.TimeUnit

class LoginActivity : ComponentActivity() {

    private val PREFS_NAME = "verify_pay_login"
    private val KEY_USERNAME = "username"
    private val KEY_PASSWORD = "password"
    private val KEY_IS_LOGGED_IN = "is_logged_in"
    private val KEY_USER_DISPLAY_NAME = "user_display_name"
    private val KEY_USER_AVATAR_URL = "user_avatar_url"
    private val KEY_GOOGLE_ID = "google_id"
    private val KEY_USER_ID = "user_id"
    private val KEY_GOOGLE_ACCOUNT_ID = "google_account_id"

    private lateinit var googleSignInClient: GoogleSignInClient

    private val httpClient = OkHttpClient.Builder()
        .connectTimeout(30, TimeUnit.SECONDS)
        .readTimeout(30, TimeUnit.SECONDS)
        .writeTimeout(30, TimeUnit.SECONDS)
        .build()

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        enableEdgeToEdge()

        configureGoogleSignIn()

        if (isLoggedIn()) {
            navigateToMain()
            return
        }

        setContent {
            MaterialTheme {
                LoginScreen(
                    onGoogleSignIn = { signInWithGoogle() },
                    onContactWhatsApp = { openWhatsApp() }
                )
            }
        }
    }

    private fun configureGoogleSignIn() {
        val gso = GoogleSignInOptions.Builder(GoogleSignInOptions.DEFAULT_SIGN_IN)
            .requestEmail()
            .requestProfile()
            .requestId()
            .build()

        googleSignInClient = GoogleSignIn.getClient(this, gso)
    }

    private fun signInWithGoogle() {
        val signInIntent = googleSignInClient.signInIntent
        googleSignInLauncher.launch(signInIntent)
    }

    private val googleSignInLauncher = registerForActivityResult(
        ActivityResultContracts.StartActivityForResult()
    ) { result ->
        val task = GoogleSignIn.getSignedInAccountFromIntent(result.data)
        handleGoogleSignInResult(task)
    }

    private fun handleGoogleSignInResult(completedTask: Task<GoogleSignInAccount>) {
        try {
            val account = completedTask.getResult(ApiException::class.java)
            account?.let {
                saveGoogleLoginState(
                    googleId = it.id ?: "",
                    email = it.email ?: "",
                    name = it.displayName ?: "",
                    avatarUrl = it.photoUrl?.toString()
                )
            }
        } catch (e: ApiException) {
            Toast.makeText(this, "Error al iniciar sesión con Google", Toast.LENGTH_SHORT).show()
        }
    }

    private fun saveGoogleLoginState(googleId: String, email: String, name: String, avatarUrl: String? = null) {
        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        prefs.edit()
            .putString(KEY_GOOGLE_ID, googleId)
            .putString(KEY_USERNAME, email)
            .putString(KEY_PASSWORD, "google_signin")
            .putString(KEY_USER_DISPLAY_NAME, name)
            .putString(KEY_USER_AVATAR_URL, avatarUrl)
            .putBoolean(KEY_IS_LOGGED_IN, true)
            .apply()

        registerUserInServer(googleId, email, name)
    }

    private fun registerUserInServer(googleId: String, email: String, name: String) {
        CoroutineScope(Dispatchers.IO).launch {
            try {
                val json = JSONObject().apply {
                    put("google_id", googleId)
                    put("email", email)
                    put("nombre_completo", name)
                    put("avatar_url", getUserAvatarUrl())
                }

                val mediaType = "application/json; charset=utf-8".toMediaType()
                val requestBody = json.toString().toRequestBody(mediaType)

                val request = Request.Builder()
                    .url("https://verifypay.ztx.es/api/register-google-user")
                    .post(requestBody)
                    .addHeader("Content-Type", "application/json")
                    .addHeader("Accept", "application/json")
                    .addHeader("User-Agent", "VerifyPay-Android/1.0")
                    .build()

                httpClient.newCall(request).execute().use { response ->
                    val responseBody = response.body?.string()

                    if (response.isSuccessful) {
                        try {
                            val jsonResponse = JSONObject(responseBody ?: "{}")
                            val success = jsonResponse.optBoolean("success", false)

                            if (success) {
                                val googleAccountId = jsonResponse.optLong("google_account_id", -1)

                                withContext(Dispatchers.Main) {
                                    val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
                                    prefs.edit()
                                        .putLong(KEY_GOOGLE_ACCOUNT_ID, googleAccountId)
                                        .apply()

                                    navigateToMain()
                                }
                            } else {
                                withContext(Dispatchers.Main) {
                                    Toast.makeText(this@LoginActivity, "Error al registrar usuario", Toast.LENGTH_SHORT).show()
                                }
                            }
                        } catch (e: Exception) {
                            withContext(Dispatchers.Main) {
                                Toast.makeText(this@LoginActivity, "Error en la respuesta del servidor", Toast.LENGTH_SHORT).show()
                            }
                        }
                    } else {
                        withContext(Dispatchers.Main) {
                            Toast.makeText(this@LoginActivity, "Error de conexión con el servidor", Toast.LENGTH_SHORT).show()
                        }
                    }
                }

            } catch (e: Exception) {
                withContext(Dispatchers.Main) {
                    Toast.makeText(this@LoginActivity, "Error de red: ${e.message}", Toast.LENGTH_SHORT).show()
                    navigateToMain()
                }
            }
        }
    }

    private fun isLoggedIn(): Boolean {
        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        return prefs.getBoolean(KEY_IS_LOGGED_IN, false)
    }

    fun navigateToMain() {
        val intent = Intent(this, MainActivity::class.java)
        startActivity(intent)
        finish()
    }

    fun logout() {
        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        prefs.edit()
            .putBoolean(KEY_IS_LOGGED_IN, false)
            .remove(KEY_GOOGLE_ID)
            .remove(KEY_USER_ID)
            .apply()

        googleSignInClient.signOut()
    }

    fun getGoogleId(): String {
        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        return prefs.getString(KEY_GOOGLE_ID, "") ?: ""
    }

    fun getUserId(): Long {
        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        return prefs.getLong(KEY_USER_ID, -1)
    }

    fun getUserAvatarUrl(): String? {
        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        return prefs.getString(KEY_USER_AVATAR_URL, null)
    }

    private fun openWhatsApp() {
        try {
            val phoneNumber = "51917319939"
            val message = "Hola, me gustaría obtener acceso a VerifyPay"
            val url = "https://wa.me/$phoneNumber?text=${Uri.encode(message)}"

            val intent = Intent(Intent.ACTION_VIEW)
            intent.data = Uri.parse(url)
            startActivity(intent)
        } catch (e: Exception) {
            Toast.makeText(this, "Error al abrir WhatsApp", Toast.LENGTH_SHORT).show()
        }
    }
}

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun LoginScreen(
    onGoogleSignIn: () -> Unit,
    onContactWhatsApp: () -> Unit
) {
    val isDarkTheme = androidx.compose.foundation.isSystemInDarkTheme()

    val textColor = if (isDarkTheme) Color.White else Color(0xFF1C1B1F)
    val secondaryTextColor = if (isDarkTheme) Color.White.copy(alpha = 0.7f) else Color(0xFF6B7280)
    val primaryColor = Color(0xFF4A90E2)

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
            containerColor = Color.Transparent
        ) { padding ->
            Column(
                modifier = Modifier
                    .fillMaxSize()
                    .padding(padding)
                    .padding(horizontal = 8.dp, vertical = 16.dp),
                horizontalAlignment = Alignment.CenterHorizontally,
                verticalArrangement = Arrangement.Center
            ) {
                Text(
                    text = "Iniciar sesión",
                    color = textColor,
                    fontSize = 28.sp,
                    fontWeight = FontWeight.Bold,
                    modifier = Modifier.padding(bottom = 8.dp)
                )

                Text(
                    text = "Inicia sesión con tu cuenta de Google para acceder a VerifyPay",
                    color = secondaryTextColor,
                    fontSize = 16.sp,
                    modifier = Modifier
                        .padding(horizontal = 24.dp)
                        .padding(bottom = 24.dp)
                )

                Row(
                    modifier = Modifier
                        .fillMaxWidth()
                        .padding(horizontal = 24.dp)
                        .padding(bottom = 48.dp),
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    Box(
                        modifier = Modifier
                            .weight(1f)
                            .height(1.dp)
                            .background(secondaryTextColor.copy(alpha = 0.3f))
                    )
                    Text(
                        text = "VERIFY PAY",
                        color = secondaryTextColor,
                        fontSize = 12.sp,
                        fontWeight = FontWeight.Medium,
                        letterSpacing = 1.sp,
                        modifier = Modifier.padding(horizontal = 16.dp)
                    )
                    Box(
                        modifier = Modifier
                            .weight(1f)
                            .height(1.dp)
                            .background(secondaryTextColor.copy(alpha = 0.3f))
                    )
                }

                OutlinedButton(
                    onClick = onGoogleSignIn,
                    modifier = Modifier
                        .fillMaxWidth()
                        .height(56.dp)
                        .padding(horizontal = 24.dp),
                    shape = RoundedCornerShape(12.dp),
                    colors = ButtonDefaults.outlinedButtonColors(
                        contentColor = textColor
                    ),
                    border = androidx.compose.foundation.BorderStroke(
                        1.dp,
                        secondaryTextColor.copy(alpha = 0.3f)
                    )
                ) {
                    Row(
                        verticalAlignment = Alignment.CenterVertically,
                        horizontalArrangement = Arrangement.Center
                    ) {
                        Icon(
                            painter = painterResource(id = R.drawable.ic_google),
                            contentDescription = "Google",
                            modifier = Modifier
                                .size(30.dp)
                                .padding(end = 12.dp),
                            tint = Color.Unspecified
                        )
                        Text(
                            text = "Continuar con Google",
                            fontWeight = FontWeight.Medium,
                            fontSize = 16.sp
                        )
                    }
                }

                Spacer(modifier = Modifier.height(48.dp))

                Text(
                    text = "¿No puedes acceder?",
                    color = secondaryTextColor,
                    fontSize = 14.sp,
                    modifier = Modifier.padding(bottom = 16.dp)
                )

                TextButton(
                    onClick = onContactWhatsApp,
                    modifier = Modifier.padding(horizontal = 24.dp)
                ) {
                    Text(
                        text = "Contáctanos",
                        color = primaryColor,
                        fontSize = 16.sp,
                        fontWeight = FontWeight.Medium
                    )
                }
            }
        }
    }
}
