<div>
    {{-- Search Bar --}}
    <div class="flex justify-center items-center py-6 rounded-lg mb-8">
        <div class="relative w-full max-w-2xl">
            <input
                type="text"
                placeholder="Search for products..."
                wire:model="search"
                class="w-full pl-12 pr-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-cyan-500 text-gray-800"
            >
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="absolute left-4 top-3.5 h-5 w-5 text-gray-400"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
            </svg>
        </div>
        <x-button
            class="ml-4 bg-green-700 hover:bg-green-600 text-white font-semibold px-6 py-3 rounded-full transition duration-200"
            wire:click="find"
        >
            Search
        </x-button>
    </div>

    {{-- Promo Products --}}
    <div>
        <h2 class="text-start text-2xl font-bold text-white uppercase mb-4">Promo Products</h2>
        <div class="p-8 rounded grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($productsWithPromo as $product)
            <x-card class="shadow-md hover:shadow-lg transition duration-300">
                <div class="flex flex-col items-center">
                    <img src="{{ asset('storage/' . $product->photo) }}" alt="Product Photo" class="w-full h-40 object-cover rounded-t">
                    <div class="mt-3 text-center">
                        <p class="text-lg font-semibold text-gray-800">{{ $product->productname }}</p>
                        <p class="text-md text-gray-700"><span class="font-bold">Price:</span> ₱{{ $product->price }}</p>
                    </div>
                </div>
                <footer class="mt-3 text-center">
                    <x-button class="bg-green-600 hover:bg-green-500 text-white w-full rounded-b-md transition duration-200"
                        wire:click="addToCart({{ $product->id }})">
                        Add To Cart
                    </x-button>
                </footer>
            </x-card>
            @empty
            <div class="col-span-3 text-center text-white">
                No promo products found.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Regular Products --}}
    <div class="mt-10">
        <h2 class="text-start text-2xl font-bold text-white uppercase mb-4">Regular Products</h2>
        <div class="p-8 rounded grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($productsWithoutPromo as $product)
            <x-card class="shadow-md hover:shadow-lg transition duration-300">
                <div class="flex flex-col items-center">
                    <img src="{{ asset('storage/' . $product->photo) }}" alt="Product Photo" class="w-full h-40 object-cover rounded-t">
                    <div class="mt-3 text-center">
                        <p class="text-lg font-semibold text-gray-800">{{ $product->productname }}</p>
                        <p class="text-md text-gray-700"><span class="font-bold">Price:</span> ₱{{ $product->price }}</p>
                    </div>
                </div>
                <footer class="mt-3 text-center">
                    <x-button class="bg-green-600 hover:bg-green-500 text-white w-full rounded-b-md transition duration-200"
                        wire:click="addToCart({{ $product->id }})">
                        Add To Cart
                    </x-button>
                </footer>
            </x-card>
            @empty
            <div class="col-span-3 text-center text-white">
                No products found.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Pagination --}}
    <div class="p-4">
        {{ $productsWithoutPromo->links() }}
    </div>
</div>
