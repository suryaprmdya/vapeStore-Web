@props(['product'])

<a
    href="#"
    class="group bg-white border border-zinc-200 rounded-3xl overflow-hidden block transition duration-300 hover:-translate-y-1 hover:shadow-lg"
>

    <div class="aspect-square bg-zinc-100 overflow-hidden">

        @if($product->image)

            <img
                src="{{ Storage::url($product->image) }}"
                alt="{{ $product->name }}"
                {{-- alt="{{ Storage::url($product->image) }}" --}}
                class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
            >

        @else

            <div class="w-full h-full flex items-center justify-center text-zinc-400">
                No Image
            </div>

        @endif

    </div>

    <div class="p-5">

        <p class="text-sm text-zinc-500 uppercase">
            {{ $product->category->name }}
        </p>

        <h3 class="font-semibold text-lg mt-2 line-clamp-2">
            {{ $product->name }}
        </h3>

        <p class="mt-4 font-bold text-xl">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </p>

    </div>

</a>