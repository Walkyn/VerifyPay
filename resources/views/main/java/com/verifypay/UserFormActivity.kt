package com.verifypay

import android.content.Context
import android.os.Bundle
import android.widget.Toast
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import androidx.compose.foundation.background
import androidx.compose.foundation.isSystemInDarkTheme
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Add
import androidx.compose.material.icons.filled.Close
import androidx.compose.material.icons.filled.Person
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.blur
import androidx.compose.ui.graphics.Brush
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import com.verifypay.ui.theme.VerifyPayTheme
import okhttp3.*
import okhttp3.MediaType.Companion.toMediaType
import okhttp3.RequestBody.Companion.toRequestBody
import org.json.JSONObject
import java.util.concurrent.TimeUnit

data class UserFormData(
    val googleId: String = "",
    val nombre: String = "",
    val apellido: String = "",
    val email: String = "",
    val password: String = "",
    val roleId: Long = 1L,
    val activo: Boolean = true
)

data class Role(
    val id: Long,
    val nombre: String,
    val descripcion: String?,
    val activo: Boolean
)

class UserFormActivity : ComponentActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        enableEdgeToEdge()

        setContent {
            VerifyPayTheme {
                UserFormScreen(
                    onUserCreated = { success ->
                        if (success) {
                            setResult(RESULT_OK)
                            finish()
                        }
                    },
                    onCancel = {
                        setResult(RESULT_CANCELED)
                        finish()
                    }
                )
            }
        }
    }

    fun createUser(userData: UserFormData, callback: (Boolean) -> Unit, onError: (String) -> Unit = {}) {
        Thread {
            try {
                val json = JSONObject().apply {
                    put("google_id", userData.googleId)
                    put("nombre", userData.nombre)
                    put("apellido", userData.apellido)
                    put("email", userData.email)
                    put("password", userData.password)
                    put("role_id", userData.roleId)
                    put("activo", userData.activo)
                }

                val request = Request.Builder()
                    .url("https://verifypay.ztx.es/api/users")
                    .post(json.toString().toRequestBody("application/json; charset=utf-8".toMediaType()))
                    .addHeader("Content-Type", "application/json")
                    .addHeader("Accept", "application/json")
                    .addHeader("User-Agent", "VerifyPay-Android/1.0")
                    .build()

                val httpClient = OkHttpClient.Builder()
                    .connectTimeout(30, TimeUnit.SECONDS)
                    .readTimeout(30, TimeUnit.SECONDS)
                    .writeTimeout(30, TimeUnit.SECONDS)
                    .build()

                httpClient.newCall(request).execute().use { response ->
                    val responseBody = response.body?.string()

                    if (response.isSuccessful) {
                        val jsonResponse = JSONObject(responseBody ?: "{}")
                        val success = jsonResponse.optBoolean("success", false)

                        if (success) {
                            android.os.Handler(android.os.Looper.getMainLooper()).post {
                                Toast.makeText(
                                    this@UserFormActivity,
                                    "Usuario creado exitosamente",
                                    Toast.LENGTH_LONG
                                ).show()
                            }
                        } else {
                            val specificError = extractErrorMessage(jsonResponse)
                            android.os.Handler(android.os.Looper.getMainLooper()).post {
                                onError(specificError)
                            }
                        }
                        callback(success)
                    } else {
                        val jsonResponse = try {
                            JSONObject(responseBody ?: "{}")
                        } catch (_: Exception) {
                            JSONObject()
                        }
                        val specificError = handleHttpError(response.code, jsonResponse)
                        android.os.Handler(android.os.Looper.getMainLooper()).post {
                            onError(specificError)
                        }
                        callback(false)
                    }
                }
            } catch (e: Exception) {
                val errorMessage = when {
                    e.message?.contains("timeout", ignoreCase = true) == true ->
                        "Tiempo de espera agotado. Verifica tu conexión."
                    e.message?.contains("network", ignoreCase = true) == true ->
                        "Error de conexión. Verifica tu internet."
                    e.message?.contains("host", ignoreCase = true) == true ->
                        "Servidor no disponible. Inténtalo más tarde."
                    else -> "Error de conexión. Inténtalo de nuevo."
                }

                android.os.Handler(android.os.Looper.getMainLooper()).post {
                    onError(errorMessage)
                }
                callback(false)
            }
        }.start()
    }

    private fun extractErrorMessage(jsonResponse: JSONObject): String {
        val errors = jsonResponse.optJSONObject("errors")
        val details = jsonResponse.optJSONObject("details")
        val validationErrors = errors ?: details

        if (validationErrors != null) {
            val emailError = validationErrors.optString("email", "")
            if (emailError.isNotEmpty()) {
                return mapValidationError(emailError)
            }
            val emailArray = validationErrors.optJSONArray("email")
            if (emailArray != null && emailArray.length() > 0) {
                return mapValidationError(emailArray.optString(0, ""))
            }
            return "Datos inválidos. Revisa la información ingresada."
        }

        val serverMessage = jsonResponse.optString("message", "")
        return if (serverMessage.isNotEmpty()) serverMessage else "Error al crear el usuario. Inténtalo de nuevo."
    }

    private fun handleHttpError(code: Int, jsonResponse: JSONObject): String {
        return when (code) {
            400, 422 -> extractErrorMessage(jsonResponse)
            404 -> "Servicio no disponible. Verifica tu conexión."
            500 -> "Error interno del servidor. Inténtalo más tarde."
            else -> jsonResponse.optString("message", "Error al crear el usuario. Inténtalo de nuevo.")
        }
    }

    private fun mapValidationError(error: String): String {
        return when {
            error.contains("validation.unique") -> "Este email ya está registrado. Usa un email diferente."
            error.contains("validation.email") -> "Formato de email inválido."
            error.contains("validation.required") -> "El email es obligatorio."
            else -> error
        }
    }
}

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun UserFormScreen(
    onUserCreated: (Boolean) -> Unit,
    onCancel: () -> Unit
) {
    val context = LocalContext.current
    val isDarkTheme = isSystemInDarkTheme()
    var errorMessage by remember { mutableStateOf("") }

    var userFormData by remember { mutableStateOf(UserFormData()) }
    var roles by remember { mutableStateOf<List<Role>>(emptyList()) }
    var isCreating by remember { mutableStateOf(false) }
    var expanded by remember { mutableStateOf(false) }
    var selectedRole by remember { mutableStateOf<Role?>(null) }

    val textColor = if (isDarkTheme) Color.White else Color(0xFF1C1B1F)
    val secondaryTextColor = if (isDarkTheme) Color.White.copy(alpha = 0.7f) else Color(0xFF6B7280)
    val primaryColor = Color(0xFF4A90E2)

    LaunchedEffect(Unit) {
        val fixedRoles = listOf(
            Role(2L, "Administrador", "Administrador del sistema con permisos elevados", true),
            Role(3L, "Empleado", "Empleado con permisos básicos del sistema", true)
        )
        roles = fixedRoles
        selectedRole = fixedRoles.first()
        userFormData = userFormData.copy(roleId = fixedRoles.first().id)

        val prefs = context.getSharedPreferences("verify_pay_login", Context.MODE_PRIVATE)
        val googleId = prefs.getString("google_id", "") ?: ""
        userFormData = userFormData.copy(googleId = googleId)
    }

    LaunchedEffect(userFormData.roleId, roles) {
        selectedRole = roles.find { it.id == userFormData.roleId }
    }

    Box(
        modifier = Modifier
            .fillMaxSize()
            .background(
                brush = Brush.verticalGradient(
                    colors = if (isDarkTheme) {
                        listOf(Color(0xFF0D0D0D), Color(0xFF1C1C1C), Color(0xFF121212))
                    } else {
                        listOf(Color(0xFFF9FAFB), Color(0xFFE5E7EB), Color(0xFFF9FAFB))
                    }
                )
            )
    ) {
        Box(
            modifier = Modifier
                .fillMaxSize()
                .blur(80.dp)
                .background(
                    brush = Brush.radialGradient(
                        colors = listOf(primaryColor.copy(alpha = 0.15f), Color.Transparent),
                        radius = 900f
                    )
                )
        )

        Scaffold(
            containerColor = Color.Transparent,
            topBar = {
                TopAppBar(
                    title = {
                        Row(verticalAlignment = Alignment.CenterVertically) {
                            Icon(
                                imageVector = Icons.Filled.Person,
                                contentDescription = null,
                                tint = primaryColor,
                                modifier = Modifier.size(24.dp)
                            )
                            Spacer(Modifier.width(12.dp))
                            Text("Agregar Usuario", color = textColor, fontWeight = FontWeight.Bold)
                        }
                    },
                    navigationIcon = {
                        IconButton(onClick = onCancel, enabled = !isCreating) {
                            Icon(Icons.Filled.Close, contentDescription = "Cerrar", tint = secondaryTextColor)
                        }
                    },
                    colors = TopAppBarDefaults.topAppBarColors(containerColor = Color.Transparent)
                )
            }
        ) { padding ->
            LazyColumn(
                modifier = Modifier
                    .fillMaxSize()
                    .padding(padding)
                    .padding(horizontal = 20.dp, vertical = 16.dp),
                verticalArrangement = Arrangement.spacedBy(20.dp)
            ) {
                item {
                    SectionCard(title = "Información Personal", textColor = textColor) {
                        Row(horizontalArrangement = Arrangement.spacedBy(8.dp), modifier = Modifier.fillMaxWidth()) {
                            CustomInput(
                                value = userFormData.nombre,
                                onValueChange = { userFormData = userFormData.copy(nombre = it) },
                                label = "Nombre *",
                                placeholder = "Juan",
                                textColor,
                                secondaryTextColor,
                                primaryColor,
                                modifier = Modifier.weight(1f)
                            )
                            CustomInput(
                                value = userFormData.apellido,
                                onValueChange = { userFormData = userFormData.copy(apellido = it) },
                                label = "Apellido *",
                                placeholder = "Pérez",
                                textColor,
                                secondaryTextColor,
                                primaryColor,
                                modifier = Modifier.weight(1f)
                            )
                        }
                    }
                }

                item {
                    SectionCard(title = "Credenciales de Acceso", textColor = textColor) {
                        CustomInput(
                            value = userFormData.email,
                            onValueChange = {
                                userFormData = userFormData.copy(email = it)
                                errorMessage = ""
                            },
                            label = "Email *",
                            placeholder = "usuario@ejemplo.com",
                            textColor,
                            secondaryTextColor,
                            primaryColor,
                            modifier = Modifier.fillMaxWidth()
                        )
                        if (errorMessage.isNotEmpty()) {
                            Text(
                                text = errorMessage,
                                color = Color(0xFFF44336),
                                fontSize = 12.sp,
                                modifier = Modifier.padding(top = 4.dp, start = 16.dp)
                            )
                        }
                        CustomInput(
                            value = userFormData.password,
                            onValueChange = { userFormData = userFormData.copy(password = it) },
                            label = "Contraseña *",
                            placeholder = "Mínimo 8 caracteres",
                            textColor,
                            secondaryTextColor,
                            primaryColor,
                            modifier = Modifier.fillMaxWidth()
                        )
                    }
                }

                item {
                    SectionCard(title = "Permisos y Estado", textColor = textColor) {
                        Text("Rol del Usuario", color = textColor, fontWeight = FontWeight.Medium, fontSize = 14.sp)
                        ExposedDropdownMenuBox(
                            expanded = expanded,
                            onExpandedChange = { expanded = !expanded }
                        ) {
                            OutlinedTextField(
                                value = selectedRole?.nombre ?: "Seleccionar rol *",
                                onValueChange = {},
                                readOnly = true,
                                modifier = Modifier.fillMaxWidth().menuAnchor(),
                                label = { Text("Seleccione un rol", color = secondaryTextColor) },
                                trailingIcon = { ExposedDropdownMenuDefaults.TrailingIcon(expanded) },
                                shape = RoundedCornerShape(12.dp),
                                colors = OutlinedTextFieldDefaults.colors(
                                    focusedTextColor = textColor,
                                    unfocusedTextColor = textColor,
                                    focusedBorderColor = primaryColor,
                                    unfocusedBorderColor = secondaryTextColor.copy(alpha = 0.5f)
                                )
                            )
                            ExposedDropdownMenu(expanded = expanded, onDismissRequest = { expanded = false }) {
                                roles.forEach { role ->
                                    DropdownMenuItem(
                                        text = { Text(role.nombre, color = textColor) },
                                        onClick = {
                                            selectedRole = role
                                            userFormData = userFormData.copy(roleId = role.id)
                                            expanded = false
                                        }
                                    )
                                }
                            }
                        }

                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            verticalAlignment = Alignment.CenterVertically,
                            horizontalArrangement = Arrangement.SpaceBetween
                        ) {
                            Column(Modifier.weight(1f)) {
                                Text("Estado del Usuario", color = textColor, fontWeight = FontWeight.Medium, fontSize = 14.sp)
                                Text(
                                    if (userFormData.activo) "Usuario activo" else "Usuario inactivo",
                                    color = if (userFormData.activo) Color(0xFF4CAF50) else Color(0xFFF44336),
                                    fontSize = 12.sp
                                )
                            }
                            Switch(
                                checked = userFormData.activo,
                                onCheckedChange = { userFormData = userFormData.copy(activo = it) },
                                colors = SwitchDefaults.colors(
                                    checkedThumbColor = Color.White,
                                    checkedTrackColor = primaryColor
                                )
                            )
                        }
                    }
                }

                item {
                    Button(
                        onClick = {
                            isCreating = true
                            errorMessage = ""
                            (context as UserFormActivity).createUser(userFormData,
                                callback = { success ->
                                    isCreating = false
                                    onUserCreated(success)
                                },
                                onError = { error ->
                                    isCreating = false
                                    errorMessage = error
                                }
                            )
                        },
                        enabled = !isCreating && isFormValid(userFormData),
                        modifier = Modifier.fillMaxWidth().height(48.dp),
                        shape = RoundedCornerShape(16.dp),
                        colors = ButtonDefaults.buttonColors(
                            containerColor = primaryColor,
                            contentColor = Color.White,
                            disabledContainerColor = secondaryTextColor.copy(alpha = 0.3f)
                        )
                    ) {
                        if (isCreating) {
                            CircularProgressIndicator(modifier = Modifier.size(22.dp), color = Color.White, strokeWidth = 3.dp)
                            Spacer(Modifier.width(12.dp))
                        }
                        Icon(if (isCreating) Icons.Filled.Person else Icons.Filled.Add, contentDescription = null)
                        Spacer(Modifier.width(8.dp))
                        Text(if (isCreating) "Creando Usuario..." else "Crear Usuario", fontWeight = FontWeight.Bold)
                    }
                }
            }
        }
    }
}

