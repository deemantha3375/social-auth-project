<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 relative min-h-[90vh] bg-gradient-to-br from-blue-50 via-pink-50 to-yellow-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 overflow-hidden">
        <!-- Animated background shape -->
        <div class="absolute -top-32 -left-32 w-[600px] h-[600px] bg-gradient-to-tr from-blue-200 via-pink-200 to-yellow-200 dark:from-blue-900 dark:via-pink-900 dark:to-yellow-900 opacity-30 rounded-full blur-3xl animate-pulse z-0"></div>
        <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-gradient-to-br from-yellow-200 via-pink-100 to-blue-200 dark:from-yellow-900 dark:via-pink-900 dark:to-blue-900 opacity-20 rounded-full blur-2xl animate-pulse z-0"></div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white/80 dark:bg-gray-800/80 overflow-hidden shadow-2xl sm:rounded-3xl border border-gray-100 dark:border-gray-700 backdrop-blur-xl">
                <div class="p-8 md:p-12 text-gray-900 dark:text-gray-100">
                    <div class="flex flex-col items-center justify-center mt-2 mb-10">
                        <span class="text-2xl md:text-4xl font-extrabold bg-gradient-to-r from-blue-500 via-pink-500 to-yellow-400 text-transparent bg-clip-text drop-shadow-xl animate-gradient-x text-center mb-2">Welcome</span>
                        <span class="text-4xl md:text-6xl font-extrabold bg-gradient-to-r from-pink-500 via-blue-500 to-yellow-400 text-transparent bg-clip-text drop-shadow-2xl animate-gradient-x text-center tracking-tight">{{ Auth::user()->name ?? __('User') }}</span>
                    </div>
                    <div class="mt-10">
                        <h3 class="font-extrabold text-4xl mb-12 text-transparent bg-clip-text bg-gradient-to-r from-blue-500 via-pink-500 to-yellow-400 drop-shadow-2xl tracking-tight animate-gradient-x text-center">Google Services</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                            <!-- Calendar Card -->
                            <a href="{{ route('calendar.index') }}" class="relative group rounded-3xl overflow-hidden shadow-2xl bg-gradient-to-br from-blue-100 via-blue-200 to-blue-400 dark:from-blue-900 dark:via-blue-800 dark:to-blue-700 border border-blue-200 dark:border-blue-800 hover:scale-105 hover:shadow-3xl transition-all duration-300">
                                <div class="absolute -top-10 -right-10 w-32 h-32 bg-gradient-to-br from-blue-400 via-blue-200 to-blue-700 opacity-30 rounded-full blur-2xl animate-pulse"></div>
                                <div class="flex flex-col items-center p-10 relative z-10">
                                    <div class="bg-gradient-to-tr from-blue-400 to-blue-600 rounded-full p-6 mb-6 shadow-xl group-hover:scale-110 transition-transform duration-300 border-4 border-white dark:border-blue-900">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white drop-shadow-lg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <rect x="3" y="4" width="18" height="18" rx="2" fill="#fff" stroke="#3b82f6" stroke-width="2"/>
                                            <rect x="7" y="10" width="10" height="7" rx="1" fill="#3b82f6"/>
                                        </svg>
                                    </div>
                                    <span class="font-extrabold text-3xl mb-2 tracking-wide bg-gradient-to-r from-blue-500 via-blue-400 to-blue-700 text-transparent bg-clip-text drop-shadow-lg animate-gradient-x">Google Calendar</span>
                                    <span class="text-base text-gray-600 dark:text-gray-300">View your events</span>
                                </div>
                                <div class="absolute bottom-0 left-0 w-full h-2 bg-gradient-to-r from-blue-400 via-blue-500 to-blue-700 opacity-70 group-hover:opacity-100 transition-all"></div>

                            </a>
                            <!-- Gmail Card -->
                            <a href="{{ route('email.index') }}" class="relative group rounded-3xl overflow-hidden shadow-2xl bg-gradient-to-br from-pink-100 via-red-200 to-red-400 dark:from-pink-900 dark:via-red-800 dark:to-red-700 border border-pink-200 dark:border-red-800 hover:scale-105 hover:shadow-3xl transition-all duration-300">
                                <div class="absolute -top-10 -right-10 w-32 h-32 bg-gradient-to-br from-red-400 via-pink-200 to-red-700 opacity-30 rounded-full blur-2xl animate-pulse"></div>
                                <div class="flex flex-col items-center p-10 relative z-10">
                                    <div class="bg-gradient-to-tr from-red-400 to-red-600 rounded-full p-6 mb-6 shadow-xl group-hover:scale-110 transition-transform duration-300 border-4 border-white dark:border-red-900">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white drop-shadow-lg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <rect x="3" y="5" width="18" height="14" rx="2" fill="#fff" stroke="#ef4444" stroke-width="2"/>
                                            <polyline points="3,7 12,13 21,7" fill="none" stroke="#ef4444" stroke-width="2"/>
                                        </svg>
                                    </div>
                                    <span class="font-extrabold text-3xl mb-2 tracking-wide bg-gradient-to-r from-pink-500 via-red-400 to-red-700 text-transparent bg-clip-text drop-shadow-lg animate-gradient-x">Gmail</span>
                                    <span class="text-base text-gray-600 dark:text-gray-300">Check your inbox</span>
                                </div>
                                <div class="absolute bottom-0 left-0 w-full h-2 bg-gradient-to-r from-red-400 via-pink-400 to-red-700 opacity-70 group-hover:opacity-100 transition-all"></div>

                            </a>
                            <!-- Tasks Card -->
                            <a href="{{ route('todos.index') }}" class="relative group rounded-3xl overflow-hidden shadow-2xl bg-gradient-to-br from-green-100 via-green-200 to-green-400 dark:from-green-900 dark:via-green-800 dark:to-green-700 border border-green-200 dark:border-green-800 hover:scale-105 hover:shadow-3xl transition-all duration-300">
                                <div class="absolute -top-10 -right-10 w-32 h-32 bg-gradient-to-br from-green-400 via-green-200 to-green-700 opacity-30 rounded-full blur-2xl animate-pulse"></div>
                                <div class="flex flex-col items-center p-10 relative z-10">
                                    <div class="bg-gradient-to-tr from-green-400 to-green-600 rounded-full p-6 mb-6 shadow-xl group-hover:scale-110 transition-transform duration-300 border-4 border-white dark:border-green-900">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white drop-shadow-lg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <rect x="4" y="4" width="16" height="16" rx="2" fill="#fff" stroke="#22c55e" stroke-width="2"/>
                                            <path d="M8 12l2 2l4-4" stroke="#22c55e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                                        </svg>
                                    </div>
                                    <span class="font-extrabold text-3xl mb-2 tracking-wide bg-gradient-to-r from-green-500 via-green-400 to-green-700 text-transparent bg-clip-text drop-shadow-lg animate-gradient-x">Google Tasks</span>
                                    <span class="text-base text-gray-600 dark:text-gray-300">Manage your tasks</span>
                                </div>
                                <div class="absolute bottom-0 left-0 w-full h-2 bg-gradient-to-r from-green-400 via-green-500 to-green-700 opacity-70 group-hover:opacity-100 transition-all"></div>

                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
