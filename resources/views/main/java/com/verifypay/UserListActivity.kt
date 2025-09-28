package com.verifypay

import android.content.Context
import android.os.Bundle
import android.widget.Toast
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import androidx.compose.foundation.background
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Delete
import androidx.compose.material.icons.filled.Email
import androidx.compose.material.icons.filled.Person
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextOverflow
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import com.verifypay.ui.theme.VerifyPayTheme
import kotlinx.coroutines.*
import okhttp3.MediaType.Companion.toMediaType
import okhttp3.OkHttpClient
import okhttp3.Request
import okhttp3.RequestBody.Companion.toRequestBody
import org.json.JSONArray
import org.json.JSONObject
import java.util.concurrent.TimeUnit

class UserListActivity : ComponentActivity() {

    private val PREFS_NAME = "verify_pay_login"
    private val KEY_GOOGLE_ID = "google_id"

    private val httpClient = OkHttpClient.Builder()
        .connectTimeout(10, TimeUnit.SECONDS)
        .readTimeout(10, TimeUnit.SECONDS)
        .build()

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        enableEdgeToEdge()

        setContent {
            VerifyPayTheme {
                UserListScreen(
                    onBackClick = { finish() }
                )
            }
        }
    }

    private fun getGoogleId(): String {
        val prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        return prefs.getString(KEY_GOOGLE_ID, "") ?: ""
    }

    private fun loadUsers(callback: (List<User>) -> Unit) {
        CoroutineScope(Dispatchers.IO).launch {
            try {
                val googleId = getGoogleId()
                if (googleId.isEmpty()) {
                    withContext(Dispatchers.Main) { callback(emptyList()) }
                    return@launch
                }

                val request = Request.Builder()
                    .url("https://verifypay.ztx.es/api/users-by-google-id?google_id=$googleId")
                    .get()
                    .addHeader("Accept", "application/json")
                    .addHeader("User-Agent", "VerifyPay-Android/1.0")
                    .build()

                val response = httpClient.newCall(request).execute()
                response.use {
                    if (response.isSuccessful) {
                        val jsonResponse = JSONObject(response.body?.string() ?: "{}")
                        val success = jsonResponse.optBoolean("success", false)
                        if (success) {
                            val usersArray = jsonResponse.optJSONArray("users") ?: JSONArray()
                            val users = mutableListOf<User>()

                            for (i in 0 until usersArray.length()) {
                                val userJson = usersArray.getJSONObject(i)
                                val user = User(
                                    id = userJson.optLong("id", -1),
                                    nombre = userJson.optString("nombre", ""),
                                    apellido = userJson.optString("apellido", ""),
                                    email = userJson.optString("email", ""),
                                    roleName = userJson.optString("role_name", ""),
                                    activo = userJson.optBoolean("activo", true),
                                    createdAt = userJson.optString("created_at", "")
                                )
                                users.add(user)
                            }
                            withContext(Dispatchers.Main) { callback(users) }
                        } else {
                            withContext(Dispatchers.Main) { callback(emptyList()) }
                        }
                    } else {
                        withContext(Dispatchers.Main) { callback(emptyList()) }
                    }
                }
            } catch (e: Exception) {
                withContext(Dispatchers.Main) { callback(emptyList()) }
            }
        }
    }

    data class User(
        val id: Long,
        val nombre: String,
        val apellido: String,
        val email: String,
        val roleName: String,
        val activo: Boolean,
        val createdAt: String
    )

    @OptIn(ExperimentalMaterial3Api::class)
    @Composable
    fun UserListScreen(onBackClick: () -> Unit) {
        val isDarkTheme = androidx.compose.foundation.isSystemInDarkTheme()
        var users by remember { mutableStateOf<List<User>>(emptyList()) }
        var isLoading by remember { mutableStateOf(true) }
        var loadingUsers by remember { mutableStateOf<Set<Long>>(emptySet()) }
        var loadingRoles by remember { mutableStateOf<Set<Long>>(emptySet()) }
        var loadingStatuses by remember { mutableStateOf<Set<Long>>(emptySet()) }
        var showDeleteDialog by remember { mutableStateOf(false) }
        var userToDelete by remember { mutableStateOf<User?>(null) }

        val backgroundColor = if (isDarkTheme) Color(0xFF121212) else Color(0xFFF5F5F5)
        val surfaceColor = if (isDarkTheme) Color(0xFF1E1E1E) else Color.White
        val textColor = if (isDarkTheme) Color.White else Color(0xFF1C1B1F)
        val secondaryTextColor = if (isDarkTheme) Color.White.copy(alpha = 0.7f) else Color(0xFF6B7280)
        val primaryColor = Color(0xFF4A90E2)

        LaunchedEffect(Unit) {
            loadUsers { userList ->
                users = userList
                isLoading = false
            }
        }

        Scaffold(
            containerColor = backgroundColor,
            topBar = {
                TopAppBar(
                    title = {
                        Text(
                            text = "Usuarios Creados",
                            color = textColor,
                            fontWeight = FontWeight.Bold
                        )
                    },
                    navigationIcon = {
                        IconButton(onClick = onBackClick) {
                            Icon(
                                imageVector = Icons.Default.Person,
                                contentDescription = "Volver",
                                tint = textColor
                            )
                        }
                    },
                    colors = TopAppBarDefaults.topAppBarColors(
                        containerColor = surfaceColor
                    )
                )
            }
        ) { padding ->
            Box(
                modifier = Modifier
                    .fillMaxSize()
                    .padding(padding)
            ) {
                when {
                    isLoading -> {
                        Box(Modifier.fillMaxSize(), contentAlignment = Alignment.Center) {
                            CircularProgressIndicator(color = primaryColor)
                        }
                    }
                    users.isEmpty() -> {
                        Box(Modifier.fillMaxSize(), contentAlignment = Alignment.Center) {
                            Text(
                                text = "No hay usuarios creados",
                                color = secondaryTextColor,
                                fontSize = 16.sp
                            )
                        }
                    }
                    else -> {
                        LazyColumn(
                            modifier = Modifier
                                .fillMaxSize()
                                .padding(16.dp),
                            verticalArrangement = Arrangement.spacedBy(12.dp)
                        ) {
                            items(users, key = { user -> "${user.id}-${user.activo}-${user.roleName}" }) { user ->
                                UserCard(
                                    user = user,
                                    textColor = textColor,
                                    secondaryTextColor = secondaryTextColor,
                                    surfaceColor = surfaceColor,
                                    primaryColor = primaryColor,
                                    isLoadingRole = loadingRoles.contains(user.id),
                                    isLoadingStatus = loadingStatuses.contains(user.id),
                                    onUserStatusChanged = { userId, isActive ->
                                        loadingStatuses = loadingStatuses + userId
                                        updateUserStatus(userId, isActive, users) { updatedUsers ->
                                            users = updatedUsers
                                            loadingStatuses = loadingStatuses - userId
                                        }
                                    },
                                    onRoleChanged = { userId, newRole ->
                                        loadingRoles = loadingRoles + userId
                                        updateUserRole(userId, newRole, users) { updatedUsers ->
                                            users = updatedUsers
                                            loadingRoles = loadingRoles - userId
                                        }
                                    },
                                    onUserDeleted = { user ->
                                        userToDelete = user
                                        showDeleteDialog = true
                                    }
                                )
                            }
                        }
                    }
                }
            }
        }

        // Diálogo de confirmación para eliminar usuario
        if (showDeleteDialog && userToDelete != null) {
            AlertDialog(
                onDismissRequest = {
                    showDeleteDialog = false
                    userToDelete = null
                },
                title = {
                    Text(
                        text = "Confirmar Eliminación",
                        color = textColor,
                        fontWeight = FontWeight.Bold
                    )
                },
                text = {
                    Text(
                        text = "¿Estás seguro de que quieres eliminar a ${userToDelete?.nombre} ${userToDelete?.apellido}?\n\nEsta acción no se puede deshacer.",
                        color = textColor
                    )
                },
                confirmButton = {
                    TextButton(
                        onClick = {
                            userToDelete?.let { user ->
                                deleteUser(user.id, users) { updatedUsers ->
                                    users = updatedUsers
                                }
                            }
                            showDeleteDialog = false
                            userToDelete = null
                        }
                    ) {
                        Text(
                            text = "Eliminar",
                            color = Color(0xFFF44336),
                            fontWeight = FontWeight.Bold
                        )
                    }
                },
                dismissButton = {
                    TextButton(
                        onClick = {
                            showDeleteDialog = false
                            userToDelete = null
                        }
                    ) {
                        Text(
                            text = "Cancelar",
                            color = secondaryTextColor
                        )
                    }
                },
                containerColor = surfaceColor
            )
        }
    }

    @Composable
    fun UserCard(
        user: User,
        textColor: Color,
        secondaryTextColor: Color,
        surfaceColor: Color,
        primaryColor: Color,
        isLoadingRole: Boolean = false,
        isLoadingStatus: Boolean = false,
        onUserStatusChanged: (Long, Boolean) -> Unit,
        onRoleChanged: (Long, String) -> Unit,
        onUserDeleted: (User) -> Unit
    ) {
        Card(
            modifier = Modifier.fillMaxWidth(),
            shape = RoundedCornerShape(20.dp),
            colors = CardDefaults.cardColors(containerColor = surfaceColor),
            elevation = CardDefaults.cardElevation(defaultElevation = 6.dp)
        ) {
            Column(
                modifier = Modifier.padding(20.dp),
                verticalArrangement = Arrangement.spacedBy(12.dp)
            ) {
                Row(
                    modifier = Modifier.fillMaxWidth(),
                    verticalAlignment = Alignment.CenterVertically,
                    horizontalArrangement = Arrangement.SpaceBetween
                ) {
                    Row(
                        verticalAlignment = Alignment.CenterVertically,
                        horizontalArrangement = Arrangement.spacedBy(12.dp)
                    ) {
                        Box(
                            modifier = Modifier
                                .size(48.dp)
                                .clip(CircleShape)
                                .background(primaryColor.copy(alpha = 0.2f)),
                            contentAlignment = Alignment.Center
                        ) {
                            Icon(
                                imageVector = Icons.Default.Person,
                                contentDescription = "Avatar",
                                tint = primaryColor,
                                modifier = Modifier.size(28.dp)
                            )
                        }

                        Column {
                            Text(
                                text = "${user.nombre} ${user.apellido}",
                                color = textColor,
                                fontSize = 18.sp,
                                fontWeight = FontWeight.Bold,
                                maxLines = 1,
                                overflow = TextOverflow.Ellipsis
                            )
                            Row(verticalAlignment = Alignment.CenterVertically) {
                                Icon(
                                    imageVector = Icons.Default.Email,
                                    contentDescription = "Email",
                                    tint = secondaryTextColor,
                                    modifier = Modifier.size(14.dp)
                                )
                                Spacer(Modifier.width(4.dp))
                                Text(
                                    text = user.email,
                                    color = secondaryTextColor,
                                    fontSize = 13.sp,
                                    maxLines = 1,
                                    overflow = TextOverflow.Ellipsis
                                )
                            }
                        }
                    }

                    IconButton(
                        onClick = { onUserDeleted(user) },
                        modifier = Modifier.size(40.dp)
                    ) {
                        Icon(
                            imageVector = Icons.Filled.Delete,
                            contentDescription = "Eliminar usuario",
                            tint = Color(0xFFF44336),
                            modifier = Modifier.size(20.dp)
                        )
                    }
                }

                Divider(color = secondaryTextColor.copy(alpha = 0.2f))

                Row(
                    modifier = Modifier.fillMaxWidth(),
                    horizontalArrangement = Arrangement.SpaceBetween,
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    Column(horizontalAlignment = Alignment.Start) {
                        Text("Rol", color = secondaryTextColor, fontSize = 12.sp)
                        Box(contentAlignment = Alignment.Center) {
                            Switch(
                                checked = user.roleName == "Administrador",
                                onCheckedChange = { isAdmin ->
                                    if (!isLoadingRole) {
                                        val newRole = if (isAdmin) "Administrador" else "Empleado"
                                        onRoleChanged(user.id, newRole)
                                    }
                                },
                                enabled = !isLoadingRole,
                                colors = SwitchDefaults.colors(
                                    checkedThumbColor = Color.White,
                                    checkedTrackColor = Color(0xFF9C27B0),
                                    uncheckedThumbColor = Color.White,
                                    uncheckedTrackColor = Color(0xFF2196F3).copy(alpha = 0.5f)
                                )
                            )
                            if (isLoadingRole) {
                                CircularProgressIndicator(
                                    modifier = Modifier.size(20.dp),
                                    strokeWidth = 2.dp,
                                    color = primaryColor
                                )
                            }
                        }
                        Text(
                            text = if (user.roleName == "Administrador") "Administrador" else "Empleado",
                            fontSize = 12.sp,
                            color = if (user.roleName == "Administrador") Color(0xFF9C27B0) else Color(0xFF2196F3)
                        )
                    }

                    Column(horizontalAlignment = Alignment.CenterHorizontally) {
                        Text("Estado", color = secondaryTextColor, fontSize = 12.sp)
                        Box(contentAlignment = Alignment.Center) {
                            Switch(
                                checked = user.activo,
                                onCheckedChange = { isActive ->
                                    if (!isLoadingStatus) {
                                        onUserStatusChanged(user.id, isActive)
                                    }
                                },
                                enabled = !isLoadingStatus,
                                colors = SwitchDefaults.colors(
                                    checkedThumbColor = Color.White,
                                    checkedTrackColor = Color(0xFF4CAF50),
                                    uncheckedThumbColor = Color.White,
                                    uncheckedTrackColor = Color(0xFFF44336).copy(alpha = 0.5f)
                                )
                            )
                            if (isLoadingStatus) {
                                CircularProgressIndicator(
                                    modifier = Modifier.size(20.dp),
                                    strokeWidth = 2.dp,
                                    color = primaryColor
                                )
                            }
                        }
                        Text(
                            text = if (user.activo) "Activo" else "Inactivo",
                            fontSize = 12.sp,
                            color = if (user.activo) Color(0xFF4CAF50) else Color(0xFFF44336)
                        )
                    }
                }
            }
        }
    }

    private fun updateUserStatus(
        userId: Long,
        isActive: Boolean,
        currentUsers: List<User>,
        onSuccess: (List<User>) -> Unit
    ) {
        CoroutineScope(Dispatchers.IO).launch {
            try {
                val json = JSONObject().apply {
                    put("user_id", userId)
                    put("activo", isActive)
                }
                val mediaType = "application/json; charset=utf-8".toMediaType()
                val requestBody = json.toString().toRequestBody(mediaType)
                val request = Request.Builder()
                    .url("https://verifypay.ztx.es/api/update-user-status")
                    .post(requestBody)
                    .addHeader("Content-Type", "application/json")
                    .addHeader("Accept", "application/json")
                    .addHeader("User-Agent", "VerifyPay-Android/1.0")
                    .build()

                val response = httpClient.newCall(request).execute()
                response.use {
                    if (response.isSuccessful) {
                        loadUsers { updatedUsers -> onSuccess(updatedUsers) }
                    } else {
                        onSuccess(currentUsers)
                    }
                }
            } catch (e: Exception) {
                onSuccess(currentUsers)
            }
        }
    }

    private fun updateUserRole(
        userId: Long,
        newRole: String,
        currentUsers: List<User>,
        onSuccess: (List<User>) -> Unit
    ) {
        CoroutineScope(Dispatchers.IO).launch {
            try {
                val json = JSONObject().apply {
                    put("user_id", userId)
                    put("role_name", newRole)
                }
                val mediaType = "application/json; charset=utf-8".toMediaType()
                val requestBody = json.toString().toRequestBody(mediaType)
                val request = Request.Builder()
                    .url("https://verifypay.ztx.es/api/update-user-role")
                    .post(requestBody)
                    .addHeader("Content-Type", "application/json")
                    .addHeader("Accept", "application/json")
                    .addHeader("User-Agent", "VerifyPay-Android/1.0")
                    .build()

                val response = httpClient.newCall(request).execute()
                response.use {
                    if (response.isSuccessful) {
                        loadUsers { updatedUsers -> onSuccess(updatedUsers) }
                    } else {
                        onSuccess(currentUsers)
                    }
                }
            } catch (e: Exception) {
                onSuccess(currentUsers)
            }
        }
    }

    private fun deleteUser(
        userId: Long,
        currentUsers: List<User>,
        onSuccess: (List<User>) -> Unit
    ) {
        CoroutineScope(Dispatchers.IO).launch {
            try {
                val json = JSONObject().apply { put("user_id", userId) }
                val mediaType = "application/json; charset=utf-8".toMediaType()
                val requestBody = json.toString().toRequestBody(mediaType)

                val request = Request.Builder()
                    .url("https://verifypay.ztx.es/api/delete-user")
                    .post(requestBody)
                    .addHeader("Content-Type", "application/json")
                    .addHeader("Accept", "application/json")
                    .addHeader("User-Agent", "VerifyPay-Android/1.0")
                    .build()

                val response = httpClient.newCall(request).execute()
                response.use {
                    val jsonResponse = JSONObject(response.body?.string() ?: "{}")
                    val success = jsonResponse.optBoolean("success", false)

                    if (success) {
                        withContext(Dispatchers.Main) {
                            Toast.makeText(
                                this@UserListActivity,
                                "Usuario eliminado",
                                Toast.LENGTH_LONG
                            ).show()
                        }
                        withContext(Dispatchers.Main) {
                            loadUsers { updatedUsers -> onSuccess(updatedUsers) }
                        }
                    } else {
                        val errorMessage = jsonResponse.optString("message", "Error desconocido")
                        withContext(Dispatchers.Main) {
                            Toast.makeText(
                                this@UserListActivity,
                                "Error: $errorMessage",
                                Toast.LENGTH_LONG
                            ).show()
                            onSuccess(currentUsers)
                        }
                    }
                }
            } catch (e: Exception) {
                withContext(Dispatchers.Main) {
                    Toast.makeText(
                        this@UserListActivity,
                        "Error: ${e.message}",
                        Toast.LENGTH_LONG
                    ).show()
                    onSuccess(currentUsers)
                }
            }
        }
    }
}
