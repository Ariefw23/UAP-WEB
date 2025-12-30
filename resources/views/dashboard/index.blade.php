@extends('layouts.app')

@section('title', 'Dashboard - Arterielle Store')

@section('content')
<!-- Hero Banner -->
<div class="gradient-bg text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold mb-3">Selamat Datang, {{ auth('api')->user()->name ?? 'Admin' }}! 🎉</h1>
                <p class="text-xl text-blue-100 mb-6">Kelola toko anime figure kamu dengan mudah</p>
                <div class="flex space-x-4">
                    <a href="{{ route('figures.create') }}"
                       class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-50 transition">
                        + Tambah Figure Baru
                    </a>
                    <a href="{{ route('transactions.create') }}"
                       class="bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-800 transition">
                        Buat Pesanan
                    </a>
                </div>
            </div>
            <div class="hidden lg:block">
                <svg class="w-64 h-64 text-white opacity-20" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 mb-8">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow-marketplace p-5 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Total Produk</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ $totalFigures }}</h3>
                    <p class="text-xs text-green-600 mt-1">+2 hari ini</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-marketplace p-5 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Stok Tersedia</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ $totalStock }}</h3>
                    <p class="text-xs text-gray-500 mt-1">Total unit</p>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-marketplace p-5 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Total Pesanan</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ $totalTransactions }}</h3>
                    <p class="text-xs text-purple-600 mt-1">Selesai</p>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center">
                    <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-marketplace p-5 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Total Pendapatan</p>
                    <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalRevenue/1000, 0) }}rb</h3>
                    <p class="text-xs text-yellow-600 mt-1">+15% bulan ini</p>
                </div>
                <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center">
                    <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Orders -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-marketplace">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-800">Pesanan Terbaru</h2>
                    <a href="{{ route('transactions.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-semibold">
                        Lihat Semua →
                    </a>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($recentTransactions as $transaction)
                        <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg hover:border-blue-300 transition">
                            @if($transaction->figure->image)
                            <img src="{{ asset('storage/' . $transaction->figure->image) }}"
                                 alt="{{ $transaction->figure->name }}"
                                 class="w-16 h-16 object-cover rounded-lg">
                            @else
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-blue-200 rounded-lg flex items-center justify-center">
                                <span class="text-2xl">🎭</span>
                            </div>
                            @endif

                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 mb-1">{{ Str::limit($transaction->figure->name, 35) }}</p>
                                <div class="flex items-center space-x-3 text-sm text-gray-500">
                                    <span>{{ $transaction->user->name }}</span>
                                    <span>•</span>
                                    <span>{{ $transaction->quantity }}x</span>
                                    <span>•</span>
                                    <span>{{ $transaction->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <div class="text-right">
                                <p class="font-bold text-blue-600 mb-1">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
                                <span class="inline-block px-2 py-1 text-xs font-semibold rounded {{ $transaction->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $transaction->status === 'completed' ? 'Selesai' : 'Pending' }}
                                </span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12">
                            <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            <p class="text-gray-500">Belum ada pesanan</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div>
            <div class="bg-white rounded-lg shadow-marketplace mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-800">⚠️ Stok Menipis</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        @forelse($lowStockFigures as $figure)
                        <div class="flex items-center space-x-3 p-3 bg-red-50 rounded-lg border border-red-200">
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ Str::limit($figure->name, 25) }}</p>
                                <p class="text-xs text-gray-600">{{ $figure->series }}</p>
                            </div>
                            <div class="ml-auto">
                                <span class="inline-block px-3 py-1 rounded-full font-bold text-sm {{ $figure->stock <= 2 ? 'bg-red-500 text-white' : 'bg-yellow-500 text-white' }}">
                                    {{ $figure->stock }}
                                </span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-6">
                            <svg class="w-16 h-16 text-green-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-gray-500 text-sm">Semua stok aman!</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
