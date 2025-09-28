@extends('layout.app')
@section('title', 'VerifyPay - Perfil')

@section('content')
    <div x-data="{ isProfileInfoModal: false, isProfileAddressModal: false, isPaymentMethodsModal: false }">
        <main>
            <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6">
                    <h3 class="mb-5 text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-7">
                        Perfil de Google
                    </h3>

                    <div class="p-5 mb-6 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6">
                        <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
                            <div class="flex flex-col items-center w-full gap-6 xl:flex-row">
                                <div class="w-20 h-20 overflow-hidden border border-gray-200 rounded-full dark:border-gray-800">
                                    @if (Auth::check() && Auth::user()->googleAccount && Auth::user()->googleAccount->avatar_url)
                                        <img src="{{ Auth::user()->googleAccount->avatar_url }}" alt="Avatar de Google" class="w-full h-full object-cover" />
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-slate-600 to-slate-800 border-2 border-slate-500 flex items-center justify-center shadow-lg">
                                            <span class="text-white font-semibold text-lg">
                                                @if (Auth::check() && Auth::user()->googleAccount)
                                                    {{ strtoupper(substr(Auth::user()->googleAccount->nombre, 0, 1) . substr(Auth::user()->googleAccount->apellido, 0, 1)) }}
                                                @else
                                                    {{ Auth::check() ? strtoupper(substr(Auth::user()->nombre, 0, 1) . substr(Auth::user()->apellido, 0, 1)) : 'U' }}
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                <div class="order-3 xl:order-2">
                                    <h4 class="mb-2 text-lg font-semibold text-center text-gray-800 dark:text-white/90 xl:text-left">
                                        @if (Auth::check() && Auth::user()->googleAccount)
                                            {{ Auth::user()->googleAccount->nombre }} {{ Auth::user()->googleAccount->apellido }}
                                        @else
                                            {{ Auth::check() ? Auth::user()->nombre . ' ' . Auth::user()->apellido : 'Usuario' }}
                                        @endif
                                    </h4>
                                    <div class="flex flex-col items-center gap-1 text-center xl:flex-row xl:gap-3 xl:text-left">
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            @if (Auth::check() && Auth::user()->googleAccount)
                                                {{ Auth::user()->googleAccount->email }}
                                            @else
                                                Usuario
                                            @endif
                                        </p>
                                        @if (Auth::check() && Auth::user()->googleAccount)
                                            <div class="hidden h-3.5 w-px bg-gray-300 dark:bg-gray-700 xl:block"></div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ Auth::user()->googleAccount->estado === 'activo' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                                {{ ucfirst(Auth::user()->googleAccount->estado) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-5 mb-6 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6">
                        <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-6">
                                    Información de usuario del Sistema
                                </h4>

                                @if (Auth::check() && Auth::user()->googleAccount)
                                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 lg:gap-4">
                                        <div>
                                            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">
                                                Rol de usuario
                                            </p>
                                            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 border border-blue-200 dark:border-blue-700">
                                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                                                {{ ucfirst(Auth::user()->role->nombre) }}
                                            </div>
                                        </div>

                                        <div>
                                            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">
                                                Licencia
                                            </p>

                                            @if (Auth::user()->googleAccount && Auth::user()->googleAccount->fecha_inicio_licencia)
                                                @php
                                                    $fechaInicio = \Carbon\Carbon::parse(Auth::user()->googleAccount->fecha_inicio_licencia);
                                                    $fechaFin = Auth::user()->googleAccount->fecha_fin_licencia
                                                        ? \Carbon\Carbon::parse(Auth::user()->googleAccount->fecha_fin_licencia)
                                                        : $fechaInicio->copy()->addDays(Auth::user()->googleAccount->dias_licencia);

                                                    $ahora = \Carbon\Carbon::now();
                                                    
                                                    // Calcular días restantes como días enteros (igual que en la tabla usersgoogle)
                                                    $diffTime = $fechaFin->getTimestamp() - $ahora->getTimestamp();
                                                    $diasRestantes = max(0, floor($diffTime / (24 * 60 * 60)));

                                                    $totalSegundosRestantes = $ahora->diffInSeconds($fechaFin, false);
                                                    $horasRestantes = floor($totalSegundosRestantes / 3600);
                                                    $minutosRestantes = floor(($totalSegundosRestantes % 3600) / 60);
                                                    $segundosRestantes = $totalSegundosRestantes % 60;

                                                    $licenciaActiva = $fechaFin->isFuture();
                                                    $menosDe24Horas = $totalSegundosRestantes < 86400 && $totalSegundosRestantes > 0;
                                                @endphp

                                                @if (!$licenciaActiva)
                                                    <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-700">
                                                        <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                                                        Vencida
                                                    </div>
                                                @elseif($menosDe24Horas)
                                                    <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400 border border-orange-200 dark:border-orange-700">
                                                        <div class="w-2 h-2 bg-orange-500 rounded-full mr-2 animate-pulse"></div>
                                                        <span id="tiempo-restante">{{ $horasRestantes }}h {{ $minutosRestantes }}m {{ $segundosRestantes }}s</span>
                                                    </div>
                                                    <script>
                                                        setInterval(function() {
                                                            const ahora = new Date();
                                                            const fechaFin = new Date('{{ $fechaFin->toISOString() }}');
                                                            const diffTime = fechaFin.getTime() - ahora.getTime();

                                                            if (diffTime > 0) {
                                                                const horas = Math.floor(diffTime / (1000 * 60 * 60));
                                                                const minutos = Math.floor((diffTime % (1000 * 60 * 60)) / (1000 * 60));
                                                                const segundos = Math.floor((diffTime % (1000 * 60)) / 1000);

                                                                document.getElementById('tiempo-restante').textContent = horas + 'h ' + minutos + 'm ' + segundos + 's';
                                                            } else {
                                                                location.reload();
                                                            }
                                                        }, 1000);
                                                    </script>
                                                @elseif($diasRestantes <= 7)
                                                    <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-700">
                                                        <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></div>
                                                        {{ $diasRestantes }} días restantes
                                                    </div>
                                                @else
                                                    <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-700">
                                                        <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                                        {{ $diasRestantes }} días restantes
                                                    </div>
                                                @endif
                                            @else
                                                <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400 border border-gray-200 dark:border-gray-700">
                                                    <div class="w-2 h-2 bg-gray-500 rounded-full mr-2"></div>
                                                    Sin licencia
                                                </div>
                                            @endif
                                        </div>

                                        <div>
                                            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">
                                                Fecha de Registro
                                            </p>
                                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                                {{ \Carbon\Carbon::parse(Auth::user()->googleAccount->created_at)->format('d/m/Y') }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">
                                                Inicio de Licencia
                                            </p>
                                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                                @if (Auth::user()->googleAccount->fecha_inicio_licencia)
                                                    {{ \Carbon\Carbon::parse(Auth::user()->googleAccount->fecha_inicio_licencia)->format('d/m/Y') }}
                                                @else
                                                    <span class="text-gray-400">No definida</span>
                                                @endif
                                            </p>
                                        </div>

                                        <div>
                                            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">
                                                Fin de Licencia
                                            </p>
                                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                                @if (Auth::user()->googleAccount->fecha_fin_licencia)
                                                    {{ \Carbon\Carbon::parse(Auth::user()->googleAccount->fecha_fin_licencia)->format('d/m/Y') }}
                                                @else
                                                    <span class="text-gray-400">No definida</span>
                                                @endif
                                            </p>
                                        </div>

                                        <div>
                                            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">
                                                Duración Total
                                            </p>
                                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                                {{ Auth::user()->googleAccount->dias_licencia }} días
                                            </p>
                                        </div>
                                    </div>

                                    <h5 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3 flex items-center pt-3 gap-2">
                                        Información del Dispositivo
                                    </h5>

                                    <div class="w-full sm:w-1/2 md:w-1/2 lg:w-1/2 xl:w-1/2 p-4 bg-gray-50 dark:bg-gray-800/50 rounded-xl border border-gray-200 dark:border-gray-700">
                                        <div x-data="deviceInfo()" x-init="loadDeviceInfo()" class="flex items-center gap-3">
                                            <div class="relative flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100/80 dark:bg-gray-700/60">
                                                <svg class="h-5 w-5 text-gray-600 dark:text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M7 2C5.89543 2 5 2.89543 5 4V20C5 21.1046 5.89543 22 7 22H17C18.1046 22 19 21.1046 19 20V4C19 2.89543 18.1046 2 17 2H7ZM7 4H17V18H7V4ZM7 20H17V20.01H7V20Z" />
                                                </svg>

                                                <div class="absolute -top-0.5 -right-0.5 h-2.5 w-2.5 rounded-full ring-2 ring-white dark:ring-gray-800 transition-colors duration-300"
                                                    :class="{
                                                        'bg-green-500': deviceStatus === 'active',
                                                        'bg-yellow-500': deviceStatus === 'connecting',
                                                        'bg-red-500': deviceStatus === 'inactive'
                                                    }">
                                                    <div class="h-full w-full rounded-full animate-ping opacity-75 transition-colors duration-300"
                                                        :class="{
                                                            'bg-green-400': deviceStatus === 'active',
                                                            'bg-yellow-400': deviceStatus === 'connecting',
                                                            'bg-red-400': deviceStatus === 'inactive'
                                                        }"
                                                        x-show="deviceStatus === 'active' || deviceStatus === 'connecting'">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="flex-1 min-w-0">
                                                <h6 class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate" x-text="deviceName">
                                                    Cargando...
                                                </h6>
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 flex items-center gap-1">
                                                    <span x-text="lastVerificationText">Verificando...</span>

                                                    <svg x-show="deviceStatus === 'active'" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" class="text-green-500">
                                                        <path fill="currentColor" d="M5.1 20.25q-1.425-1.375-2.262-3.238T2 13q0-2.075.788-3.9t2.137-3.175T8.1 3.788T12 3t3.9.788t3.175 2.137T21.213 9.1T22 13q0 2.15-.837 4.025T18.9 20.25l-1.4-1.4q1.15-1.1 1.825-2.613T20 13q0-3.35-2.325-5.675T12 5T6.325 7.325T4 13q0 1.725.675 3.225t1.85 2.6zm2.825-2.825q-.875-.825-1.4-1.963T6 13q0-2.5 1.75-4.25T12 7t4.25 1.75T18 13q0 1.325-.525 2.475t-1.4 1.95L14.65 16q.625-.575.988-1.35T16 13q0-1.65-1.175-2.825T12 9t-2.825 1.175T8 13q0 .9.363 1.663T9.35 16zM12 15q-.825 0-1.412-.587T10 13t.588-1.412T12 11t1.413.588T14 13t-.587 1.413T12 15" />
                                                    </svg>

                                                    <svg x-show="deviceStatus === 'connecting'" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" class="text-yellow-500">
                                                        <path fill="currentColor" d="M5.1 20.25q-1.425-1.375-2.262-3.238T2 13q0-2.075.788-3.9t2.137-3.175T8.1 3.788T12 3q2.8 0 5.075 1.363T20.675 8H18.25q-1.125-1.375-2.738-2.187T12 5Q8.65 5 6.325 7.325T4 13q0 1.725.675 3.225t1.85 2.6zm2.825-2.825q-.875-.825-1.4-1.963T6 13q0-2.5 1.75-4.25T12 7t4.25 1.75T18 13q0 1.325-.525 2.475t-1.4 1.95L14.65 16q.625-.575.988-1.35T16 13q0-1.65-1.175-2.825T12 9t-2.825 1.175T8 13q0 .9.363 1.663T9.35 16zM12 15q-.825 0-1.412-.587T10 13t.588-1.412T12 11t1.413.588T14 13t-.587 1.413T12 15m9 5q-.425 0-.712-.288T20 19t.288-.712T21 18t.713.288T22 19t-.288.713T21 20m-1-4v-6h2v6z" />
                                                    </svg>

                                                    <svg x-show="deviceStatus === 'inactive'" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" class="text-red-500">
                                                        <path fill="currentColor" d="M5.1 20.25q-1.425-1.375-2.262-3.238T2 13q0-2.075.788-3.9t2.137-3.175T8.1 3.788T12 3t3.9.788t3.175 2.137T21.213 9.1T22 13q0 2.15-.837 4.025T18.9 20.25l-1.4-1.4q1.15-1.1 1.825-2.613T20 13q0-3.35-2.325-5.675T12 5T6.325 7.325T4 13q0 1.725.675 3.225t1.85 2.6zm2.825-2.825q-.875-.825-1.4-1.963T6 13q0-2.5 1.75-4.25T12 7t4.25 1.75T18 13q0 1.325-.525 2.475t-1.4 1.95L14.65 16q.625-.575.988-1.35T16 13q0-1.65-1.175-2.825T12 9t-2.825 1.175T8 13q0 .9.363 1.663T9.35 16zM12 15q-.825 0-1.412-.587T10 13t.588-1.412T12 11t1.413.588T14 13t-.587 1.413T12 15m9 5q-.425 0-.712-.288T20 19t.288-.712T21 18t.713.288T22 19t-.288.713T21 20m-1-4v-6h2v6z" />
                                                    </svg>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function deviceInfo() {
            return {
                deviceName: 'Cargando...',
                deviceStatus: 'connecting',
                lastVerificationText: 'Verificando...',
                hasLoadedOnce: false,
                lastKnownDevice: null,
                checkTimer: null,

                init() {
                    this.loadDeviceInfo();
                    this.startStatusCheck();
                },

                updateStatus(status, lastVerification) {
                    this.deviceStatus = status;
                    
                    // Formatear el texto de verificación igual que en el sidebar
                    if (status === 'active') {
                        this.lastVerificationText = `Conectado - ${lastVerification}`;
                    } else if (status === 'connecting') {
                        this.lastVerificationText = 'Conectando...';
                    } else {
                        this.lastVerificationText = 'Desconectado';
                    }
                },

                async loadDeviceInfo() {
                    try {
                        if (this.hasLoadedOnce && this.lastKnownDevice) {
                            this.deviceName = this.lastKnownDevice.name;
                            this.deviceStatus = this.lastKnownDevice.status;
                            this.lastVerificationText = this.lastKnownDevice.lastVerification;
                        }

                        const userGoogleAccountId = await this.getUserGoogleAccountId();

                        if (!userGoogleAccountId) {
                            this.deviceName = 'Sin cuenta Google';
                            this.deviceStatus = 'inactive';
                            this.lastVerificationText = 'No asociada';
                            return;
                        }

                        const timestamp = new Date().getTime();
                        const randomId = Math.random().toString(36).substring(7);
                        const url = `/api/device-info?google_account_id=${userGoogleAccountId}&_t=${timestamp}&_r=${randomId}`;

                        const response = await fetch(url, {
                            method: 'GET',
                            headers: {
                                'Cache-Control': 'no-cache, no-store, must-revalidate',
                                'Pragma': 'no-cache',
                                'Expires': '0'
                            }
                        });

                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }

                        const data = await response.json();
                        if (data.success && data.device_info) {
                            const info = data.device_info;
                            this.deviceName = `${info.brand} ${info.model}`;

                            this.lastKnownDevice = {
                                name: this.deviceName,
                                status: info.status,
                                lastVerification: info.last_verification
                                
                            };

                            this.updateStatus(info.status, info.last_verification);
                            this.hasLoadedOnce = true;
                        } else {
                            if (this.hasLoadedOnce && this.lastKnownDevice) {
                                this.deviceName = this.lastKnownDevice.name;
                                this.deviceStatus = 'inactive';
                                this.lastVerificationText = 'Desconectado';
                            } else {
                                this.deviceName = 'Dispositivo no registrado';
                                this.deviceStatus = 'inactive';
                                this.lastVerificationText = 'Sin verificación';
                            }
                        }
                    } catch (error) {
                        if (this.hasLoadedOnce && this.lastKnownDevice) {
                            this.deviceName = this.lastKnownDevice.name;
                            this.deviceStatus = 'inactive';
                            this.lastVerificationText = 'Error de conexión';
                        } else {
                            this.deviceName = 'Error al cargar';
                            this.deviceStatus = 'inactive';
                            this.lastVerificationText = 'Sin conexión';
                        }
                    }
                },

                async getUserGoogleAccountId() {
                    try {
                        const response = await fetch('/api/user-google-account-id', {
                            method: 'GET',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
                                'Content-Type': 'application/json'
                            }
                        });

                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }

                        const data = await response.json();
                        if (data.success && data.google_account_id) {
                            return data.google_account_id;
                        } else {
                            return null;
                        }
                    } catch (error) {
                        return null;
                    }
                },

                startStatusCheck() {
                    this.checkTimer = setInterval(() => {
                        this.loadDeviceInfoInBackground();
                    }, 5000);
                },

                async loadDeviceInfoInBackground() {
                    try {
                        const userGoogleAccountId = await this.getUserGoogleAccountId();

                        if (!userGoogleAccountId) {
                            return;
                        }

                        const timestamp = new Date().getTime();
                        const randomId = Math.random().toString(36).substring(7);
                        const url = `/api/device-info?google_account_id=${userGoogleAccountId}&_t=${timestamp}&_r=${randomId}`;

                        const response = await fetch(url, {
                            method: 'GET',
                            headers: {
                                'Cache-Control': 'no-cache, no-store, must-revalidate',
                                'Pragma': 'no-cache',
                                'Expires': '0'
                            }
                        });

                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }

                        const data = await response.json();
                        if (data.success && data.device_info) {
                            const info = data.device_info;
                            this.deviceName = `${info.brand} ${info.model}`;
                            
                            // Guardar como último dispositivo conocido
                            this.lastKnownDevice = {
                                name: this.deviceName,
                                status: info.status,
                                lastVerification: info.last_verification
                            };
                            
                            this.updateStatus(info.status, info.last_verification);
                        }
                    } catch (error) {
                        // Silent error handling
                    }
                }
            }
        }
    </script>
@endsection
