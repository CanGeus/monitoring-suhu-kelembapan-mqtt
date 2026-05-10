<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit MQTT Broker') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 dark:border-gray-700">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <form method="POST" action="{{ route('mqtt-settings.update', $mqttSetting) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Configuration Name')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" :value="old('name', $mqttSetting->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <!-- Host -->
                        <div>
                            <x-input-label for="host" :value="__('Broker Host')" />
                            <x-text-input id="host" name="host" type="text" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" :value="old('host', $mqttSetting->host)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('host')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- TCP Port -->
                            <div>
                                <x-input-label for="tcp_port" :value="__('TCP Port')" />
                                <x-text-input id="tcp_port" name="tcp_port" type="number" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" :value="old('tcp_port', $mqttSetting->tcp_port)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('tcp_port')" />
                            </div>

                            <!-- Websocket Port -->
                            <div>
                                <x-input-label for="websocket_port" :value="__('Websocket Port')" />
                                <x-text-input id="websocket_port" name="websocket_port" type="number" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" :value="old('websocket_port', $mqttSetting->websocket_port)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('websocket_port')" />
                            </div>

                            <!-- TLS TCP Port -->
                            <div>
                                <x-input-label for="tls_tcp_port" :value="__('TLS TCP Port (Optional)')" />
                                <x-text-input id="tls_tcp_port" name="tls_tcp_port" type="number" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" :value="old('tls_tcp_port', $mqttSetting->tls_tcp_port)" />
                                <x-input-error class="mt-2" :messages="$errors->get('tls_tcp_port')" />
                            </div>

                            <!-- TLS Websocket Port -->
                            <div>
                                <x-input-label for="tls_websocket_port" :value="__('TLS Websocket Port (Optional)')" />
                                <x-text-input id="tls_websocket_port" name="tls_websocket_port" type="number" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" :value="old('tls_websocket_port', $mqttSetting->tls_websocket_port)" />
                                <x-input-error class="mt-2" :messages="$errors->get('tls_websocket_port')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <!-- Topic -->
                            <div class="md:col-span-2">
                                <x-input-label for="topic" :value="__('MQTT Topic')" />
                                <x-text-input id="topic" name="topic" type="text" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" :value="old('topic', $mqttSetting->topic)" placeholder="e.g. sensor/#" />
                                <x-input-error class="mt-2" :messages="$errors->get('topic')" />
                            </div>

                            <!-- Username -->
                            <div>
                                <x-input-label for="username" :value="__('Username (Optional)')" />
                                <x-text-input id="username" name="username" type="text" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" :value="old('username', $mqttSetting->username)" />
                                <x-input-error class="mt-2" :messages="$errors->get('username')" />
                            </div>

                            <!-- Password -->
                            <div>
                                <x-input-label for="password" :value="__('Password (Optional)')" />
                                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" placeholder="Leave blank to keep unchanged" />
                                <x-input-error class="mt-2" :messages="$errors->get('password')" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <x-primary-button>{{ __('Update') }}</x-primary-button>
                            <a href="{{ route('mqtt-settings.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('Cancel') }}
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
