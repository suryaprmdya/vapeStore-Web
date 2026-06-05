@props(['items' => []])

<div class="space-y-6">
    {{-- Account Menu --}}
    <div class="bg-white border border-zinc-800 rounded-2xl p-6">
        <h2 class="text-lg font-semibold mb-4 uppercase tracking-wide">
            Account Menu
        </h2>

        <div class="space-y-3 text-sm">
            @forelse($items as $item)
                <a href="{{ $item['href'] }}" wire:navigate
                    class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ $item['active'] ? 'bg-zinc-800 text-white font-medium' : 'bg-white hover:bg-zinc-800 hover:text-white' }}">
                    {{ $item['label'] }}

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            @empty
                <p class="text-zinc-500">Tidak ada menu</p>
            @endforelse
        </div>
    </div>

    {{-- Member Info --}}
    <div class="bg-white border border-zinc-800 rounded-2xl p-6">
        <h2 class="text-lg font-semibold uppercase tracking-wide mb-4">
            Member Info
        </h2>

        <div class="space-y-4 text-sm text-zinc-500">
            <div>
                <p class="text-zinc-700 mb-1">Joined</p>
                <p>{{ auth()->user()->created_at->format('d M Y') }}</p>
            </div>

            <div>
                <p class="text-zinc-700 mb-1">Status</p>
                <span class="bg-green-500/20 text-green-400 px-3 py-1 rounded-full text-xs font-semibold">
                    Active Member
                </span>
            </div>
        </div>
    </div>
</div>
