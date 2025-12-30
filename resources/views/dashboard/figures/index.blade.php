@extends('layouts.app')

@section('title', 'All Figures - Arterielle Store')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div>
                <h1 class="text-4xl font-bold text-gray-800 mb-2">
                    @if(isset($selectedCategory) && $selectedCategory)
                        {{ $selectedCategory }}
                    @else
                        Semua Figure
                    @endif
                </h1>
                <p class="text-gray-600">
                    @if(isset($selectedCategory) && $selectedCategory)
                        Temukan koleksi {{ $selectedCategory }} terbaik
                    @else
                        Discover our premium anime figure collection
                    @endif
                </p>
            </div>
            <a href="{{ route('figures.create') }}"
               class="mt-4 md:mt-0 bg-gradient-to-r from-orange-500 to-red-500 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Tambah Figure Baru</span>
            </a>
        </div>

        <!-- Category Filter Pills -->
        <div class="mb-6 flex items-center space-x-3 overflow-x-auto pb-2">
            <a href="{{ route('figures.index') }}"
               class="px-4 py-2 rounded-full font-semibold whitespace-nowrap transition {{ !request('category') ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Semua
            </a>
            <a href="{{ route('figures.index', ['category' => 'Nendoroid']) }}"
               class="px-4 py-2 rounded-full font-semibold whitespace-nowrap transition {{ request('category') == 'Nendoroid' ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Nendoroid
            </a>
            <a href="{{ route('figures.index', ['category' => 'Figma']) }}"
               class="px-4 py-2 rounded-full font-semibold whitespace-nowrap transition {{ request('category') == 'Figma' ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Figma
            </a>
            <a href="{{ route('figures.index', ['category' => 'Scale Figure']) }}"
               class="px-4 py-2 rounded-full font-semibold whitespace-nowrap transition {{ request('category') == 'Scale Figure' ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Scale Figure
            </a>
            <a href="{{ route('figures.index', ['category' => 'Prize Figure']) }}"
               class="px-4 py-2 rounded-full font-semibold whitespace-nowrap transition {{ request('category') == 'Prize Figure' ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Prize Figure
            </a>
            <a href="{{ route('figures.index', ['category' => 'Pop Up Parade']) }}"
               class="px-4 py-2 rounded-full font-semibold whitespace-nowrap transition {{ request('category') == 'Pop Up Parade' ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Pop Up Parade
            </a>
            <a href="{{ route('figures.index', ['category' => 'Plushie']) }}"
               class="px-4 py-2 rounded-full font-semibold whitespace-nowrap transition {{ request('category') == 'Plushie' ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Plushie
            </a>
        </div>

        <!-- Result Count -->
        <div class="mb-4">
            <p class="text-gray-600">Menampilkan <strong>{{ $figures->count() }}</strong> produk</p>
        </div>

        <!-- Figures Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @forelse($figures as $figure)
            <div class="bg-white rounded-lg shadow-marketplace overflow-hidden card-product">
                <!-- Image -->
                <div class="relative group">
                    @if($figure->image)
                    <img src="{{ asset('storage/' . $figure->image) }}"
                         alt="{{ $figure->name }}"
                         class="w-full h-56 object-cover">
                    @else
                    <div class="w-full h-56 bg-gradient-to-br from-orange-100 to-red-100 flex items-center justify-center">
                        <span class="text-5xl">🎭</span>
                    </div>
                    @endif

                    <!-- Badges -->
                    <div class="absolute top-2 left-2 flex flex-col gap-1">
                        @if($figure->stock <= 5)
                        <span class="badge-discount text-white text-xs font-bold px-2 py-1 rounded">
                            Stok Terbatas
                        </span>
                        @endif
                        @if($figure->created_at->diffInDays() < 7)
                        <span class="bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">
                            Baru
                        </span>
                        @endif
                    </div>

                    <!-- Category Badge -->
                    <div class="absolute top-2 right-2">
                        <span class="bg-white bg-opacity-90 text-orange-600 text-xs font-semibold px-2 py-1 rounded">
                            {{ $figure->category }}
                        </span>
                    </div>
                </div>

                <!-- Details -->
                <div class="p-3">
                    <h3 class="font-semibold text-gray-800 text-sm mb-1 line-clamp-2 h-10">{{ $figure->name }}</h3>

                    @if($figure->series)
                    <p class="text-xs text-gray-500 mb-2">{{ Str::limit($figure->series, 25) }}</p>
                    @endif

                    <div class="mb-3">
                        <span class="text-lg font-bold text-orange-600">Rp {{ number_format($figure->price, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center text-yellow-400">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                            <span class="text-xs text-gray-700 ml-1">4.8</span>
                        </div>
                        <span class="text-xs text-gray-500">Terjual 50+</span>
                    </div>

                    <!-- Actions -->
                    <div class="grid grid-cols-3 gap-1">
                        <a href="{{ route('figures.show', $figure) }}"
                           class="bg-blue-50 text-blue-600 text-center py-1.5 rounded text-xs hover:bg-blue-100 transition font-semibold">
                            Lihat
                        </a>
                        <a href="{{ route('figures.edit', $figure) }}"
                           class="bg-yellow-50 text-yellow-600 text-center py-1.5 rounded text-xs hover:bg-yellow-100 transition font-semibold">
                            Edit
                        </a>
                        <form action="{{ route('figures.destroy', $figure) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Hapus figure ini?')"
                                    class="w-full bg-red-50 text-red-600 py-1.5 rounded text-xs hover:bg-red-100 transition font-semibold">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-20">
                <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak ada figure ditemukan</h3>
                <p class="text-gray-500 mb-6">
                    @if(isset($selectedCategory) && $selectedCategory)
                        Belum ada figure dengan kategori {{ $selectedCategory }}
                    @else
                        Mulai tambahkan figure ke koleksi
                    @endif
                </p>
                <a href="{{ route('figures.create') }}"
                   class="inline-block bg-gradient-to-r from-orange-500 to-red-500 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition">
                    Tambah Figure Pertama
                </a>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
