@extends('layout.app-login')

@section('title', 'VerifyPay - Acceso Denegado')

@section('content')
    <!-- ===== Page Wrapper Start ===== -->
    <div class="flex items-center justify-center min-h-screen bg-gradient-to-r from-gray-100 to-gray-300 dark:from-gray-800 dark:to-gray-900">
        <div class="text-center">
            <h1 class="mb-4 text-6xl font-semibold text-red-500 dark:text-red-400">403</h1>
            <p class="mb-4 text-lg text-gray-600 dark:text-gray-300">¡Acceso Denegado! No tienes permisos para acceder a esta página</p>
            <div class="animate-bounce">
              <svg class="mx-auto h-16 w-16 text-red-500 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
              </svg>
            </div>
            
            <!-- Información adicional -->
            <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg max-w-md mx-auto">
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">
                    Tu cuenta no tiene los permisos necesarios para ver este contenido. 
                    Si crees que esto es un error, contacta con el administrador del sistema.
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">
                    <strong>Código de error:</strong> 403 Forbidden
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    <strong>Usuario:</strong> {{ auth()->user()->email ?? 'No autenticado' }} | 
                    <strong>Rol:</strong> {{ auth()->user()->role->nombre ?? 'Sin rol asignado' }}
                </p>
            </div>

            <!-- Botones de acción -->
            <div class="space-y-3">
                <p class="text-gray-600 dark:text-gray-300">Vamos a llevarte de vuelta <a href="{{ route('signin') }}" class="text-blue-500 dark:text-blue-400 hover:text-blue-600 dark:hover:text-blue-300">Inicio</a>.</p>
                
                <a href="https://wa.me/51917319939" target="_blank"
                   class="inline-flex items-center justify-center px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                    </svg>
                    Contactar Soporte
                </a>
            </div>
          </div>
        </div>
    </div>
    <!-- ===== Page Wrapper End ===== -->
@endsection
