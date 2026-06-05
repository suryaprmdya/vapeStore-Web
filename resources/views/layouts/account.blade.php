<x-app-layout>
    <div class="min-h-screen bg-white text-zinc-900">

        {{-- Content --}}
        <section class="max-w-4xl mx-auto px-6 lg:px-12 py-12 grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Sidebar --}}
            <div wire:persist="account-sidebar" class="space-y-6">
                <x-sidebar :items="[
                    [
                        'label' => 'Profile',
                        'href' => route('account.profile'),
                        'active' => request()->routeIs('account.profile'),
                    ],
                    [
                        'label' => 'Orders',
                        'href' => route('account.orders'),
                        'active' => request()->routeIs('account.orders'),
                    ],
                    [
                        'label' => 'Address',
                        'href' => route('account.address'),
                        'active' => request()->routeIs('account.address'),
                    ],
                ]" />
            </div>

            {{-- Main Content --}}
            {{ $slot }}

            <x-toast />

        </section>
    </div>
</x-app-layout>
