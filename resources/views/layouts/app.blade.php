<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Arterielle Store - Premium Anime Figures Marketplace')</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .shadow-marketplace {
            box-shadow: 0 1px 6px 0 rgba(49,53,59,0.12);
        }

        .card-product:hover {
            box-shadow: 0 2px 12px 0 rgba(59,130,246,0.3);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }

        .badge-discount {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Top Notification Bar -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-2 text-center text-sm font-medium">
        🎉 MEGA SALE! Diskon hingga 50% untuk semua figure | FREE ONGKIR Min. Belanja Rp 100,000
    </div>

    <!-- Main Header -->
    <header class="bg-white shadow-marketplace sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Top Header -->
            <div class="flex items-center justify-between py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg flex items-center justify-center">
                            <span class="text-white text-2xl font-bold">A</span>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-blue-600">Arterielle</h1>
                            <p class="text-xs text-gray-500">Anime Store</p>
                        </div>
                    </a>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 max-w-2xl mx-8">
                    <div class="relative">
                        <input type="text"
                               placeholder="Cari figure anime favoritmu..."
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent pl-12">
                        <svg class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                @auth
                <!-- User Actions -->
                <div class="flex items-center space-x-6">
                    <!-- Cart -->
                    <a href="{{ route('transactions.create') }}" class="relative">
                        <svg class="w-7 h-7 text-gray-600 hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">0</span>
                    </a>

                    <!-- Notifications -->
                    <button class="relative">
                        <svg class="w-7 h-7 text-gray-600 hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span class="absolute -top-1 -right-1 bg-red-500 w-2 h-2 rounded-full"></span>
                    </button>

                    <!-- User Dropdown -->
                    <div class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 px-3 py-2 rounded-lg transition">
                        <div class="w-9 h-9 bg-gradient-to-r from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white font-semibold">
                            {{ strtoupper(substr(auth('api')->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-gray-800">{{ auth('api')->user()->name ?? 'User' }}</p>
                            <p class="text-xs text-gray-500">Admin</p>
                        </div>
                    </div>

                    <!-- Logout -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="text-gray-600 hover:text-red-500 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                        </button>
                    </form>
                </div>
                @endauth
            </div>

            <!-- Category Navigation -->
            <div class="border-t border-gray-200">
                <div class="flex items-center space-x-8 py-3">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center space-x-1 font-medium transition {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('figures.index') }}"
                       class="font-medium transition {{ !request('category') && request()->routeIs('figures.index') ? 'text-blue-600 font-bold' : 'text-gray-700 hover:text-blue-600' }}">
                        Semua Figure
                    </a>

                    <a href="{{ route('figures.index', ['category' => 'Nendoroid']) }}"
                       class="font-medium transition {{ request('category') == 'Nendoroid' ? 'text-blue-600 font-bold' : 'text-gray-700 hover:text-blue-600' }}">
                        Nendoroid
                    </a>

                    <a href="{{ route('figures.index', ['category' => 'Figma']) }}"
                       class="font-medium transition {{ request('category') == 'Figma' ? 'text-blue-600 font-bold' : 'text-gray-700 hover:text-blue-600' }}">
                        Figma
                    </a>

                    <a href="{{ route('figures.index', ['category' => 'Scale Figure']) }}"
                       class="font-medium transition {{ request('category') == 'Scale Figure' ? 'text-blue-600 font-bold' : 'text-gray-700 hover:text-blue-600' }}">
                        Scale Figure
                    </a>

                    <a href="{{ route('figures.index', ['category' => 'Prize Figure']) }}"
                       class="font-medium transition {{ request('category') == 'Prize Figure' ? 'text-blue-600 font-bold' : 'text-gray-700 hover:text-blue-600' }}">
                        Prize Figure
                    </a>

                    <a href="{{ route('transactions.index') }}"
                       class="font-medium transition {{ request()->routeIs('transactions.*') ? 'text-blue-600 font-bold' : 'text-gray-700 hover:text-blue-600' }}">
                        Pesanan Saya
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Alerts -->
    @if(session('success'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 mt-16 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <h3 class="font-bold mb-4">Tentang Arterielle</h3>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li><a href="#" class="hover:text-blue-400">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-blue-400">Karir</a></li>
                        <li><a href="#" class="hover:text-blue-400">Blog</a></li>
                        <li><a href="#" class="hover:text-blue-400">Press</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div>
                    <h3 class="font-bold mb-4">Layanan Pelanggan</h3>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li><a href="#" class="hover:text-blue-400">Pusat Bantuan</a></li>
                        <li><a href="#" class="hover:text-blue-400">Cara Pembelian</a></li>
                        <li><a href="#" class="hover:text-blue-400">Pengiriman</a></li>
                        <li><a href="#" class="hover:text-blue-400">Pengembalian Barang</a></li>
                    </ul>
                </div>

                <!-- Payment -->
                <div>
                    <h3 class="font-bold mb-4">Pembayaran</h3>
                    <div class="grid grid-cols-3 gap-2">
                        <div class="border border-gray-700 rounded p-2 text-center text-xs font-semibold">BCA</div>
                        <div class="border border-gray-700 rounded p-2 text-center text-xs font-semibold">BNI</div>
                        <div class="border border-gray-700 rounded p-2 text-center text-xs font-semibold">OVO</div>
                        <div class="border border-gray-700 rounded p-2 text-center text-xs font-semibold">GOPAY</div>
                        <div class="border border-gray-700 rounded p-2 text-center text-xs font-semibold">DANA</div>
                        <div class="border border-gray-700 rounded p-2 text-center text-xs font-semibold">COD</div>
                    </div>
                </div>

                <!-- Follow Us -->
                <div>
                    <h3 class="font-bold mb-4">Ikuti Kami</h3>
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-6 text-center text-sm text-gray-400">
                <p>&copy; 2025 Arterielle Store. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>
</body>
</html>
