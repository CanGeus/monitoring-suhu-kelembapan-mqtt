<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <!-- Welcome Message -->
    <div class="mb-6">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Welcome back, {{ Auth::user()->name }}!</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Here's the latest overview of your monitoring system.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Stats Grid (Multi-Device) -->
    @if($activeMqtt)
    <div x-data="dashboardInit(@js($devices))" class="space-y-6 mb-6">
        
        <!-- Global Connection Status -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700 transition-all duration-300">
            <div class="p-4 sm:p-6 flex items-center justify-between">
                <div class="flex items-center">
                    <div :class="$store.mqtt.statusBg + ' ' + $store.mqtt.statusColor" class="p-3 rounded-full mr-4 transition-colors duration-300">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400">MQTT Server Connection</p>
                        <p class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white" x-text="$store.mqtt.status">Connecting...</p>
                    </div>
                </div>
                <div class="hidden sm:block text-right">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Broker: <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $activeMqtt->host }}</span></p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Base Topic: <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $activeMqtt->topic }}</span></p>
                </div>
            </div>
        </div>

        @if($devices->isEmpty())
            <div class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-800 rounded-xl p-6 text-center">
                <p class="text-yellow-800 dark:text-yellow-400">You haven't added any devices yet.</p>
                <a href="{{ route('devices.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700">Add Device</a>
            </div>
        @else
            <!-- Device Cards Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                <template x-for="(device, index) in $store.mqtt.devicesList" :key="device.id">
                    <div :class="{
                            'border-red-500 ring-2 ring-red-500 dark:ring-red-600': (device.is_alert_temp || device.is_alert_hum),
                            'border-gray-100 dark:border-gray-700 hover:shadow-md': !(device.is_alert_temp || device.is_alert_hum),
                            'opacity-75': device.is_offline
                        }"
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border transition-all duration-300 flex flex-col relative">
                        
                        <!-- Offline Overlay / Badge -->
                        <div x-show="device.is_offline" class="absolute top-0 right-0 mt-7 mr-3 z-10 flex items-center bg-gray-500/90 text-white text-xs px-2 py-1 rounded shadow-sm">
                            <span class="relative flex h-2 w-2 mr-1.5">
                              <span class="relative inline-flex rounded-full h-2 w-2 bg-gray-300"></span>
                            </span>
                            Offline
                        </div>
                        <div x-show="!device.is_offline && !(device.is_alert_temp || device.is_alert_hum)" class="absolute top-0 right-0 mt-7 mr-3 z-10 flex items-center bg-green-500/90 text-white text-xs px-2 py-1 rounded shadow-sm">
                            <span class="relative flex h-2 w-2 mr-1.5">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-300 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2 w-2 bg-green-200"></span>
                            </span>
                            Online
                        </div>
                        <div x-show="!device.is_offline && (device.is_alert_temp || device.is_alert_hum)" class="absolute top-0 right-0 mt-7 mr-3 z-10 flex items-center bg-red-600/90 text-white text-xs font-bold px-2 py-1 rounded shadow-sm animate-pulse">
                            ⚠️ ALERT
                        </div>
                        
                        <!-- Card Header -->
                        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="device.name"></h3>
                            <span class="text-xs font-mono bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-2 py-1 rounded mt-6 sm:mt-0" x-text=" 'Topic: ' + device.topic_identifier"></span>
                        </div>
                        
                        <!-- Card Body (Metrics) -->
                        <div class="p-6 grid grid-cols-2 gap-4">
                            <!-- Temperature -->
                            <div :class="{'bg-red-600 text-white shadow-inner animate-pulse': device.is_alert_temp, 'bg-red-50 dark:bg-red-900/10 border-red-100 dark:border-red-900/30': !device.is_alert_temp}" 
                                 class="flex flex-col items-center justify-center p-4 rounded-lg border transition-colors duration-300 relative">
                                
                                <svg class="w-8 h-8 mb-2 transition-colors" :class="{'text-white': device.is_alert_temp, 'text-red-500': !device.is_alert_temp}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                <p class="text-xs uppercase tracking-wider font-semibold mb-1" :class="{'text-red-100': device.is_alert_temp, 'text-gray-500 dark:text-gray-400': !device.is_alert_temp}">Temperature</p>
                                <p class="text-2xl font-bold" :class="{'text-white': device.is_alert_temp, 'text-gray-900 dark:text-white': !device.is_alert_temp}">
                                    <span x-text="device.temp">--</span>
                                    <span x-show="device.temp !== '--'" class="text-base font-normal opacity-75">°C</span>
                                </p>
                                <div x-show="device.max_temp" class="text-[10px] mt-1 opacity-70" :class="{'text-white': device.is_alert_temp, 'text-gray-500': !device.is_alert_temp}">
                                    Max: <span x-text="device.max_temp"></span>°C
                                </div>
                            </div>
                            
                            <!-- Humidity -->
                            <div :class="{'bg-blue-600 text-white shadow-inner animate-pulse': device.is_alert_hum, 'bg-blue-50 dark:bg-blue-900/10 border-blue-100 dark:border-blue-900/30': !device.is_alert_hum}" 
                                 class="flex flex-col items-center justify-center p-4 rounded-lg border transition-colors duration-300 relative">
                                
                                <svg class="w-8 h-8 mb-2 transition-colors" :class="{'text-white': device.is_alert_hum, 'text-blue-500': !device.is_alert_hum}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                </svg>
                                <p class="text-xs uppercase tracking-wider font-semibold mb-1" :class="{'text-blue-100': device.is_alert_hum, 'text-gray-500 dark:text-gray-400': !device.is_alert_hum}">Humidity</p>
                                <p class="text-2xl font-bold" :class="{'text-white': device.is_alert_hum, 'text-gray-900 dark:text-white': !device.is_alert_hum}">
                                    <span x-text="device.hum">--</span>
                                    <span x-show="device.hum !== '--'" class="text-base font-normal opacity-75">%</span>
                                </p>
                                <div x-show="device.max_hum" class="text-[10px] mt-1 opacity-70" :class="{'text-white': device.is_alert_hum, 'text-gray-500': !device.is_alert_hum}">
                                    Max: <span x-text="device.max_hum"></span>%
                                </div>
                            </div>
                        </div>

                        <!-- Chart Section -->
                        <div class="px-6 pb-6 mt-auto">
                            <div class="h-48 w-full">
                                <canvas x-init="initChart($el, device)"></canvas>
                            </div>
                        </div>
                    </div>
                    </div>
                </template>
            </div>
        @endif
    </div>
    @endif
    
</x-app-layout>
