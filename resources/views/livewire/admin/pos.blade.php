<div>
    <div class="container mx-auto px-5 bg-gradient-to-br from-green-900 via-green-800 to-green-700 text-white">
        <div class="flex lg:flex-row flex-col-reverse shadow-lg">

            <!-- LEFT SECTION -->
            <div class="w-full lg:w-3/5 min-h-screen shadow-lg">

                <div class="flex flex-row justify-between items-center px-5 mt-5">
                    <div>
                        <div class="font-extrabold text-2xl text-green-100 tracking-widest">ITRACK</div>
                    </div>
                </div>

<input
    type="text"
    wire:model.defer="search"
    wire:keydown.enter="searchAndAdd"
    placeholder="Search or Scan Barcode..."
    autofocus
    class="w-full px-4 py-2 rounded-md border border-green-600 bg-green-900 text-green-100 placeholder-green-400
           focus:outline-none focus:ring focus:ring-green-500 focus:border-green-500"
/>






                <div class="mt-5 flex flex-row px-5">
                    <span wire:click="setCategory('All items')"
                        class="cursor-pointer px-5 py-1 {{ $category === 'All items' ? 'bg-green-500 text-white' : 'bg-green-700 text-green-200 hover:bg-green-600' }} rounded-2xl text-sm font-semibold mr-4 transition">
                        All items
                    </span>
                    <span wire:click="setCategory('Pork')"
                        class="cursor-pointer px-5 py-1 {{ $category === 'Pork' ? 'bg-green-500 text-white' : 'bg-green-700 text-green-200 hover:bg-green-600' }} rounded-2xl text-sm font-semibold mr-4 transition">
                        Pork
                    </span>
                    <span wire:click="setCategory('Chicken')"
                        class="cursor-pointer px-5 py-1 {{ $category === 'Chicken' ? 'bg-green-500 text-white' : 'bg-green-700 text-green-200 hover:bg-green-600' }} rounded-2xl text-sm font-semibold mr-4 transition">
                        Chicken
                    </span>
                    <span wire:click="setCategory('Beef')"
                        class="cursor-pointer px-5 py-1 {{ $category === 'Beef' ? 'bg-green-500 text-white' : 'bg-green-700 text-green-200 hover:bg-green-600' }} rounded-2xl text-sm font-semibold mr-4 transition">
                        Beef
                    </span>
                </div>

                <!-- PRODUCT GRID -->
                <div class="grid grid-cols-3 gap-4 px-5 mt-5 overflow-y-auto">
                    @foreach($products as $product)
                    <div wire:click="addToOrder({{ $product->id }})"
                        class="px-3 py-3 flex flex-col border border-green-600 rounded-md h-32 justify-between cursor-pointer bg-green-800 hover:bg-green-700 transition">
                        <div>
                            <div class="font-bold text-green-100">{{ $product->productname }}</div>
                        </div>
                        <div class="flex flex-row justify-between items-center">
                            <span class="self-end font-bold text-lg text-green-400">₱{{ number_format($product->price, 2) }}</span>
                            <img src="{{ asset('storage/' . $product->photo) }}" class="h-14 w-14 object-cover rounded-md border border-green-500" alt="">
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>

            <!-- RIGHT SECTION (ORDER PANEL) -->
            <div class="w-full lg:w-2/5 bg-green-950">

                <div class="flex flex-row items-center justify-between px-5 mt-5">
                    <div class="font-bold text-xl text-green-100">Current Order</div>
                    <div class="font-semibold">
                        <span wire:click="clearOrder()" class="px-4 py-2 rounded-md bg-red-700 text-white hover:bg-red-600 cursor-pointer transition">Clear All</span>
                    </div>
                </div>

                <!-- ORDER LIST -->
                <div class="px-5 py-4 mt-5 overflow-y-auto h-64">
                    @foreach($currentOrder as $index => $orderItem)
                    <div class="flex flex-row justify-between items-center mb-4 bg-green-800 px-3 py-2 rounded-md">
                        <div class="flex flex-row items-center w-2/5">
                            <img src="{{ asset('storage/' . $orderItem['photo']) }}" class="w-10 h-10 object-cover rounded-md border border-green-500" alt="">
                            <span class="ml-4 font-semibold text-sm text-green-100">{{ $orderItem['productname'] }}</span>
                        </div>
                        <div class="w-32 flex justify-between">
                            <span wire:click="decrementQuantity({{ $index }})" class="px-3 py-1 rounded-md bg-green-700 text-white hover:bg-green-600 cursor-pointer">-</span>
                            <span class="font-semibold mx-4 text-green-200">{{ $orderItem['quantity'] }}</span>
                            <span wire:click="incrementQuantity({{ $index }})" class="px-3 py-1 rounded-md bg-green-700 text-white hover:bg-green-600 cursor-pointer">+</span>
                        </div>
                        <div class="font-semibold text-lg w-16 text-center text-green-400">
                            ₱{{ number_format($orderItem['price'] * $orderItem['quantity'], 2) }}
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- SUBTOTAL & TOTAL -->
                <div class="px-5 mt-5">
                    <div class="py-4 rounded-md shadow-lg bg-green-800 text-green-100">
                        <div class="px-4 flex justify-between">
                            <span class="font-semibold text-sm">Subtotal</span>
                            <span class="font-bold">₱{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="border-t border-green-600 mt-3 py-2 px-4 flex items-center justify-between">
                            <span class="font-semibold text-2xl">Total</span>
                            <span class="font-bold text-2xl text-green-400">₱{{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- CASH INPUT -->
                <div class="flex flex-row justify-center items-center">
                    <div class="flex flex-col">
                        <span class="uppercase text-xs font-semibold mt-2 text-green-200">CASH</span>
                        <input wire:model="cashAmount" type="text" class="border border-green-600 px-3 py-2 mt-1 rounded-md focus:outline-none focus:ring focus:ring-green-500 focus:border-green-500 bg-green-900 text-white">
                    </div>
                </div>

                <!-- PAY BUTTON -->
                <div class="px-5 mt-5 text-center">
                    <button wire:click="pay" class="w-64 py-4 shadow-lg text-center font-semibold cursor-pointer px-4 bg-green-600 text-white rounded-md hover:bg-green-500 transition">
                        Pay
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- RECEIPT MODAL -->
    <x-modal wire:model.defer="reciept_modal">
        <x-card title="Receipt" class="bg-green-900 text-green-100">
            <div class="space-y-3">
                @foreach($currentOrder as $orderItem)
                <div class="flex justify-between mb-2">
                    <span>{{ $orderItem['productname'] }}</span>
                    <span>₱{{ number_format($orderItem['price'] * $orderItem['quantity'], 2) }}</span>
                </div>
                @endforeach

                <div class="flex justify-between mt-4">
                    <span>Subtotal:</span>
                    <span>₱{{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between mt-2">
                    <span>Total:</span>
                    <span class="text-green-400">₱{{ number_format($total, 2) }}</span>
                </div>

                <div class="flex justify-between mt-4">
                    <span>Cash:</span>
                    <span>₱{{ number_format($cashAmount, 2) }}</span>
                </div>
                <div class="flex justify-between mt-2">
                    <span>Change:</span>
                    <span class="text-green-400">₱{{ number_format($change, 2) }}</span>
                </div>
            </div>

            <x-slot name="footer">
                <div class="flex justify-end gap-x-4">
                    <x-button flat label="Cancel" x-on:click="close" class="text-green-200" />
                    <x-button label="Pay Now" wire:click="paynow" spinner="addrider" class="bg-green-600 hover:bg-green-500 text-white" />
                </div>
            </x-slot>
        </x-card>
    </x-modal>
</div>
