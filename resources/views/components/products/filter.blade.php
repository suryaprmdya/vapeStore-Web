@props(['categories', 'selectedCategory', 'totalProducts'])

<div class="bg-white border border-zinc-200 rounded-xl p-6 h-fit sticky top-24 ">

    <h3 class="font-semibold text-xl mb-6">
        Categories
    </h3>

    {{-- <div class="flex justify-between items-center w-full border"> --}}
    <div class="space-y-3">
        <button wire:click="$set('category', '')"
            class="w-full text-left px-4 py-3 rounded-xl transition-all duration-200 ease-in-out flex items-center justify-between
                {{ $selectedCategory === '' ? 'bg-zinc-900 text-white' : 'hover:bg-zinc-100' }}">
            All Products

            <span class="text-xs opacity-70 ">
                ({{ $totalProducts }})
            </span>
        </button>

        @foreach ($categories as $cat)
            <button wire:key="category-{{ $cat->id }}" wire:click="$set('category', '{{ $cat->slug }}')"
                class="w-full text-left px-4 py-3 rounded-xl transition-all duration-200 ease-in-out flex items-center justify-between
                    {{ $selectedCategory === $cat->slug ? 'bg-zinc-900 text-white' : 'hover:bg-zinc-100' }}">
                {{ $cat->name }}

                <span class="text-xs opacity-70 ">
                    ({{ $productsCount= $cat->products_count ?? 0 }})
                </span>
            </button>
        @endforeach
    </div>
</div>
