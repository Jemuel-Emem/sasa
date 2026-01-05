<div class="overflow-x-auto mt-4">
    @if ($assignedOrders->isEmpty())
        <p class="text-black text-center text-2xl">
            No assigned orders found for this rider
            <i class="ri-emotion-sad-fill text-yellow-500 text-4xl"></i>
        </p>
    @else

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

            @foreach ($assignedOrders as $assignedOrder)
                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl shadow-md overflow-hidden hover:shadow-xl hover:-translate-y-1 transition transform duration-200">


                    <div class="bg-gradient-to-r from-green-500 to-green-700 p-4 text-white flex items-center space-x-3">
                        <i class="ri-shopping-bag-3-fill text-3xl"></i>
                        <h3 class="text-lg font-semibold">Order #{{ $assignedOrder->id }}</h3>
                    </div>


                    <div class="p-4 space-y-3 text-gray-700 dark:text-gray-300">

                        <p class="flex items-start space-x-2">
                            <i class="ri-map-pin-line text-xl text-green-600"></i>
                            <span><span class="font-semibold">Address:</span> {{ $assignedOrder->address }}</span>
                        </p>

                        <p class="flex items-start space-x-2">
                            <i class="ri-phone-fill text-xl text-green-600"></i>
                            <span><span class="font-semibold">Phone:</span> {{ $assignedOrder->phonenumber }}</span>
                        </p>


                        <div class="mt-2">
                            <p class="font-semibold mb-1 flex items-center space-x-2">
                                <i class="ri-list-check-2 text-xl text-green-600"></i>
                                <span>Products:</span>
                            </p>

                            <ul class="list-none space-y-1 ml-1">
                                @php
                                    $products = json_decode($assignedOrder->productlist);
                                @endphp

                                @foreach ($products as $product)
                                    <li class="flex items-center space-x-2">
                                        <i class="ri-checkbox-blank-circle-fill text-[8px] text-green-500"></i>
                                        <span>{{ $product->productname }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <p class="pt-2 flex items-center space-x-2">
                            <i class="ri-money-dollar-circle-line text-2xl text-green-600"></i>
                            <span><span class="font-semibold">Total:</span> {{ $assignedOrder->totalorder }} Php</span>
                        </p>

                    </div>


                    <footer class="p-4 bg-gray-100 dark:bg-gray-800">
                        <button
                            wire:click="confirmOrder({{ $assignedOrder->id }})"
                            class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg w-full
                                   flex items-center justify-center space-x-2 font-semibold shadow">

                            <i class="ri-check-double-fill text-xl"></i>
                            <span>Confirm Order</span>
                        </button>
                    </footer>
                </div>
            @endforeach

        </div>
    @endif
</div>
