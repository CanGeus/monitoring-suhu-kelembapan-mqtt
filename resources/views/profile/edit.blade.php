<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div x-data="{ activeTab: 'profile' }" class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Tabs Navigation -->
            <div class="mb-6 flex space-x-1 sm:space-x-4 border-b border-gray-200 dark:border-gray-700">
                <button @click="activeTab = 'profile'" 
                        :class="{'border-primary-500 text-primary-600 dark:text-primary-400': activeTab === 'profile', 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300': activeTab !== 'profile'}" 
                        class="px-3 sm:px-4 py-3 border-b-2 font-medium text-sm transition-colors focus:outline-none">
                    Profile Information
                </button>
                <button @click="activeTab = 'password'" 
                        :class="{'border-primary-500 text-primary-600 dark:text-primary-400': activeTab === 'password', 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300': activeTab !== 'password'}" 
                        class="px-3 sm:px-4 py-3 border-b-2 font-medium text-sm transition-colors focus:outline-none">
                    Update Password
                </button>
                <button @click="activeTab = 'delete'" 
                        :class="{'border-red-500 text-red-600 dark:text-red-400': activeTab === 'delete', 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300': activeTab !== 'delete'}" 
                        class="px-3 sm:px-4 py-3 border-b-2 font-medium text-sm transition-colors focus:outline-none ml-auto">
                    Danger Zone
                </button>
            </div>

            <!-- Tab Contents -->
            <div class="relative">
                <!-- Profile Info Tab -->
                <div x-show="activeTab === 'profile'" 
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 transform translate-y-2" 
                     x-transition:enter-end="opacity-100 transform translate-y-0" 
                     class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg border border-gray-100 dark:border-gray-700" style="display: none;">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <!-- Password Tab -->
                <div x-show="activeTab === 'password'" 
                     x-cloak
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 transform translate-y-2" 
                     x-transition:enter-end="opacity-100 transform translate-y-0" 
                     class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg border border-gray-100 dark:border-gray-700" style="display: none;">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <!-- Delete Account Tab -->
                <div x-show="activeTab === 'delete'" 
                     x-cloak
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 transform translate-y-2" 
                     x-transition:enter-end="opacity-100 transform translate-y-0" 
                     class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg border border-red-100 dark:border-red-900/50" style="display: none;">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