@Composable
fun SectionCard(title: String, textColor: Color, content: @Composable ColumnScope.() -> Unit) {
    Column(
        modifier = Modifier
            .fillMaxWidth()
            .padding(vertical = 8.dp),
        verticalArrangement = Arrangement.spacedBy(12.dp)
    ) {
        Text(title, color = textColor, fontWeight = FontWeight.Bold, fontSize = 15.sp)
        content()
    }
}

@Composable
fun CustomInput(
    value: String,
    onValueChange: (String) -> Unit,
    label: String,
    placeholder: String,
    textColor: Color,
    secondaryTextColor: Color,
    primaryColor: Color,
    modifier: Modifier = Modifier
) {
    OutlinedTextField(
        value = value,
        onValueChange = onValueChange,
        label = { Text(label, color = secondaryTextColor) },
        placeholder = { Text(placeholder, color = secondaryTextColor.copy(alpha = 0.6f)) },
        modifier = modifier,
        shape = RoundedCornerShape(12.dp),
        colors = OutlinedTextFieldDefaults.colors(
            focusedTextColor = textColor,
            unfocusedTextColor = textColor,
            focusedBorderColor = primaryColor,
            unfocusedBorderColor = secondaryTextColor.copy(alpha = 0.5f)
        )
    )
}

private fun isFormValid(userData: UserFormData): Boolean {
    return userData.nombre.length >= 2 &&
        userData.apellido.length >= 2 &&
        userData.email.contains("@") &&
        userData.password.length >= 8 &&
        userData.roleId > 0
}
