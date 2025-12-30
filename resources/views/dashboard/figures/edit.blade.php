@extends('layouts.app')

@section('title', 'Edit Figure - Arterielle Store')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('figures.index') }}"
               class="inline-flex items-center text-orange-600 hover:text-orange-700 font-semibold">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Daftar Figure
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">
                Edit Figure
            </h1>

            <!-- Preview Image -->
            @if($figure->image)
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Gambar Saat Ini</label>
                <img src="{{ asset('storage/' . $figure->image) }}"
                     alt="{{ $figure->name }}"
                     class="w-48 h-48 object-cover rounded-lg shadow-md">
            </div>
            @endif

            <form action="{{ route('figures.update', $figure) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Nama Figure *</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $figure->name) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 @error('name') border-red-500 @enderror"
                           required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Deskripsi *</label>
                    <textarea name="description"
                              rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 @error('description') border-red-500 @enderror"
                              required>{{ old('description', $figure->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price & Stock -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Harga (Rp) *</label>
                        <input type="number"
                               name="price"
                               value="{{ old('price', $figure->price) }}"
                               step="0.01"
                               min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 @error('price') border-red-500 @enderror"
                               required>
                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Stok *</label>
                        <input type="number"
                               name="stock"
                               value="{{ old('stock', $figure->stock) }}"
                               min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 @error('stock') border-red-500 @enderror"
                               required>
                        @error('stock')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Series & Manufacturer -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Series</label>
                        <input type="text"
                               name="series"
                               value="{{ old('series', $figure->series) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Manufacturer</label>
                        <input type="text"
                               name="manufacturer"
                               value="{{ old('manufacturer', $figure->manufacturer) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>
                </div>

                <!-- Category -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Kategori *</label>
                    <select name="category"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 @error('category') border-red-500 @enderror"
                            required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $key => $value)
                        <option value="{{ $key }}" {{ old('category', $figure->category) == $key ? 'selected' : '' }}>
                            {{ $value }}
                        </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Image -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Ganti Gambar (Opsional)
                    </label>
                    <input type="file"
                           name="image"
                           accept="image/*"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 @error('image') border-red-500 @enderror">
                    <p class="text-sm text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar</p>
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex gap-4">
                    <button type="submit"
                            class="flex-1 bg-gradient-to-r from-orange-500 to-red-500 text-white py-3 rounded-lg font-semibold hover:shadow-lg transition">
                        Update Figure
                    </button>
                    <a href="{{ route('figures.index') }}"
                       class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold text-center hover:bg-gray-300 transition">
                        Batal
                    </a>
                </div>
            </form>

            <!-- Additional Info -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-sm text-blue-800 font-semibold mb-2">Informasi Figure</p>
                <ul class="text-sm text-blue-700 space-y-1">
                    <li>• UUID: <code class="bg-blue-100 px-2 py-0.5 rounded">{{ $figure->uuid }}</code></li>
                    <li>• Slug: <code class="bg-blue-100 px-2 py-0.5 rounded">{{ $figure->slug }}</code></li>
                    <li>• Dibuat: {{ $figure->created_at->format('d M Y, H:i') }}</li>
                    <li>• Update Terakhir: {{ $figure->updated_at->format('d M Y, H:i') }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
