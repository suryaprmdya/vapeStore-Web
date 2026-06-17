<div class="lg:col-span-2">
    <div class="bg-white border border-zinc-800 rounded-2xl p-6 space-y-6">
        {{-- Header --}}
        <div>
            <h1 class="text-3xl font-bold uppercase tracking-wide">
                My Orders
            </h1>

            <p class="text-zinc-500 mt-2">
                Track and manage your orders.
            </p>
        </div>

        {{-- Filter Tabs --}}
        <div class="flex flex-wrap gap-3">
            @foreach ([
        'all' => 'All',
        'pending' => 'Pending',
        'processing' => 'Processing',
        'shipped' => 'Shipped',
        'completed' => 'Completed',
    ] as $key => $label)
                <button wire:click="$set('status', '{{ $key }}')"
                    class="px-5 py-2 rounded-full border transition
                    {{ $status === $key
                        ? 'bg-zinc-900 text-white border-zinc-900'
                        : 'bg-white border-zinc-300 hover:border-zinc-900' }}">
                    {{ $label }} (0)
                </button>
            @endforeach
        </div>

        {{-- Empty State --}}
        <div class="bg-white border border-zinc-300 rounded-2xl p-8 text-center">
            <div class="max-w-md mx-auto">
                {{-- Icon --}}
                <div class="flex justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-16 h-16 text-zinc-400">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 3h1.386a.75.75 0 01.728.568l.893 3.573m0 0L6.75 15h10.878a.75.75 0 00.728-.568l1.5-6A.75.75 0 0019.128 7H5.257zM6.75 18.75a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm10.5 0a1.5 1.5 0 100 3 1.5 1.5 0 000-3z" />
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-zinc-900">
                    No Orders Yet
                </h2>
                <p class="text-zinc-500 mt-3">
                    You haven't placed any orders yet.
                    Start shopping and your orders will appear here.
                </p>
                <a wire:navigate
                href="{{ route('dashboard') }}" 
                    class="inline-flex mt-8 px-6 py-3 bg-zinc-900 text-white rounded-xl font-medium hover:opacity-80 transition">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
