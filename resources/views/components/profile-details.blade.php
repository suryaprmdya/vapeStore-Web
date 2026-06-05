@props(['user'])

<div class="bg-white border border-zinc-800 rounded-2xl p-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">
                Profile Details
            </h2>

            <p class="text-zinc-800 text-sm mt-1">
                Manage your account information.
            </p>
        </div>
    </div>

    {{-- <form method="POST" action="{{ route('profile.update') }}" class="space-y-6"> --}}
    <form method="POST" action="{{ route('profile') }}" class="space-y-6">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-sm mb-2 text-zinc-800">
                    Full Name
                </label>

                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                    class="w-full bg-gray-200 border border-zinc-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-white focus:border-white outline-none transition"
                    required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-2 text-zinc-800">
                    Email Address
                </label>

                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                    class="w-full bg-gray-200 border border-zinc-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-white focus:border-white outline-none transition"
                    required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-2 text-zinc-800">
                    Phone Number
                </label>

                <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}"
                    class="w-full bg-gray-200 border border-zinc-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-white focus:border-white outline-none transition">
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="pt-4">
            <button type="submit"
                class="bg-zinc-800 text-white px-8 py-3 rounded-xl font-semibold hover:opacity-90 transition">
                Save Changes
            </button>
        </div>
    </form>
</div>
