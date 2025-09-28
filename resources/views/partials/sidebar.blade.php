<aside :class="sidebarToggle ? 'translate-x-0 lg:w-[90px]' : '-translate-x-full'"
    class="sidebar fixed left-0 top-0 z-9999 flex h-screen w-[290px] flex-col overflow-y-hidden border-r border-gray-200 bg-white px-5 dark:border-gray-800 dark:bg-black lg:static lg:translate-x-0">
    <!-- SIDEBAR HEADER -->
    <div :class="sidebarToggle ? 'justify-center' : 'justify-between'"
        class="flex items-center gap-2 pt-8 sidebar-header pb-7">
        <a href="#" class="flex items-center gap-3">
            <span class="logo" :class="sidebarToggle ? 'hidden' : ''">
                <img class="dark:hidden" src="{{ asset('images/logo/sidebar-logo-dark.png') }}" width="25"
                    height="25" alt="Logo" />
                <img class="hidden dark:block" src="{{ asset('images/logo/sidebar-logo-white.png') }}" width="25"
                    height="25" alt="Logo" />
            </span>

            <img class="logo-icon" :class="sidebarToggle ? 'lg:block' : 'hidden'"
                src="{{ asset('images/logo/sidebar-logo-white.png') }}" width="25" height="25" alt="Logo" />

            <!-- Texto VERIFYPAY -->
            <span class="text-lg font-bold tracking-widest text-gray-900 dark:text-white drop-shadow-sm"
                :class="sidebarToggle ? 'lg:hidden' : ''">
                VERIFYPAY
            </span>
        </a>
    </div>
    <!-- SIDEBAR HEADER -->

    <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
        <!-- Sidebar Menu -->
        <nav x-data="{
            selected: $persist('{{ auth()->user()->isEmpleado() ? "Transactions" : "Dashboard" }}'),
            init() {
                // Detectar la página actual basada en la URL
                const currentPath = window.location.pathname;
        
                // Si estamos en home y no es empleado, asegurar que Dashboard esté seleccionado
                if ((currentPath === '/home' || currentPath === '/') && !{{ auth()->user()->isEmpleado() ? 'true' : 'false' }}) {
                    this.selected = 'Dashboard';
                }
                // Si estamos en transactions, seleccionar Transactions
                else if (currentPath === '/transactions') {
                    this.selected = 'Transactions';
                }
                // Si estamos en profile, seleccionar Profile
                else if (currentPath === '/profile') {
                    this.selected = 'Profile';
                }
            }
        }">
            <!-- Menu Group -->
            <div>
                <h3 class="mb-4 text-xs uppercase leading-[20px] text-gray-400">
                    <span class="menu-group-title" :class="sidebarToggle ? 'lg:hidden' : ''">
                        MENU
                    </span>

                    <svg :class="sidebarToggle ? 'lg:block hidden' : 'hidden'"
                        class="mx-auto fill-current menu-group-icon" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
                            fill="" />
                    </svg>
                </h3>

                <ul class="flex flex-col gap-4 mb-6">
                    <!-- Menu Item Dashboard (Solo para no empleados) -->
                    @if(!auth()->user()->isEmpleado())
                    <li>
                        <a href="{{ route('home') }}" @click="selected = 'Dashboard'" class="menu-item group"
                            :class="selected === 'Dashboard' ? 'menu-item-active' : 'menu-item-inactive'">
                            <svg :class="selected === 'Dashboard' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V8.99998C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 8.99998V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V8.99998C9.75 9.41419 9.41421 9.74998 9 9.74998H5.5C5.08579 9.74998 4.75 9.41419 4.75 8.99998V5.5ZM5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7427 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5ZM4.75 15C4.75 14.5858 5.08579 14.25 5.5 14.25H9C9.41421 14.25 9.75 14.5858 9.75 15V18.5C9.75 18.9142 9.41421 19.25 9 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V15ZM12.75 5.5C12.75 4.25736 13.7574 3.25 15 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V8.99998C20.75 10.2426 19.7426 11.25 18.5 11.25H15C13.7574 11.25 12.75 10.2426 12.75 8.99998V5.5ZM15 4.75C14.5858 4.75 14.25 5.08579 14.25 5.5V8.99998C14.25 9.41419 14.5858 9.74998 15 9.74998H18.5C18.9142 9.74998 19.25 9.41419 19.25 8.99998V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H15ZM15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7427 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15ZM14.25 15C14.25 14.5858 14.5858 14.25 15 14.25H18.5C18.9142 14.25 19.25 14.5858 19.25 15V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15C14.5858 19.25 14.25 18.9142 14.25 18.5V15Z"
                                    fill="" />
                            </svg>

                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                Panel
                            </span>
                        </a>
                    </li>
                    @endif
                    <!-- Menu Item Dashboard -->

                    <!-- Menu Item Transactions -->
                    <li>
                        <a href="{{ route('transactions') }}" @click="selected = 'Transactions'" class="menu-item group"
                            :class="selected === 'Transactions' ? 'menu-item-active' : 'menu-item-inactive'">
                            <svg :class="selected === 'Transactions' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M8 2C8.41421 2 8.75 2.33579 8.75 2.75V3.75H15.25V2.75C15.25 2.33579 15.5858 2 16 2C16.4142 2 16.75 2.33579 16.75 2.75V3.75H18.5C19.7426 3.75 20.75 4.75736 20.75 6V9V19C20.75 20.2426 19.7426 21.25 18.5 21.25H5.5C4.25736 21.25 3.25 20.2426 3.25 19V9V6C3.25 4.75736 4.25736 3.75 5.5 3.75H7.25V2.75C7.25 2.33579 7.58579 2 8 2ZM8 5.25H5.5C5.08579 5.25 4.75 5.58579 4.75 6V8.25H19.25V6C19.25 5.58579 18.9142 5.25 18.5 5.25H16H8ZM19.25 9.75H4.75V19C4.75 19.4142 5.08579 19.75 5.5 19.75H18.5C18.9142 19.75 19.25 19.4142 19.25 19V9.75Z"
                                    fill="" />
                            </svg>

                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                Transacciones
                            </span>
                        </a>
                    </li>
                    <!-- Menu Item Transactions -->

                    <!-- Menu Item Usuario (Solo Super Usuario) -->
                    @if(auth()->user()->isSuperUsuario())
                    <li>
                        <a href="{{ route('users') }}" @click="selected = 'Usuario'" class="menu-item group"
                            :class="selected === 'Usuario' ? 'menu-item-active' : 'menu-item-inactive'">
                            <img :class="selected === 'Usuario' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
                                src="{{ asset('images/icons/users.png') }}" 
                                width="24" height="24" 
                                alt="Users Icon" />

                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                Usuarios
                            </span>
                        </a>
                    </li>
                    @endif
                    <!-- Menu Item Usuario (Solo Super Usuario) -->

                    <!-- Menu Item Usuario Google (Solo Super Usuario) -->
                    @if(auth()->user()->isSuperUsuario())
                    <li>
                        <a href="{{ route('users-google') }}" @click="selected = 'UsuarioGoogle'" class="menu-item group"
                            :class="selected === 'UsuarioGoogle' ? 'menu-item-active' : 'menu-item-inactive'">
                            <img :class="selected === 'UsuarioGoogle' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
                                src="{{ asset('images/icons/google-icon.svg') }}" 
                                width="24" height="24" 
                                alt="Google Icon" />

                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                Usuarios de Google
                            </span>
                        </a>
                    </li>
                    @endif
                    <!-- Menu Item Usuario Google (Solo Super Usuario) -->

                    <!-- Menu Item Profile -->
                    <li>
                        <a href="{{ route('profile') }}" @click="selected = 'Profile'" class="menu-item group"
                            :class="selected === 'Profile' ? 'menu-item-active' : 'menu-item-inactive'">
                            <svg :class="selected === 'Profile' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 14.1526 4.3002 16.1184 5.61936 17.616C6.17279 15.3096 8.24852 13.5955 10.7246 13.5955H13.2746C15.7509 13.5955 17.8268 15.31 18.38 17.6167C19.6996 16.119 20.5 14.153 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5ZM17.0246 18.8566V18.8455C17.0246 16.7744 15.3457 15.0955 13.2746 15.0955H10.7246C8.65354 15.0955 6.97461 16.7744 6.97461 18.8455V18.856C8.38223 19.8895 10.1198 20.5 12 20.5C13.8798 20.5 15.6171 19.8898 17.0246 18.8566ZM2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM11.9991 7.25C10.8847 7.25 9.98126 8.15342 9.98126 9.26784C9.98126 10.3823 10.8847 11.2857 11.9991 11.2857C13.1135 11.2857 14.0169 10.3823 14.0169 9.26784C14.0169 8.15342 13.1135 7.25 11.9991 7.25ZM8.48126 9.26784C8.48126 7.32499 10.0563 5.75 11.9991 5.75C13.9419 5.75 15.5169 7.32499 15.5169 9.26784C15.5169 11.2107 13.9419 12.7857 11.9991 12.7857C10.0563 12.7857 8.48126 11.2107 8.48126 9.26784Z"
                                    fill="" />
                            </svg>

                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                Perfil
                            </span>
                        </a>
                    </li>
                    <!-- Menu Item Profile -->

                </ul>
            </div>

            <!-- Others Group -->
            <div>
                <h3 class="mb-4 text-xs uppercase leading-[20px] text-gray-400">
                    <span class="menu-group-title" :class="sidebarToggle ? 'lg:hidden' : ''">
                        Dispositivo
                    </span>

                    <svg :class="sidebarToggle ? 'lg:block hidden' : 'hidden'"
                        class="mx-auto fill-current menu-group-icon" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
                            fill="" />
                    </svg>
                </h3>

                <ul class="flex flex-col gap-3 mb-6">
                    <!-- Card de dispositivo -->
                    <li>
                        <div class="group relative overflow-hidden rounded-md border border-gray-200/60 bg-gradient-to-br from-white to-gray-50/50 px-3 py-3 shadow-sm transition-all duration-200 hover:shadow-sm hover:border-gray-300/60 dark:border-gray-700/60 dark:from-gray-800 dark:to-gray-900/50 dark:hover:border-gray-600/60"
                            x-data="deviceInfo()" x-init="loadDeviceInfo()">

                            <!-- Indicador de estado sutil -->
                            <div class="absolute left-0 top-0 h-full w-1 bg-gradient-to-b transition-colors duration-300"
                                :class="{
                                    'from-green-400 to-green-500': deviceStatus === 'active',
                                    'from-yellow-400 to-yellow-500': deviceStatus === 'connecting',
                                    'from-red-400 to-red-500': deviceStatus === 'inactive'
                                }">
                            </div>

                            <div class="flex items-center gap-3 pl-2">
                                <!-- Icono dispositivo con fondo sutil -->
                                <div
                                    class="relative flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100/80 dark:bg-gray-700/60">
                                    <svg class="h-5 w-5 text-gray-600 dark:text-gray-300"
                                        xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M7 2C5.89543 2 5 2.89543 5 4V20C5 21.1046 5.89543 22 7 22H17C18.1046 22 19 21.1046 19 20V4C19 2.89543 18.1046 2 17 2H7ZM7 4H17V18H7V4ZM7 20H17V20.01H7V20Z" />
                                    </svg>

                                    <!-- Estado con animación sutil -->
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

                                <!-- Info del dispositivo -->
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate"
                                        x-text="deviceName">
                                        Cargando...
                                    </h3>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 flex items-center gap-1">
                                        <span x-text="lastVerificationText">Verificando...</span>
                                        <!-- Icono de señal conectada -->
                                        <svg x-show="deviceStatus === 'active'" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" class="text-green-500">
                                            <path fill="currentColor" d="M5.1 20.25q-1.425-1.375-2.262-3.238T2 13q0-2.075.788-3.9t2.137-3.175T8.1 3.788T12 3t3.9.788t3.175 2.137T21.213 9.1T22 13q0 2.15-.837 4.025T18.9 20.25l-1.4-1.4q1.15-1.1 1.825-2.613T20 13q0-3.35-2.325-5.675T12 5T6.325 7.325T4 13q0 1.725.675 3.225t1.85 2.6zm2.825-2.825q-.875-.825-1.4-1.963T6 13q0-2.5 1.75-4.25T12 7t4.25 1.75T18 13q0 1.325-.525 2.475t-1.4 1.95L14.65 16q.625-.575.988-1.35T16 13q0-1.65-1.175-2.825T12 9t-2.825 1.175T8 13q0 .9.363 1.663T9.35 16zM12 15q-.825 0-1.412-.587T10 13t.588-1.412T12 11t1.413.588T14 13t-.587 1.413T12 15"/>
                                        </svg>
                                        
                                        <!-- Icono de señal conectando -->
                                        <svg x-show="deviceStatus === 'connecting'" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" class="text-yellow-500">
                                            <path fill="currentColor" d="M5.1 20.25q-1.425-1.375-2.262-3.238T2 13q0-2.075.788-3.9t2.137-3.175T8.1 3.788T12 3q2.8 0 5.075 1.363T20.675 8H18.25q-1.125-1.375-2.738-2.187T12 5Q8.65 5 6.325 7.325T4 13q0 1.725.675 3.225t1.85 2.6zm2.825-2.825q-.875-.825-1.4-1.963T6 13q0-2.5 1.75-4.25T12 7t4.25 1.75T18 13q0 1.325-.525 2.475t-1.4 1.95L14.65 16q.625-.575.988-1.35T16 13q0-1.65-1.175-2.825T12 9t-2.825 1.175T8 13q0 .9.363 1.663T9.35 16zM12 15q-.825 0-1.412-.587T10 13t.588-1.412T12 11t1.413.588T14 13t-.587 1.413T12 15m9 5q-.425 0-.712-.288T20 19t.288-.712T21 18t.713.288T22 19t-.288.713T21 20m-1-4v-6h2v6z"/>
                                        </svg>
                                        
                                        <!-- Icono de señal desconectada -->
                                        <svg x-show="deviceStatus === 'inactive'" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" class="text-red-500">
                                            <path fill="currentColor" d="m19.775 22.625l-11.65-11.65q-.05.25-.088.5T8 12q0 .9.363 1.663T9.35 15l-1.425 1.425q-.875-.825-1.4-1.963T6 12q0-.7.15-1.35t.425-1.225L5.1 7.95q-.525.9-.812 1.913T4 12q0 1.725.675 3.225t1.85 2.6L5.1 19.25q-1.425-1.375-2.262-3.238T2 12q0-1.55.425-2.925T3.65 6.5L1.375 4.225L2.8 2.8l18.4 18.4zm.575-5.125l-1.45-1.45q.525-.875.813-1.9T20 12q0-3.35-2.325-5.675T12 4q-1.125 0-2.137.287T7.95 5.1L6.5 3.65q1.2-.8 2.588-1.225T12 2q2.075 0 3.9.788t3.175 2.137T21.213 8.1T22 12q0 1.525-.425 2.913T20.35 17.5m-2.925-2.925l-1.55-1.55q.05-.25.088-.5T16 12q0-1.65-1.175-2.825T12 8q-.275 0-.525.038t-.5.087l-1.55-1.55Q10 6.3 10.65 6.15T12 6q2.5 0 4.25 1.75T18 12q0 .7-.15 1.35t-.425 1.225"/>
                                        </svg>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>

                <script>
        function deviceInfo() {
            return {
                deviceName: 'Cargando dispositivo...',
                deviceStatus: 'inactive',
                lastVerificationText: 'Verificando...',
                checkTimer: null,
                hasLoadedOnce: false,
                loadingTimeout: null,
                lastKnownDevice: null,

                init() {
                    this.loadDeviceInfo();
                    this.startStatusCheck();
                },

                // Función simple para actualizar estado
                updateStatus(newStatus, lastVerification) {
                    this.deviceStatus = newStatus;
                    
                    // Actualizar texto de verificación
                    if (newStatus === 'active') {
                        this.lastVerificationText = `Conectado - ${lastVerification}`;
                    } else if (newStatus === 'connecting') {
                        this.lastVerificationText = 'Conectando...';
                    } else {
                        this.lastVerificationText = 'Desconectado';
                    }
                },

                async loadDeviceInfo() {
                    try {
                        // Si ya se cargó una vez, mostrar el último dispositivo conocido
                        if (this.hasLoadedOnce && this.lastKnownDevice) {
                            // Mostrando último dispositivo conocido
                            this.deviceName = this.lastKnownDevice.name;
                            this.deviceStatus = this.lastKnownDevice.status;
                            this.lastVerificationText = this.lastKnownDevice.lastVerification;
                        }

                        // Primero obtener el ID de la cuenta de Google del usuario logueado
                        const userGoogleAccountId = await this.getUserGoogleAccountId();
                        
                        if (!userGoogleAccountId) {
                            // Usuario no tiene cuenta de Google asociada
                            this.deviceName = 'Sin cuenta Google';
                            this.deviceStatus = 'inactive';
                            this.lastVerificationText = 'No asociada';
                            return;
                        }

                        const timestamp = new Date().getTime();
                        const randomId = Math.random().toString(36).substring(7);
                        const url = `/api/device-info?google_account_id=${userGoogleAccountId}&_t=${timestamp}&_r=${randomId}`;

                        // Cargando info del dispositivo

                        // Configurar timeout de 5 segundos para la primera carga
                        if (!this.hasLoadedOnce) {
                            this.loadingTimeout = setTimeout(() => {
                                if (!this.hasLoadedOnce) {
                                    // Timeout de 5 segundos alcanzado
                                    this.deviceName = 'Dispositivo no encontrado';
                                    this.deviceStatus = 'inactive';
                                    this.lastVerificationText = 'Sin respuesta';
                                }
                            }, 5000);
                        }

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
                            // Datos del dispositivo recibidos
                        }

                        // Limpiar timeout si se recibió respuesta
                        if (this.loadingTimeout) {
                            clearTimeout(this.loadingTimeout);
                            this.loadingTimeout = null;
                        }

                        if (data.success && data.device_info) {
                            const info = data.device_info;
                            // Info del dispositivo procesada

                            this.deviceName = `${info.brand} ${info.model}`;

                            // Guardar como último dispositivo conocido
                            this.lastKnownDevice = {
                                name: this.deviceName,
                                status: info.status,
                                lastVerification: info.last_verification
                            };

                            // Usar directamente el estado que viene de la API
                            
                            // Actualizar estado directamente
                            this.updateStatus(info.status, info.last_verification);

                            // Marcar como cargado al menos una vez
                            this.hasLoadedOnce = true;

                        } else {
                            // No se encontró info del dispositivo
                            
                            // Si ya se cargó antes, mantener el último dispositivo
                            if (this.hasLoadedOnce && this.lastKnownDevice) {
                                // Manteniendo último dispositivo conocido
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
                        console.error('❌ [SIDEBAR] Error:', error);
                        
                        // Limpiar timeout si hubo error
                        if (this.loadingTimeout) {
                            clearTimeout(this.loadingTimeout);
                            this.loadingTimeout = null;
                        }
                        
                        // Si ya se cargó antes, mantener el último dispositivo
                        if (this.hasLoadedOnce && this.lastKnownDevice) {
                            this.deviceName = this.lastKnownDevice.name;
                            this.deviceStatus = 'inactive';
                            this.lastVerificationText = 'Error de conexión';
                        } else {
                            this.deviceName = 'Error de conexión';
                            this.deviceStatus = 'inactive';
                            this.lastVerificationText = 'Error al cargar';
                        }
                    }
                },

                            async getUserGoogleAccountId() {
                                try {
                                    // Obteniendo ID de cuenta Google del usuario
                                    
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
                                    console.error('❌ [SIDEBAR] Error al obtener cuenta Google:', error);
                                    return null;
                                }
                            },

                startStatusCheck() {
                    // Obtener datos del servidor cada 5 segundos
                    this.checkTimer = setInterval(() => {
                        // Solo hacer la búsqueda en segundo plano, no mostrar "Cargando..."
                        this.loadDeviceInfoInBackground();
                    }, 5000);
                },

                async loadDeviceInfoInBackground() {
                    try {
                        // Primero obtener el ID de la cuenta de Google del usuario logueado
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
                            
                            // Actualizar nombre del dispositivo
                            this.deviceName = `${info.brand} ${info.model}`;
                            
                            // Guardar como último dispositivo conocido
                            this.lastKnownDevice = {
                                name: this.deviceName,
                                status: info.status,
                                lastVerification: info.last_verification
                            };

                            // Actualizar estado directamente (el API ya maneja la lógica de desconexión)
                            this.updateStatus(info.status, info.last_verification);
                        }
                    } catch (error) {
                        console.error('❌ [SIDEBAR] Error en búsqueda en segundo plano:', error);
                    }
                }
                        }
                    }
                </script>

            </div>
        </nav>
        <!-- Sidebar Menu -->

    </div>
</aside>
