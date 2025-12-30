@extends('layouts.app')

@section('title', 'Buat Pesanan Baru - Arterielle Store')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('transactions.index') }}"
               class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Daftar Transaksi
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    Buat Pesanan Baru
                </h1>
                <p class="text-gray-600">Pesanan akan dibuat atas nama: <strong>{{ session('user_name', 'User') }}</strong></p>
            </div>

            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf

                <!-- Figure Selection -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Pilih Figure *</label>
                    <select name="figure_id"
                            id="figure-select"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('figure_id') border-red-500 @enderror"
                            required>
                        <option value="">-- Pilih Figure --</option>
                        @foreach($figures as $figure)
                        <option value="{{ $figure->id }}"
                                data-price="{{ $figure->price }}"
                                data-stock="{{ $figure->stock }}"
                                data-name="{{ $figure->name }}"
                                data-category="{{ $figure->category }}"
                                data-image="{{ $figure->image ? asset('storage/' . $figure->image) : '' }}"
                                {{ old('figure_id') == $figure->id ? 'selected' : '' }}>
                            {{ $figure->name }} - Rp {{ number_format($figure->price, 0, ',', '.') }} (Stok: {{ $figure->stock }})
                        </option>
                        @endforeach
                    </select>
                    @error('figure_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Preview Figure -->
                <div id="figure-preview" class="mb-6 hidden">
                    <div class="border border-blue-200 rounded-lg p-4 flex items-center space-x-4 bg-blue-50">
                        <img id="preview-image" src="" alt="" class="w-20 h-20 object-cover rounded-lg shadow-md">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800 mb-1" id="preview-name"></p>
                            <div class="flex items-center space-x-3 text-sm">
                                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded font-semibold" id="preview-category"></span>
                                <span class="text-gray-600">Stok: <span id="available-stock" class="font-semibold text-green-600">-</span></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quantity -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Jumlah *</label>
                    <div class="flex items-center space-x-3">
                        <button type="button" id="qty-minus" class="w-10 h-10 bg-gray-200 hover:bg-gray-300 rounded-lg font-bold text-gray-700">
                            -
                        </button>
                        <input type="number"
                               name="quantity"
                               id="quantity"
                               value="{{ old('quantity', 1) }}"
                               min="1"
                               class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-center font-semibold @error('quantity') border-red-500 @enderror"
                               required>
                        <button type="button" id="qty-plus" class="w-10 h-10 bg-gray-200 hover:bg-gray-300 rounded-lg font-bold text-gray-700">
                            +
                        </button>
                    </div>
                    @error('quantity')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="stock-warning" class="text-sm text-red-600 mt-1 hidden font-semibold">⚠️ Jumlah melebihi stok tersedia!</p>
                </div>

                <!-- Price Preview -->
                <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-lg mb-6 border border-blue-200">
                    <h3 class="font-bold text-gray-800 mb-4">📋 Ringkasan Pesanan</h3>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700">Harga Satuan</span>
                            <span class="font-semibold text-gray-800" id="unit-price">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700">Jumlah</span>
                            <span class="font-semibold text-gray-800" id="quantity-display">0x</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700">Subtotal</span>
                            <span class="font-semibold text-gray-800" id="subtotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700">Ongkir</span>
                            <span class="font-semibold text-green-600">GRATIS 🎉</span>
                        </div>
                        <div class="border-t-2 border-blue-300 pt-3">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-gray-800">Total Pembayaran</span>
                                <span class="text-2xl font-bold text-blue-600" id="total-price">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="bg-gray-50 p-4 rounded-lg mb-6 border border-gray-200">
                    <p class="text-sm text-gray-600 mb-2">Pembeli:</p>
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white font-bold text-lg">
                            {{ strtoupper(substr(session('user_name', 'U'), 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ session('user_name', 'User') }}</p>
                            <p class="text-sm text-gray-600">{{ session('user_email', 'user@example.com') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex gap-4">
                    <button type="submit"
                            id="submit-btn"
                            disabled
                            class="flex-1 bg-gradient-to-r from-blue-500 to-blue-700 text-white py-3 rounded-lg font-semibold hover:shadow-lg transition disabled:opacity-50 disabled:cursor-not-allowed">
                        🛒 Buat Pesanan
                    </button>
                    <a href="{{ route('transactions.index') }}"
                       class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold text-center hover:bg-gray-300 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const figureSelect = document.getElementById('figure-select');
    const quantityInput = document.getElementById('quantity');
    const qtyMinus = document.getElementById('qty-minus');
    const qtyPlus = document.getElementById('qty-plus');
    const availableStock = document.getElementById('available-stock');
    const unitPrice = document.getElementById('unit-price');
    const quantityDisplay = document.getElementById('quantity-display');
    const subtotal = document.getElementById('subtotal');
    const totalPrice = document.getElementById('total-price');
    const submitBtn = document.getElementById('submit-btn');
    const figurePreview = document.getElementById('figure-preview');
    const previewImage = document.getElementById('preview-image');
    const previewName = document.getElementById('preview-name');
    const previewCategory = document.getElementById('preview-category');
    const stockWarning = document.getElementById('stock-warning');

    let maxStock = 0;

    function updatePrice() {
        const selectedOption = figureSelect.options[figureSelect.selectedIndex];
        const price = parseFloat(selectedOption.dataset.price) || 0;
        const stock = parseInt(selectedOption.dataset.stock) || 0;
        const quantity = parseInt(quantityInput.value) || 0;
        const name = selectedOption.dataset.name || '';
        const category = selectedOption.dataset.category || '';
        const image = selectedOption.dataset.image || '';

        maxStock = stock;

        // Update preview
        if (figureSelect.value && name) {
            figurePreview.classList.remove('hidden');
            previewName.textContent = name;
            previewCategory.textContent = category;
            if (image) {
                previewImage.src = image;
                previewImage.alt = name;
            } else {
                previewImage.src = 'https://via.placeholder.com/80?text=No+Image';
            }
        } else {
            figurePreview.classList.add('hidden');
        }

        // Update prices
        availableStock.textContent = stock;
        unitPrice.textContent = 'Rp ' + price.toLocaleString('id-ID');
        quantityDisplay.textContent = quantity + 'x';
        const total = price * quantity;
        subtotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
        totalPrice.textContent = 'Rp ' + total.toLocaleString('id-ID');

        // Set max quantity
        quantityInput.max = stock;

        // Enable/disable submit button
        if (figureSelect.value && quantity > 0 && quantity <= stock) {
            submitBtn.disabled = false;
            stockWarning.classList.add('hidden');
        } else {
            submitBtn.disabled = true;
            if (quantity > stock) {
                stockWarning.classList.remove('hidden');
            } else {
                stockWarning.classList.add('hidden');
            }
        }

        // Validation styling
        if (quantity > stock && stock > 0) {
            quantityInput.classList.add('border-red-500');
            availableStock.classList.remove('text-green-600');
            availableStock.classList.add('text-red-600');
        } else {
            quantityInput.classList.remove('border-red-500');
            availableStock.classList.remove('text-red-600');
            availableStock.classList.add('text-green-600');
        }
    }

    // Event listeners
    figureSelect.addEventListener('change', updatePrice);
    quantityInput.addEventListener('input', updatePrice);

    qtyMinus.addEventListener('click', () => {
        const currentVal = parseInt(quantityInput.value) || 1;
        if (currentVal > 1) {
            quantityInput.value = currentVal - 1;
            updatePrice();
        }
    });

    qtyPlus.addEventListener('click', () => {
        const currentVal = parseInt(quantityInput.value) || 0;
        if (currentVal < maxStock) {
            quantityInput.value = currentVal + 1;
            updatePrice();
        }
    });

    // Initial update
    updatePrice();
</script>
@endsection
