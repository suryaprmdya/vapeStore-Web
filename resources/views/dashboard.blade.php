<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="p-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="flex border-b border-gray-200">
                    <div class="w-1/2">
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                            {{ __('Dashboard') }}
                        </x-nav-link>
                    </div>
                    <div class="w-1/2">
                        <x-nav-link :href="route('account.profile')" :active="request()->routeIs('account.profile')" wire:navigate>
                            {{ __('Account') }}
                        </x-nav-link>
                    </div>
                </div>


                <div class="p-6 text-gray-900">
                    {{ __("You're logged in! ") }}
                </div>

                
            </div>
        </div>
    </div>
</x-app-layout>
