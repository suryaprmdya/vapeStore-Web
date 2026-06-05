<div x-data="{
    show: true
}" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition class="fixed top-6 right-6 z-[9999]">

    {{-- Success --}}
    @if (session()->has('success'))
        <div class="bg-zinc-900 text-white px-6 py-4 rounded-2xl shadow-2xl min-w-[300px]">
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 rounded-full bg-green-400"></div>
                <p class="text-sm font-medium">
                    {{ session('success') }}
                </p>
            </div>
        </div>
    @endif

    {{-- Error --}}
    @if (session()->has('error'))
        <div class="bg-red-500 text-white px-6 py-4 rounded-2xl shadow-2xl min-w-[300px]">
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 rounded-full bg-white"></div>
                <p class="text-sm font-medium">
                    {{ session('error') }}
                </p>
            </div>
        </div>
    @endif

</div>
