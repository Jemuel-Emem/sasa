<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>ITrack</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />

    <style>
        [x-cloak] {
            display: none;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @wireUiScripts
    @livewireStyles
</head>

<body class="font-sans antialiased text-gray-900 bg-gradient-to-br from-green-100 via-white to-green-200 relative h-screen">
    <x-notifications position="top-right" />
    <x-dialog z-index="z-50" blur="md" align="center" />

    <!-- Sidebar Toggle (Mobile) -->
    <button data-drawer-target="sidebar-multi-level-sidebar" data-drawer-toggle="sidebar-multi-level-sidebar"
        aria-controls="sidebar-multi-level-sidebar" type="button"
        class="inline-flex items-center p-2 mt-2 ms-3 text-sm text-gray-600 rounded-lg sm:hidden hover:bg-green-200 focus:outline-none focus:ring-2 focus:ring-green-400">
        <span class="sr-only">Open sidebar</span>
        <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
            xmlns="http://www.w3.org/2000/svg">
            <path clip-rule="evenodd" fill-rule="evenodd"
                d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
            </path>
        </svg>
    </button>

    <!-- Sidebar -->
    <aside id="sidebar-multi-level-sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0"
        aria-label="Sidebar">
        <div class="h-full px-3 py-4 overflow-y-auto bg-green-700 shadow-md border-r border-green-200">
            <ul class="space-y-2 font-medium">
                <a href="ds">
                    <div class="flex flex-col items-center h-full px-3">
                        <img src="{{ asset('images/snowflake.png') }}" alt="Violation Photo" class="w-12 h-12">
                        <div class="text-center mt-2">
                            <label class="font-black text-white text-xl">Itrack</label>
                        </div>
                    </div>
                </a>

                <li>
                    <a href="{{ route('admin-dashboard') }}"
                        class="flex items-center p-2 text-white rounded-lg hover:bg-green-100 group">
                        <i class="ri-dashboard-fill"></i>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('add-products') }}"
                        class="flex items-center p-2 text-white rounded-lg hover:bg-green-100 group">
                        <i class="ri-add-box-fill"></i>
                        <span class="flex-1 ms-3 whitespace-nowrap">Manage Products</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('add-rider') }}"
                        class="flex items-center p-2 text-white rounded-lg hover:bg-green-100 group">
                        <i class="ri-motorbike-fill"></i>
                        <span class="flex-1 ms-3 whitespace-nowrap">Riders</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('pos') }}"
                        class="flex items-center p-2 text-white rounded-lg hover:bg-green-100 group">
                        <i class="ri-store-2-fill"></i>
                        <span class="flex-1 ms-3 whitespace-nowrap">POS</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('inventory') }}"
                        class="flex items-center p-2 text-white rounded-lg hover:bg-green-100 group">
                        <i class="ri-survey-line"></i>
                        <span class="flex-1 ms-3 whitespace-nowrap">Inventory</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('orders') }}"
                        class="flex items-center p-2 text-white rounded-lg hover:bg-green-100 group">
                        <i class="ri-file-list-fill"></i>
                        <span class="flex-1 ms-3 whitespace-nowrap">Order Lists</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('assignorders') }}"
                        class="flex items-center p-2 text-white rounded-lg hover:bg-green-100 group">
                        <i class="ri-file-transfer-fill"></i>
                        <span class="flex-1 ms-3 whitespace-nowrap">Assign Orders</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('feedback') }}"
                        class="flex items-center p-2 text-white rounded-lg hover:bg-green-100 group">
                        <i class="ri-feedback-fill"></i>
                        <span class="flex-1 ms-3 whitespace-nowrap">Feedbacks</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Top Right User Menu -->
    <div class="flex justify-end text-gray-700 mr-10 mt-4">
        <x-dropdown>
            <x-slot name="trigger">
                <x-avatar xs squared src="https://cdn-icons-png.flaticon.com/512/6897/6897018.png" class="w-12 h-12" />
            </x-slot>

            <x-dropdown.item label="{{ Auth::user()->name }}" />
            <x-dropdown.item separator label="Logout" href="{{ route('logout') }}" />
        </x-dropdown>
    </div>

    <!-- Main Content -->
    <div class="p-4 sm:ml-64">
        <div class="p-4 border border-green-200 rounded-lg bg-white shadow-sm">
            <main>
                {{ $slot }}
            </main>
        </div>
    </div>

</body>

</html>
