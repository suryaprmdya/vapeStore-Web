<div class="lg:col-span-2 space-y-8">
    <div class="bg-white border border-zinc-800 rounded-2xl p-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold uppercase tracking-wide">
                    Profile Details
                </h2>

                <p class="text-zinc-400 text-sm mt-1">
                    Manage your account information.
                </p>
            </div>
        </div>

        {{-- @if (session()->has('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-10"
                x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-10"
                class="fixed top-5 right-5 z-50 bg-green-500 text-white px-6 py-4 rounded-xl shadow-lg">
                {{ session('success') }}
            </div>
        @endif --}}

        <form wire:submit="save">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm mb-2 text-zinc-700">
                        Full Name
                    </label>

                    <input type="text" name="name" wire:model="name"
                        class="w-full bg-white border border-zinc-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 outline-none transition">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm mb-2 text-zinc-700">
                        Email Address
                    </label>

                    <input type="email" name="email" wire:model="email"
                        class="w-full bg-white border border-zinc-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 outline-none transition">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm mb-2 text-zinc-700">
                        Phone Number
                    </label>

                    <input type="text" name="phone" wire:model="phone"
                        class="w-full bg-white border border-zinc-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 outline-none transition">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            <div class="pt-4">
                <button type="submit" wire:loading.attr="disabled" wire:target="save"
                    class="bg-zinc-800 text-white px-8 py-3 rounded-xl font-semibold hover:opacity-80 transition disabled:opacity-50 disabled:cursor-not-allowed">

                    <span wire:loading.remove wire:target="save">
                        Save Changes
                    </span>

                    <span wire:loading wire:target="save">
                        Saving...
                    </span>

                </button>
            </div>
        </form>
    </div>

    {{-- Security Section --}}
    <div class="bg-white border border-zinc-800 rounded-2xl p-8">
        <h2 class="text-2xl font-bold uppercase tracking-wide mb-2">
            Security
        </h2>

        <p class="text-zinc-400 text-sm mb-6">
            Update your password securely.
        </p>

        <form class="space-y-6" wire:submit="updatePassword" x-data="{
            showCurrent: false,
            showNew: false,
            showConfirm: false
        }">

            {{-- Current Password --}}
            <div>
                <label class="block text-sm mb-2 text-zinc-700">
                    Current Password
                </label>

                <div class="relative">
                    <input :type="showCurrent ? 'text' : 'password'" type="password" wire:model="currentPassword"
                        class="w-full bg-white border border-zinc-700 rounded-xl px-4 py-3 pr-12 focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 outline-none transition">

                    <button type="button" @click="showCurrent = !showCurrent"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-900">

                        {{-- Eye --}}
                        <svg x-show="!showCurrent" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 12s3.75-7.5 9.75-7.5S21.75 12 21.75 12s-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>

                        {{-- Eye Slash --}}
                        <svg x-show="showCurrent" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18" />

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.73 5.08A10.45 10.45 0 0 1 12 4.5c6 0 9.75 7.5 9.75 7.5a18.32 18.32 0 0 1-2.68 3.36M6.61 6.61A18.67 18.67 0 0 0 2.25 12s3.75 7.5 9.75 7.5a9.76 9.76 0 0 0 5.39-1.61" />
                        </svg>

                    </button>
                </div>

                @error('currentPassword')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- New Password --}}
            <div>
                <label class="block text-sm mb-2 text-zinc-700">
                    New Password
                </label>

                <div class="relative">
                    <input :type="showNew ? 'text' : 'password'" type="password" wire:model="newPassword"
                        class="w-full bg-white border border-zinc-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 outline-none transition">

                    <button type="button" @click="showNew = !showNew"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-900">

                        {{-- Eye --}}
                        <svg x-show="!showNew" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 12s3.75-7.5 9.75-7.5S21.75 12 21.75 12s-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>

                        {{-- Eye Slash --}}
                        <svg x-show="showNew" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18" />

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.73 5.08A10.45 10.45 0 0 1 12 4.5c6 0 9.75 7.5 9.75 7.5a18.32 18.32 0 0 1-2.68 3.36M6.61 6.61A18.67 18.67 0 0 0 2.25 12s3.75 7.5 9.75 7.5a9.76 9.76 0 0 0 5.39-1.61" />
                        </svg>

                    </button>
                </div>

                @error('newPassword')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div>
                <label class="block text-sm mb-2 text-zinc-700">
                    Confirm Password
                </label>

                <div class="relative">
                    <input :type="showConfirm ? 'text' : 'password'" type="password"
                        wire:model="newPasswordConfirmation"
                        class="w-full bg-white border border-zinc-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-zinc-500 focus:border-zinc-500 outline-none transition">

                    <button type="button" @click="showConfirm = !showConfirm"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-900">

                        {{-- Eye --}}
                        <svg x-show="!showConfirm" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 12s3.75-7.5 9.75-7.5S21.75 12 21.75 12s-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>

                        {{-- Eye Slash --}}
                        <svg x-show="showConfirm" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18" />

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.73 5.08A10.45 10.45 0 0 1 12 4.5c6 0 9.75 7.5 9.75 7.5a18.32 18.32 0 0 1-2.68 3.36M6.61 6.61A18.67 18.67 0 0 0 2.25 12s3.75 7.5 9.75 7.5a9.76 9.76 0 0 0 5.39-1.61" />
                        </svg>

                    </button>
                </div>


                @error('newPasswordConfirmation')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <button type="submit" wire:loading.attr="disabled" wire:target="updatePassword"
                class="bg-zinc-800 text-white px-8 py-3 rounded-xl font-semibold hover:opacity-80 transition disabled:opacity-50 disabled:cursor-not-allowed">

                <span wire:loading.remove wire:target="updatePassword">
                    Update Password
                </span>

                <span wire:loading wire:target="updatePassword">
                    Updating...
                </span>

            </button>

        </form>
    </div>

</div>
