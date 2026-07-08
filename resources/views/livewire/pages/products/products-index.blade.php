<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- <div class="mb-10 border bg-white p-6">
        <img src="{{ asset('images/Background-Products.jpg') }}" alt="Products">
        <h1 class="text-5xl font-bold uppercase tracking-wide">
            Products
        </h1>

        <p class="text-zinc-500 mt-3 text-lg">
            Explore our collection.
        </p>
    </div> --}}

    <div class="mb-10">
        <div class="relative h-[340px] overflow-hidden rounded-3xl bg-cover bg-center"
            style="background-image: url('{{ asset('storage/images/Background-Products.jpg') }}');">
            {{-- Overlay --}}
            <div class="absolute inset-0 bg-black/35"></div>

            {{-- Content --}}
            <div class="relative flex h-full items-center px-12 lg:px-16">
                <div class="max-w-lg">
                    <h1 class="text-5xl lg:text-6xl font-bold text-white">
                        Produk
                    </h1>

                    <p class="mt-4 text-lg text-gray-200">
                        Explore our collection.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <x-products.search />

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-8">

        <x-products.filter :categories="$categories" :selectedCategory="$category" :totalProducts="$totalProducts"/>

        <div>

            @if ($products->count())

                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">

                    @foreach ($products as $product)
                        <x-products.card :product="$product" />
                    @endforeach

                </div>

                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @else
                <x-products.empty-state />

            @endif

        </div>

    </div>

</div>
