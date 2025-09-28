<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TransaccionApiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GoogleAccountController;

// Raíz: redirige al login
Route::get('/', function () {
    return redirect()->route('signin');
});

// Página de acceso denegado
Route::get('forbidden', function () {
    return view('errors.forbidden');
})->name('forbidden');

// Ruta de signin
Route::get('/signin', [AuthController::class, 'signin'])->name('signin');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas (requieren autenticación)
Route::middleware(['auth.custom'])->group(function () {
    // Ruta de home
    Route::get('/home', [HomeController::class, 'index'])->middleware('check.permissions:home,all')->name('home');
    
    // Ruta para obtener datos del gráfico 3
    Route::get('/chart-three-data', [HomeController::class, 'getChartThreeData'])->middleware('check.permissions:home,all');

    // Ruta de Transacciones
    Route::get('/transactions', [TransactionController::class, 'index'])->middleware('check.permissions:transactions,all')->name('transactions');

    // Ruta de usuarios (solo super-usuario)
    Route::get('/users', [UserController::class, 'index'])->middleware('check.permissions:users,all')->name('users');

    // Ruta de usuarios google (solo super-usuario)
    Route::get('/users-google', [GoogleAccountController::class, 'indexGoogle'])->middleware('check.permissions:users,all')->name('users-google');

    // Ruta de perfil
    Route::get('/profile', [ProfileController::class, 'index'])->middleware('check.permissions:profile,all')->name('profile');

    // API para obtener ID de cuenta Google del usuario logueado
    Route::get('/api/user-google-account-id', [TransaccionApiController::class, 'getUserGoogleAccountId']);
    
    // APIs para manejo del overlay
    Route::post('/api/overlay/marcar-vistas', [TransaccionApiController::class, 'markOverlayAsViewed']);
    Route::get('/api/overlay/vistas', [TransaccionApiController::class, 'getOverlayViewedTransactions']);
});


// Rutas para la API de Android (sin CSRF)
Route::withoutMiddleware(['web'])->group(function () {
    Route::post('/api/register-google-user', [TransaccionApiController::class, 'registerGoogleUser']);
    Route::post('/api/transacciones', [TransaccionApiController::class, 'store']);
    Route::get('/api/transacciones', [TransaccionApiController::class, 'index']);
    Route::get('/api/test', [TransaccionApiController::class, 'test']);
    Route::get('/api/test-table-structure', [TransaccionApiController::class, 'testTableStructure']);
    Route::post('/api/update-google-user-status', [TransaccionApiController::class, 'updateGoogleUserStatus']);
    Route::post('/api/asignar-licencia-usuario', [TransaccionApiController::class, 'asignarLicenciaUsuario']);
    Route::get('/api/google-users-licencias', [TransaccionApiController::class, 'getGoogleUsersLicencias']);
    Route::get('/api/check-expired-licenses', [TransaccionApiController::class, 'checkExpiredLicenses']);
    Route::post('/api/users', [UserController::class, 'store']);
    Route::get('/api/users-by-google-id', [UserController::class, 'getUsersByGoogleId']);
    Route::post('/api/update-user-status', [UserController::class, 'updateUserStatus']);
    Route::post('/api/update-user-role', [UserController::class, 'updateUserRole']);
    Route::post('/api/delete-user', [UserController::class, 'deleteUser']);
    Route::post('/api/device-info', [TransaccionApiController::class, 'updateDeviceInfo']);
    Route::get('/api/device-info', [TransaccionApiController::class, 'getDeviceInfo']);
    Route::get('/api/google-account-by-google-id', [TransaccionApiController::class, 'getGoogleAccountByGoogleId']);
    Route::post('/api/transacciones-debug', [TransaccionApiController::class, 'store']);
    Route::get('/api/transacciones-debug', [TransaccionApiController::class, 'store']);
    
    // Rutas para GoogleAccount Licencias
    Route::post('/api/asignar-licencia-usuario', [GoogleAccountController::class, 'asignarLicencia']);
    Route::post('/api/actualizar-licencia-usuario', [GoogleAccountController::class, 'actualizarLicencia']);
    Route::post('/api/update-google-user-status', [GoogleAccountController::class, 'updateStatus']);
    Route::post('/api/delete-google-user', [GoogleAccountController::class, 'deleteGoogleUser']);
    Route::get('/api/google-users-licencias', [GoogleAccountController::class, 'getLicenciasData']);
});

// Las rutas API para GoogleAccount ya están definidas en el grupo withoutMiddleware arriba

// API para actualizaciones en tiempo real de la web
Route::get('/api/transacciones-recientes', [TransaccionApiController::class, 'getRecientes']);

// API para notificaciones del header
Route::match(['GET', 'POST'], '/api/notificaciones', [TransaccionApiController::class, 'getNotificaciones']);
Route::post('/api/notificaciones/marcar-vistas', [TransaccionApiController::class, 'markNotificationsAsViewed']);

// 🔹 PWA Routes
Route::get('/manifest.json', function () {
    return response()->json([
        'name' => 'VerifyPay',
        'short_name' => 'VerifyPay',
        'description' => 'Sistema profesional de verificación y gestión de pagos. Accede a tu cuenta para gestionar transacciones de forma segura.',
        'start_url' => '/',
        'display' => 'standalone',
        'background_color' => '#ffffff',
        'theme_color' => '#1f2937',
        'orientation' => 'portrait-primary',
        'scope' => '/',
        'lang' => 'es',
        'categories' => ['finance', 'business', 'verificación', 'transacciones', 'sistema de pagos'],
        'icons' => [
            [
                'src' => '/images/logo/sidebar-logo-dark.png',
                'sizes' => '192x192',
                'type' => 'image/png',
                'purpose' => 'any'
            ],
            [
                'src' => '/images/logo/sidebar-logo-dark.png',
                'sizes' => '384x384',
                'type' => 'image/png',
                'purpose' => 'any'
            ],
            [
                'src' => '/images/logo/sidebar-logo-dark.png',
                'sizes' => '512x512',
                'type' => 'image/png',
                'purpose' => 'any'
            ]
        ]
    ])->header('Content-Type', 'application/manifest+json');
});