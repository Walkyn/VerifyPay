<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="color-scheme" content="light only">
    <meta name="supported-color-schemes" content="light only">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/logo/sidebar-logo-dark.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/logo/sidebar-logo-dark.png">
    <link rel="apple-touch-icon" href="/images/logo/sidebar-logo-dark.png">
    <link rel="mask-icon" href="/images/logo/sidebar-logo-dark.png" color="#1f2937">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'VerifyPay - Sistema de Verificación de Pagos')">
    <meta property="og:description" content="Sistema profesional de verificación y gestión de pagos. Accede a tu cuenta para gestionar transacciones de forma segura.">
    <meta property="og:image" content="{{ asset('images/logo/sidebar-logo-dark.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="VerifyPay">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'VerifyPay - Sistema de Verificación de Pagos')">
    <meta property="twitter:description" content="Sistema profesional de verificación y gestión de pagos. Accede a tu cuenta para gestionar transacciones de forma segura.">
    <meta property="twitter:image" content="{{ asset('images/logo/sidebar-logo-dark.png') }}">

    <!-- Additional Meta Tags -->
    <meta name="description" content="Sistema profesional de verificación y gestión de pagos. Accede a tu cuenta para gestionar transacciones de forma segura.">
    <meta name="keywords" content="verifypay, pagos, verificación, transacciones, sistema de pagos">
    <meta name="author" content="VerifyPay">

    <!-- Google Fonts - Proxima Nova -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
</head>

<body x-data="{ 
    page: 'ecommerce', 
    'loaded': true, 
    'darkMode': false, 
    'stickyMenu': false, 
    'sidebarToggle': false, 
    'scrollTop': false,
    'audioEnabled': false,
    'audioActivated': false
}" x-init="
    darkMode = JSON.parse(localStorage.getItem('darkMode'));
    $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)));
    
    initAudioSystem();
    
    function initAudioSystem() {
        audioActivated = localStorage.getItem('verifypay_audio_activated') === 'true';
        audioEnabled = localStorage.getItem('verifypay_audio_enabled') === 'true';
    }
    
    function toggleAudioActivation() {
        if (!audioActivated) {
            activateAudio();
        } else {
            audioEnabled = !audioEnabled;
            localStorage.setItem('verifypay_audio_enabled', audioEnabled.toString());
            
            if (audioEnabled) {
                playNotificationSound();
            }
        }
    }
    
    function activateAudio() {
        const audioUrl = '{{ asset("sound/noti_verifipay.mp3") }}';
        const testAudio = new Audio(audioUrl);
        testAudio.volume = 0.3;
        
        testAudio.addEventListener('error', (e) => {
            const fallbackAudio = new Audio('/sound/noti_verifipay.mp3');
            fallbackAudio.volume = 0.3;
            fallbackAudio.play().then(() => {
                audioActivated = true;
                audioEnabled = true;
                localStorage.setItem('verifypay_audio_activated', 'true');
                localStorage.setItem('verifypay_audio_enabled', 'true');
            }).catch(e2 => {});
        });
        
        testAudio.play().then(() => {
            audioActivated = true;
            audioEnabled = true;
            localStorage.setItem('verifypay_audio_activated', 'true');
            localStorage.setItem('verifypay_audio_enabled', 'true');
        }).catch(e => {});
    }
    
    function playNotificationSound() {
        if (audioEnabled && audioActivated) {
            try {
                const audioUrl = '{{ asset("sound/noti_verifipay.mp3") }}';
                const audio = new Audio(audioUrl);
                audio.volume = 1.0;
                
                audio.addEventListener('error', (e) => {
                    const fallbackAudio = new Audio('/sound/noti_verifipay.mp3');
                    fallbackAudio.volume = 1.0;
                    fallbackAudio.play().catch(e2 => {});
                });
                
                audio.play().catch(e => {
                    if (e.name === 'NotAllowedError') {
                        audioActivated = false;
                        audioEnabled = false;
                        localStorage.removeItem('verifypay_audio_activated');
                        localStorage.removeItem('verifypay_audio_enabled');
                    }
                });
            } catch (error) {}
        }
    }
    
    // Exponer funciones globalmente
    window.toggleAudioActivation = toggleAudioActivation;
    window.playNotificationSound = playNotificationSound;
