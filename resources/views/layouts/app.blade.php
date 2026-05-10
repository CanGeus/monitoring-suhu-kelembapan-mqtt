<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Pustaka MQTT.js & Chart.js -->
        <script src="https://unpkg.com/mqtt/dist/mqtt.min.js" data-navigate-once></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js" data-navigate-once></script>

        <script data-navigate-once>
            document.addEventListener('alpine:init', () => {
                // Theme Store
                Alpine.store('theme', {
                    isDark: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
                    init() {
                        this.applyTheme();
                        // Pasang kembali class 'dark' setelah Livewire menukar halaman
                        document.addEventListener('livewire:navigated', () => this.applyTheme());
                    },
                    toggle() {
                        this.isDark = !this.isDark;
                        localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
                        this.applyTheme();
                    },
                    applyTheme() {
                        if (this.isDark) {
                            document.documentElement.classList.add('dark');
                        } else {
                            document.documentElement.classList.remove('dark');
                        }
                    }
                });

                // Global non-reactive storage for Chart.js instances
                window.dashboardCharts = {};

                // Dashboard Component
                Alpine.data('dashboardInit', (devices) => {
                    return {
                        init() {
                        // Sinkronisasi data awal perangkat
                        Alpine.store('mqtt').syncDevices(devices);

                        // Polling setiap 5 menit (300.000 ms)
                        this.startPolling();

                        // Hapus listener MQTT untuk chart agar chart hanya diupdate lewat polling
                        // (Kartu angka tetap terupdate lewat logic $store.mqtt di bawah)
                    },

                    startPolling() {
                        // Jalankan pertama kali saat load
                        this.fetchLatestToChart();

                        // Set interval 5 menit
                        setInterval(() => {
                            this.fetchLatestToChart();
                        }, 300);
                    },

                    async fetchLatestToChart() {
                        try {
                            const response = await fetch('/api/latest-data');
                            const data = await response.json();
                            
                            data.forEach(item => {
                                if (item.temp !== '--' || item.hum !== '--') {
                                    this.updateChartData(item.id, item.temp, item.hum, item.time);
                                }
                            });
                        } catch (error) {
                            console.error('Polling error:', error);
                        }
                    },

                    updateChartData(deviceId, temp, hum, time = null) {
                        const chart = window.dashboardCharts[deviceId];
                        if (!chart) return;

                        const now = time || new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                        
                        // Cek apakah data terakhir sama untuk menghindari duplikasi titik jika polling & mqtt jalan bareng
                        const lastLabel = chart.data.labels[chart.data.labels.length - 1];
                        const lastTemp = chart.data.datasets[0].data[chart.data.datasets[0].data.length - 1];
                        
                        if (lastLabel === now && lastTemp === parseFloat(temp)) return;

                        // Push labels and data
                        chart.data.labels.push(now);
                        chart.data.datasets[0].data.push(temp !== '--' ? parseFloat(temp) : null);
                        chart.data.datasets[1].data.push(hum !== '--' ? parseFloat(hum) : null);

                        // Keep last 30 points for a longer "history" in view
                        if (chart.data.labels.length > 30) {
                            chart.data.labels.shift();
                            chart.data.datasets[0].data.shift();
                            chart.data.datasets[1].data.shift();
                        }

                        chart.update(); 
                    },

                    initChart(el, deviceProxy) {
                        const device = Alpine.raw(deviceProxy); // Pastikan data murni (bukan Proxy)
                        const ctx = el.getContext('2d');
                        const isDark = Alpine.store('theme').isDark;
                        
                        // Premium Gradients
                        const tempGradient = ctx.createLinearGradient(0, 0, 0, 150);
                        tempGradient.addColorStop(0, 'rgba(239, 68, 68, 0.4)');
                        tempGradient.addColorStop(1, 'rgba(239, 68, 68, 0)');

                        const humGradient = ctx.createLinearGradient(0, 0, 0, 150);
                        humGradient.addColorStop(0, 'rgba(59, 130, 246, 0.4)');
                        humGradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

                        const gridColor = isDark ? 'rgba(255, 255, 255, 0.05)' : 'rgba(0, 0, 0, 0.03)';
                        const textColor = isDark ? '#9ca3af' : '#6b7280';

                        window.dashboardCharts[device.id] = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: [...(device.chart_labels || [])], // Salin array agar tidak reaktif
                                datasets: [
                                    {
                                        label: 'Temp ',
                                        data: [...(device.chart_temp || [])], // Salin array
                                        borderColor: '#ef4444',
                                        backgroundColor: tempGradient,
                                        borderWidth: 2,
                                        tension: 0.4, // Smooth curves
                                        fill: true,
                                        pointRadius: 0,
                                        pointHoverRadius: 4,
                                        pointBackgroundColor: '#ef4444',
                                        pointBorderColor: '#fff',
                                        pointBorderWidth: 2,
                                    },
                                    {
                                        label: 'Hum ',
                                        data: [...(device.chart_hum || [])], // Salin array
                                        borderColor: '#3b82f6',
                                        backgroundColor: humGradient,
                                        borderWidth: 2,
                                        tension: 0.4, // Smooth curves
                                        fill: true,
                                        pointRadius: 0,
                                        pointHoverRadius: 4,
                                        pointBackgroundColor: '#3b82f6',
                                        pointBorderColor: '#fff',
                                        pointBorderWidth: 2,
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                animation: {
                                    duration: 800,
                                    easing: 'easeOutQuart'
                                },
                                interaction: {
                                    intersect: false,
                                    mode: 'index',
                                },
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: isDark ? '#1f2937' : '#fff',
                                        titleColor: isDark ? '#f3f4f6' : '#111827',
                                        bodyColor: isDark ? '#d1d5db' : '#374151',
                                        borderColor: isDark ? '#374151' : '#e5e7eb',
                                        borderWidth: 1,
                                        padding: 10,
                                        displayColors: true,
                                        callbacks: {
                                            label: function(context) {
                                                let label = context.dataset.label || '';
                                                if (label) label += ': ';
                                                if (context.parsed.y !== null) label += context.parsed.y + (context.datasetIndex === 0 ? '°C' : '%');
                                                return label;
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        display: false,
                                        grid: { display: false }
                                    },
                                    y: {
                                        grid: { color: gridColor, drawBorder: false },
                                        ticks: { color: textColor, font: { size: 10 }, padding: 8 }
                                    }
                                }
                            }
                        });
                    }
                };
                });

                // MQTT Store
                Alpine.store('mqtt', {
                    status: 'Connecting...',
                    statusColor: 'text-yellow-600 dark:text-yellow-400',
                    statusBg: 'bg-yellow-100 dark:bg-yellow-900/30',
                    client: null,
                    devicesList: [],
                    isInitialized: false,

                    syncDevices(dbDevices) {
                        const currentMap = new Map(this.devicesList.map(d => [d.topic_identifier, d]));
                        
                        this.devicesList = dbDevices.map(dbDev => {
                            const existing = currentMap.get(dbDev.topic_identifier);
                            if (existing) {
                                existing.max_temp = dbDev.max_temperature;
                                existing.max_hum = dbDev.max_humidity;
                                existing.chart_labels = dbDev.chart_labels;
                                existing.chart_temp = dbDev.chart_temp;
                                existing.chart_hum = dbDev.chart_hum;
                                existing.name = dbDev.name;
                                this.checkThresholds(existing);
                                return existing;
                            } else {
                                const newDevice = {
                                    id: dbDev.id,
                                    name: dbDev.name,
                                    topic_identifier: dbDev.topic_identifier,
                                    max_temp: dbDev.max_temperature,
                                    max_hum: dbDev.max_humidity,
                                    chart_labels: dbDev.chart_labels,
                                    chart_temp: dbDev.chart_temp,
                                    chart_hum: dbDev.chart_hum,
                                    temp: localStorage.getItem('mqtt_' + dbDev.topic_identifier + '_temp') || '--',
                                    hum: localStorage.getItem('mqtt_' + dbDev.topic_identifier + '_hum') || '--',
                                    is_offline: true,
                                    last_seen: null,
                                    is_alert_temp: false,
                                    is_alert_hum: false
                                };
                                this.checkThresholds(newDevice);
                                return newDevice;
                            }
                        });
                    },

                    checkThresholds(device) {
                        if (device.max_temp !== null && device.temp !== '--' && parseFloat(device.temp) > device.max_temp) {
                            device.is_alert_temp = true;
                        } else {
                            device.is_alert_temp = false;
                        }
                        if (device.max_hum !== null && device.hum !== '--' && parseFloat(device.hum) > device.max_hum) {
                            device.is_alert_hum = true;
                        } else {
                            device.is_alert_hum = false;
                        }
                    },

                    initEngine(host, port, tlsPort, baseTopic, username, password) {
                        if (this.isInitialized || this.client) return;
                        this.isInitialized = true;

                        // Offline tracker interval
                        setInterval(() => {
                            const now = Date.now();
                            this.devicesList.forEach(device => {
                                if (device.last_seen && (now - device.last_seen > 60000)) {
                                    device.is_offline = true;
                                }
                            });
                        }, 5000);

                        let finalPort = port;
                        let protocol = 'ws';
                        if (tlsPort && (host.includes('hivemq.cloud') || window.location.protocol === 'https:')) {
                            finalPort = tlsPort;
                            protocol = 'wss';
                        } else if (port === 443 || port === 8884) {
                            protocol = 'wss';
                        }
                        const hostUrl = `${protocol}://${host}:${finalPort}/mqtt`;

                        const options = {
                            clientId: 'mqttjs_' + Math.random().toString(16).substr(2, 8),
                            keepalive: 60,
                            clean: true,
                            reconnectPeriod: 5000,
                        };
                        if (username) {
                            options.username = username;
                            options.password = password;
                        }

                        // Tunggu window.mqtt siap
                        const checkInterval = setInterval(() => {
                            if (window.mqtt) {
                                clearInterval(checkInterval);
                                this.client = window.mqtt.connect(hostUrl, options);
                                this.setupClient(baseTopic);
                            }
                        }, 200);
                    },

                    setupClient(baseTopic) {
                        this.client.on('connect', () => {
                            this.status = 'Online';
                            this.statusColor = 'text-green-600 dark:text-green-400';
                            this.statusBg = 'bg-green-100 dark:bg-green-900/30';
                            this.client.subscribe(baseTopic, { qos: 2 }, (err) => {
                                if (err) console.error('Subscription error:', err);
                            });
                        });

                        this.client.on('message', (topic, message) => {
                            const payload = message.toString();
                            const topicLower = topic.toLowerCase();
                            
                            for (let i = 0; i < this.devicesList.length; i++) {
                                const device = this.devicesList[i];
                                const identifier = device.topic_identifier.toLowerCase();
                                
                                if (topicLower.includes(identifier)) {
                                    device.last_seen = Date.now();
                                    device.is_offline = false;
                                    
                                    if (topicLower.includes('suhu') || topicLower.includes('temp')) {
                                        device.temp = parseFloat(payload).toFixed(1);
                                        localStorage.setItem('mqtt_' + device.topic_identifier + '_temp', device.temp);
                                    } 
                                    else if (topicLower.includes('kelembapan') || topicLower.includes('humid')) {
                                        device.hum = parseFloat(payload).toFixed(1);
                                        localStorage.setItem('mqtt_' + device.topic_identifier + '_hum', device.hum);
                                    }
                                    
                                    this.checkThresholds(device);

                                    // Dispatch event for realtime chart update
                                    window.dispatchEvent(new CustomEvent('mqtt:data-updated', {
                                        detail: { 
                                            deviceId: device.id, 
                                            temp: device.temp, 
                                            hum: device.hum 
                                        }
                                    }));
                                    break;
                                }
                            }
                        });

                        this.client.on('error', (err) => {
                            this.status = 'Error';
                            this.statusColor = 'text-red-600 dark:text-red-400';
                            this.statusBg = 'bg-red-100 dark:bg-red-900/30';
                            console.error('MQTT Error: ', err);
                        });

                        this.client.on('close', () => {
                            this.status = 'Offline';
                            this.statusColor = 'text-gray-500 dark:text-gray-400';
                            this.statusBg = 'bg-gray-100 dark:bg-gray-800';
                        });
                    }
                });
            });
        </script>
    </head>
    <body class="font-sans antialiased text-gray-900 bg-gray-50 dark:bg-gray-900 dark:text-gray-100 transition-colors duration-300">
        @php
            $activeMqtt = \App\Models\MqttSetting::where('is_active', true)->first();
        @endphp

        <!-- Mesin Utama MQTT (Dipersistensi oleh Livewire agar tidak mati saat ganti halaman) -->
        @if($activeMqtt)
            @persist('mqtt-engine-wrapper')
                <div x-data x-init="$store.mqtt.initEngine('{{ $activeMqtt->host }}', {{ $activeMqtt->websocket_port ?? 8000 }}, {{ $activeMqtt->tls_websocket_port ?? 'null' }}, '{{ $activeMqtt->topic }}', '{{ $activeMqtt->username }}', '{{ $activeMqtt->password }}')"></div>
            @endpersist
        @endif
        <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
            
            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Content Wrapper -->
            <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
                
                <!-- Topbar -->
                @include('layouts.topbar')

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 transition-colors duration-300">
                        <div class="px-4 py-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1 w-full p-4 mx-auto md:p-6 lg:p-8 max-w-7xl">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
