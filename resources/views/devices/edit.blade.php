<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Device') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 dark:border-gray-700">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <form method="POST" action="{{ route('devices.update', $device) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Device Name')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" :value="old('name', $device->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <!-- Topic Identifier -->
                        <div>
                            <x-input-label for="topic_identifier" :value="__('Topic Identifier')" />
                            <x-text-input id="topic_identifier" name="topic_identifier" type="text" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" :value="old('topic_identifier', $device->topic_identifier)" required />
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">This identifier must exactly match the sub-topic sent by your ESP32. Example: `sensor/ruang_server_1/suhu`.</p>
                            <x-input-error class="mt-2" :messages="$errors->get('topic_identifier')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Max Temperature Threshold -->
                            <div>
                                <x-input-label for="max_temperature" :value="__('Max Temperature Alert (°C)')" />
                                <x-text-input id="max_temperature" name="max_temperature" type="number" step="0.1" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" :value="old('max_temperature', $device->max_temperature)" placeholder="e.g. 30.5" />
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Leave blank to disable temperature alerts.</p>
                                <x-input-error class="mt-2" :messages="$errors->get('max_temperature')" />
                            </div>

                            <!-- Max Humidity Threshold -->
                            <div>
                                <x-input-label for="max_humidity" :value="__('Max Humidity Alert (%)')" />
                                <x-text-input id="max_humidity" name="max_humidity" type="number" step="0.1" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900/50" :value="old('max_humidity', $device->max_humidity)" placeholder="e.g. 80" />
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Leave blank to disable humidity alerts.</p>
                                <x-input-error class="mt-2" :messages="$errors->get('max_humidity')" />
                            </div>
                        </div>

                        <!-- Is Active -->
                        <div class="block mt-4">
                            <label for="is_active" class="inline-flex items-center">
                                <input id="is_active" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-primary-600 shadow-sm focus:ring-primary-500 dark:focus:ring-primary-600 dark:focus:ring-offset-gray-800" name="is_active" value="1" {{ old('is_active', $device->is_active) ? 'checked' : '' }}>
                                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Active') }}</span>
                            </label>
                        </div>

                        <div class="flex items-center gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <x-primary-button>{{ __('Update') }}</x-primary-button>
                            <a href="{{ route('devices.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('Cancel') }}
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
