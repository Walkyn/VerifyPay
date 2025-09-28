<!-- Alerts Item Success -->
<div x-data="{ showAlert: false }" x-init="if ({{ session('successMessage') ? 'true' : 'false' }}) {
    setTimeout(() => showAlert = true, 450);
    setTimeout(() => showAlert = false, 5500);
}" x-show="showAlert"
    x-transition:enter="transition transform ease-out duration-500" x-transition:enter-start="translate-x-full opacity-0"
    x-transition:enter-end="translate-x-0 opacity-100" x-transition:leave="transition transform ease-in duration-500"
    x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="translate-x-full opacity-0"
    class="flex w-full mb-6 border-l-6 border-green-400 bg-green-400/15 px-7 py-4 shadow-md dark:bg-gray-800/30 md:p-4">
    <div class="mr-5 flex h-9 w-9 items-center justify-center rounded-lg bg-green-400/30">
        <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
        </svg>
    </div>
    <div class="w-full">
        <!-- Descripción -->
        <p class="text-base dark:text-green-400 pt-1 leading-relaxed text-gray-900 dark:text-white">
            {{ session('successDetails') }}
        </p>
    </div>
</div>

<!-- Alerts Item Warning -->
<div x-data="{ showAlert: false }" x-init="if ({{ session('warningMessage') ? 'true' : 'false' }}) {
    setTimeout(() => showAlert = true, 450);
    setTimeout(() => showAlert = false, 5500);
}" x-show="showAlert"
    x-transition:enter="transition transform ease-out duration-500"
    x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
    x-transition:leave="transition transform ease-in duration-500" x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="translate-x-full opacity-0"
    class="flex w-full mb-6 border-l-6 border-amber-500 bg-amber-500/15 px-7 py-4 shadow-md dark:bg-gray-800/30 md:p-4">
    <div class="mr-5 flex h-9 w-9 items-center justify-center rounded-lg bg-amber-500/30">
        <svg class="h-5 w-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
        </svg>
    </div>
    <div class="w-full">
        <!-- Descripción -->
        <p class="text-base dark:text-amber-500 pt-1 leading-relaxed text-gray-900 dark:text-white">
            {{ session('warningDetails') }}
        </p>
    </div>
</div>

<!-- Alerts Item Error -->
@if (session('errorDetails'))
    <div x-data="{ showAlert: false }" x-init="setTimeout(() => showAlert = true, 450);
    setTimeout(() => showAlert = false, 5500);" x-show="showAlert"
        x-transition:enter="transition transform ease-out duration-500"
        x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
        x-transition:leave="transition transform ease-in duration-500"
        x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="translate-x-full opacity-0"
        class="flex w-full mb-6 border-l-6 border-red-400 bg-red-400/15 px-7 py-4 shadow-md dark:bg-gray-800/30 md:p-4">

        <div class="mr-5 flex h-9 w-9 items-center justify-center rounded-lg bg-red-400/30">
            <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <div class="w-full">
            <!-- Descripción -->
            <p class="text-base dark:text-red-400 pt-1 leading-relaxed text-gray-900 dark:text-white">
                {{ session('errorDetails') }}
            </p>
        </div>
    </div>
@endif

<!-- Alerts Item Info -->
@if (session('infoDetails'))
    <div x-data="{ showAlert: false }" x-init="setTimeout(() => showAlert = true, 450);
    setTimeout(() => showAlert = false, 5500);" x-show="showAlert"
        x-transition:enter="transition transform ease-out duration-500"
        x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
        x-transition:leave="transition transform ease-in duration-500"
        x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="translate-x-full opacity-0"
        class="flex w-full mb-6 border-l-6 border-blue-500 bg-blue-500/15 px-7 py-4 shadow-md dark:bg-gray-800/30 md:p-4">

        <div class="mr-5 flex h-9 w-9 items-center justify-center rounded-lg bg-blue-500/30">
            <svg class="h-5 w-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <div class="w-full">
            <!-- Descripción -->
            <p class="text-base dark:text-blue-500 pt-1 leading-relaxed text-gray-900 dark:text-white">
                {{ session('infoDetails') }}
            </p>
        </div>
    </div>
@endif
