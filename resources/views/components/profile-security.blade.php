{{-- Komponen Security Section --}}
<div class="bg-white border border-zinc-800 rounded-2xl p-8">
    <h2 class="text-2xl font-bold uppercase tracking-wide mb-2">
        Security
    </h2>

    <p class="text-zinc-800 text-sm mb-6">
        Update your password securely.
    </p>

    {{-- <form method="POST" action="{{ route('password.update') }}" class="space-y-6"> --}}
    {{-- <form method="POST" action="{{ route('password') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm mb-2 text-zinc-300">
                Current Password
            </label>

            <input type="password" name="current_password"
                class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-white focus:border-white outline-none transition"
                required>
            @error('current_password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm mb-2 text-zinc-300">
                New Password
            </label>

            <input type="password" name="password"
                class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-white focus:border-white outline-none transition"
                required>
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm mb-2 text-zinc-300">
                Confirm Password
            </label>

            <input type="password" name="password_confirmation"
                class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-white focus:border-white outline-none transition"
                required>
        </div>

        <button type="submit"
            class="bg-white text-black px-8 py-3 rounded-xl font-semibold hover:opacity-90 transition">
            Update Password
        </button>

    </form> --}}
</div>