" :class="{ 'dark bg-gray-900': darkMode === true }">
    <!-- ===== Preloader Start ===== -->
    @include('partials.preloader')
    <!-- ===== Preloader End ===== -->

    <!-- ===== Page Wrapper Start ===== -->
    <div class="flex h-screen overflow-hidden">
        <!-- ===== Sidebar Start ===== -->
        @include('partials.sidebar')
        <!-- ===== Sidebar End ===== -->

        <!-- ===== Content Area Start ===== -->
        <div class="relative flex flex-col flex-1 overflow-x-hidden overflow-y-auto scrollbar-hide">
            <!-- Small Device Overlay Start -->
            @include('partials.overlay')
            <!-- Small Device Overlay End -->

            <!-- ===== Header Start ===== -->
            @include('partials.header')
            <!-- ===== Header End ===== -->
            <!-- ===== Main Content Start ===== -->
            <main>

                @yield('content')

            </main>
            <!-- ===== Main Content End ===== -->

            <!-- ===== Global Notification Banner ===== -->
            <div id="global-notification" class="fixed top-28 left-1/2 transform -translate-x-1/2 z-40 hidden">
                <!-- El contenido se llenará dinámicamente con JavaScript -->
            </div>

        </div>
        <!-- ===== Content Area End ===== -->
    </div>
    <!-- ===== Page Wrapper End ===== -->

    <script>
        window.showGlobalNotification = function(message, type = 'success', duration = 8000) {
            let notificationContainer = document.getElementById('notification-container');
            if (!notificationContainer) {
                notificationContainer = document.createElement('div');
                notificationContainer.id = 'notification-container';
                notificationContainer.className = 'fixed top-28 left-1/2 transform -translate-x-1/2 z-40 space-y-3';
                document.body.appendChild(notificationContainer);
            }
            
            const existingAudios = document.querySelectorAll('audio[data-notification-audio]');
            existingAudios.forEach(audio => {
                if (audio.volume > 0) {
                    const fadeOut = setInterval(() => {
                        audio.volume = Math.max(0, audio.volume - 0.1);
                        if (audio.volume <= 0) {
                            clearInterval(fadeOut);
                            audio.pause();
                        }
                    }, 50);
                }
            });
            
            const notificationId = 'notification-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9);
            
            const notificationElement = document.createElement('div');
            notificationElement.id = notificationId;
            notificationElement.className = 'bg-gray-100 dark:bg-gray-200 rounded-2xl shadow-xl transform transition-all duration-500 ease-out w-90 sm:w-120 opacity-0 translate-y-[-30px] scale-95';
            
            notificationElement.innerHTML = `
                <div class="p-4">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white dark:bg-gray-50 rounded-lg flex items-center justify-center shadow-sm">
                                <img class="w-5 h-5" src="{{ asset('images/logo/sidebar-logo-dark.png') }}" alt="VerifyPay Logo" />
                            </div>
                            <span class="font-semibold text-purple-600 dark:text-purple-700 text-sm">VerifyPay</span>
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-600">Ahora</span>
                    </div>
                    
                    <div class="space-y-1">
                        <h3 class="font-bold text-gray-900 dark:text-gray-800 text-base">Confirmación de pago</h3>
                        <p class="text-sm text-gray-700 dark:text-gray-700 leading-relaxed">${message}</p>
                    </div>
                </div>
            `;
            
            notificationContainer.appendChild(notificationElement);
            
            if (window.playNotificationSound) {
                window.playNotificationSound();
            } else {
                try {
                    const audioUrl = '{{ asset("sound/noti_verifipay.mp3") }}';
                    const audio = new Audio(audioUrl);
                    audio.setAttribute('data-notification-audio', 'true');
                    audio.volume = 1.0;
                    audio.play().catch(e => {});
                } catch (error) {}
            }
            
            requestAnimationFrame(() => {
                notificationElement.style.transition = 'all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
                notificationElement.style.opacity = '1';
                notificationElement.style.transform = 'translateY(0) scale(1)';
            });
            
            setTimeout(() => {
                notificationElement.style.transition = 'all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                notificationElement.style.opacity = '0';
                notificationElement.style.transform = 'translateY(-20px) scale(0.95)';
                
                setTimeout(() => {
                    if (notificationElement.parentNode) {
                        notificationElement.parentNode.removeChild(notificationElement);
                    }
                }, 800);
            }, duration);
        };
        
        window.showTransactionNotification = function(transaction) {
            const message = transaction.descripcion;
            window.showGlobalNotification(message, 'success', 8000);
        };
        
        window.showGroupedTransactionNotification = function(message, totalTransactions, totalAmount, transactionIds = []) {
            let notificationContainer = document.getElementById('notification-container');
            if (!notificationContainer) {
                notificationContainer = document.createElement('div');
                notificationContainer.id = 'notification-container';
                notificationContainer.className = 'fixed top-28 left-1/2 transform -translate-x-1/2 z-40 space-y-3';
                document.body.appendChild(notificationContainer);
            }
            
            const existingAudios = document.querySelectorAll('audio[data-notification-audio]');
            existingAudios.forEach(audio => {
                if (audio.volume > 0) {
                    const fadeOut = setInterval(() => {
                        audio.volume = Math.max(0, audio.volume - 0.1);
                        if (audio.volume <= 0) {
                            clearInterval(fadeOut);
                            audio.pause();
                        }
                    }, 50);
                }
            });
            
            const notificationId = 'notification-grouped-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9);
            
            const notificationElement = document.createElement('div');
            notificationElement.id = notificationId;
            notificationElement.className = 'bg-gray-100 dark:bg-gray-200 rounded-2xl shadow-xl transform transition-all duration-500 ease-out w-90 sm:w-120 opacity-0 translate-y-[-30px] scale-95';
            
            notificationElement.innerHTML = `
                <div class="p-4">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white dark:bg-gray-50 rounded-lg flex items-center justify-center shadow-sm">
                                <img class="w-5 h-5" src="{{ asset('images/logo/sidebar-logo-dark.png') }}" alt="VerifyPay Logo" />
                            </div>
                            <span class="font-semibold text-purple-600 dark:text-purple-700 text-sm">VerifyPay</span>
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-600">Ahora</span>
                    </div>
                    
                    <div class="space-y-1">
                        <h3 class="font-bold text-gray-900 dark:text-gray-800 text-base">¡Múltiples Pagos Recibidos!</h3>
                        <p class="text-sm text-gray-700 dark:text-gray-700 leading-relaxed">${message}</p>
                        
                        <div class="flex items-center justify-between mt-3 pt-2 border-t border-gray-200 dark:border-gray-300">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-xs font-medium text-gray-600 dark:text-gray-600">${totalTransactions} transacciones</span>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-bold text-green-600 dark:text-green-600">S/ ${totalAmount.toFixed(2)}</div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            notificationContainer.appendChild(notificationElement);
            
            if (window.playNotificationSound) {
                window.playNotificationSound();
            } else {
                try {
                    const audioUrl = '{{ asset("sound/noti_verifipay.mp3") }}';
                    const audio = new Audio(audioUrl);
                    audio.setAttribute('data-notification-audio', 'true');
                    audio.volume = 0.6;
                    audio.play().catch(e => {});
                } catch (error) {}
            }
            
            requestAnimationFrame(() => {
                notificationElement.style.transition = 'all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
                notificationElement.style.opacity = '1';
                notificationElement.style.transform = 'translateY(0) scale(1)';
            });
            
            setTimeout(() => {
                notificationElement.style.transition = 'all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                notificationElement.style.opacity = '0';
                notificationElement.style.transform = 'translateY(-20px) scale(0.95)';
                
                setTimeout(() => {
                    if (notificationElement.parentNode) {
                        notificationElement.parentNode.removeChild(notificationElement);
                    }
                }, 800);
            }, 10000);
        };

        class GlobalTransaccionesLiveUpdater {
            constructor() {
                this.updateInterval = 2000;
                this.apiUrl = '/api/transacciones-recientes';
                this.overlayViewedApiUrl = '/api/overlay/vistas';
                this.markOverlayViewedApiUrl = '/api/overlay/marcar-vistas';
                this.overlayViewedTransactionIds = new Set();
                this.isRunning = false;
                this.userGoogleAccountId = null;
                
                this.notificationBuffer = [];
                this.bufferTimeout = null;
                this.bufferDelay = 1000;
                this.groupThreshold = 3;

                this.init();
            }

            async init() {
                await this.getUserGoogleAccountId();
                await this.loadOverlayViewedTransactions();
                
                if (this.userGoogleAccountId) {
                    await this.performInitialLoad();
                    this.startLiveUpdates();
                }
            }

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
                        this.userGoogleAccountId = data.google_account_id;
                        return true;
                    } else {
                        return false;
                    }
                } catch (error) {
                    return false;
                }
            }

            async loadOverlayViewedTransactions() {
                try {
                    const response = await fetch(this.overlayViewedApiUrl, {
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

                    if (data.success && data.data) {
                        this.overlayViewedTransactionIds = new Set(data.data);
                    }
                } catch (error) {}
            }

            async performInitialLoad() {
                try {
                    const response = await fetch(this.apiUrl);
                    const data = await response.json();

                    if (data.success && data.data) {
                        const userTransactions = data.data.filter(transaction => 
                            transaction.google_account_id == this.userGoogleAccountId
                        );
                        
                        if (userTransactions.length > 0) {
                            userTransactions.forEach(transaction => {
                                this.currentTransactionIds.add(transaction.id);
                            });
                        }
                    }
                } catch (error) {}
            }

            startLiveUpdates() {
                if (this.isRunning) return;
                
                this.isRunning = true;
                
                setInterval(() => {
                    this.checkForUpdates();
                }, this.updateInterval);
            }

            stopLiveUpdates() {
                this.isRunning = false;
            }

            async checkForUpdates() {
                if (!this.isRunning || !this.userGoogleAccountId) return;

                try {
                    const response = await fetch(this.apiUrl);
                    const data = await response.json();

                    if (data.success && data.data) {
                        const userTransactions = data.data.filter(transaction => 
                            transaction.google_account_id == this.userGoogleAccountId
                        );
                        
                        if (userTransactions.length > 0) {
                            this.processNewTransactions(userTransactions);
                        }
                    }
                } catch (error) {}
            }

            processNewTransactions(transactions) {
                let newTransactionsFound = [];
                let isFirstLoad = this.overlayViewedTransactionIds.size === 0;

                transactions.forEach(transaction => {
                    if (transaction.google_account_id != this.userGoogleAccountId) {
                        return;
                    }

                    if (!this.overlayViewedTransactionIds.has(transaction.id)) {
                        this.overlayViewedTransactionIds.add(transaction.id);
                        
                        if (!isFirstLoad) {
                            newTransactionsFound.push(transaction);
                        }
                    }
                });

                if (!isFirstLoad && newTransactionsFound.length > 0) {
                    this.processNotificationsWithGrouping(newTransactionsFound);
                    this.markOverlayTransactionsAsViewed(newTransactionsFound.map(t => t.id));
                    window.notifyNewTransactions(newTransactionsFound);
                }

                this.updateTableIfVisible(transactions);
            }

            updateTableIfVisible(newTransactions) {
                const tableElement = document.querySelector('[x-data*="transaccionesTable"]');
                if (tableElement && newTransactions.length > 0) {
                    if (typeof Alpine !== 'undefined' && Alpine.$data) {
                        try {
                            const tableInstance = Alpine.$data(tableElement);
                            if (tableInstance && typeof tableInstance.addNewTransactionWithEffects === 'function') {
                                newTransactions.forEach(transaction => {
                                    tableInstance.addNewTransactionWithEffects(transaction);
                                });
                            }
                        } catch (error) {}
                    } else {
                        if (window.syncTransaccionesTable) {
                            const tableComponent = this.findTableComponent();
                            if (tableComponent) {
                                window.syncTransaccionesTable(tableComponent);
                            }
                        }
                    }
                }
            }

            findTableComponent() {
                const tableElement = document.querySelector('[x-data*="transaccionesTable"]');
                if (tableElement) {
                    return {
                        allTransactions: this.currentTransactionIds ? Array.from(this.currentTransactionIds) : []
                    };
                }
                return null;
            }

            processNotificationsWithGrouping(newTransactions) {
                if (newTransactions.length === 0) return;

                this.notificationBuffer.push(...newTransactions);

                if (this.bufferTimeout) {
                    clearTimeout(this.bufferTimeout);
                }

                if (this.notificationBuffer.length >= this.groupThreshold) {
                    this.processNotificationBuffer();
                } else {
                    this.bufferTimeout = setTimeout(() => {
                        this.processNotificationBuffer();
                    }, this.bufferDelay);
                }
            }

            processNotificationBuffer() {
                if (this.notificationBuffer.length === 0) return;

                const transactions = [...this.notificationBuffer];
                this.notificationBuffer = [];

                if (transactions.length >= this.groupThreshold) {
                    this.showGroupedNotification(transactions);
                } else {
                    transactions.forEach(transaction => {
                        this.showNewTransactionNotification(transaction);
                    });
                }
            }

            showGroupedNotification(transactions) {
                const totalTransactions = transactions.length;
                const totalAmount = transactions.reduce((sum, transaction) => {
                    return sum + parseFloat(transaction.monto || 0);
                }, 0);
                const transactionIds = transactions.map(transaction => transaction.id);

                const message = `${totalTransactions} transacciones recibidas por un total de S/ ${totalAmount.toFixed(2)}`;
                
                if (window.showGlobalNotification) {
                    window.showGroupedTransactionNotification(message, totalTransactions, totalAmount, transactionIds);
                }
            }

            showNewTransactionNotification(transaction) {
                if (window.showTransactionNotification) {
                    window.showTransactionNotification(transaction);
                }
            }

            syncWithTable(tableComponent) {
                if (tableComponent && tableComponent.allTransactions) {
                    this.currentTransactionIds = new Set(
                        tableComponent.allTransactions.map(t => t.id)
                    );
                }
            }

            clearNotificationBuffer() {
                this.notificationBuffer = [];
                if (this.bufferTimeout) {
                    clearTimeout(this.bufferTimeout);
                    this.bufferTimeout = null;
                }
            }

            async markOverlayTransactionsAsViewed(transactionIds) {
                if (!transactionIds || transactionIds.length === 0) return;
                
                try {
                    const response = await fetch(this.markOverlayViewedApiUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            transaction_ids: transactionIds
                        })
                    });
                    
                    const data = await response.json();
                } catch (error) {}
            }

            markTransactionsAsViewed(transactionIds) {
                transactionIds.forEach(id => {
                    this.viewedTransactionIds.add(id);
                });
            }

        }

        window.globalTransaccionesUpdater = new GlobalTransaccionesLiveUpdater();

        window.syncTransaccionesTable = function(tableComponent) {
            if (window.globalTransaccionesUpdater) {
                window.globalTransaccionesUpdater.syncWithTable(tableComponent);
            }
        };

        window.notifyNewTransactions = function(transactions) {
            const event = new CustomEvent('newTransactions', {
                detail: { transactions: transactions }
            });
            document.dispatchEvent(event);
        };

        window.clearSeenNotifications = function() {
            if (window.globalTransaccionesUpdater) {
                window.globalTransaccionesUpdater.currentTransactionIds.clear();
            }
        };




        (function() {
            let lastCheck = 0;
            const CHECK_INTERVAL = 5 * 60 * 1000;
            
            async function checkExpiredLicenses() {
                try {
                    const now = Date.now();
                    if (now - lastCheck < CHECK_INTERVAL) return;
                    
                    lastCheck = now;
                    
                    const response = await fetch('/api/check-expired-licenses');
                    const result = await response.json();
                } catch (error) {}
            }
            
            checkExpiredLicenses();
            setInterval(checkExpiredLicenses, CHECK_INTERVAL);
        })();
    </script>
</body>

</html>

