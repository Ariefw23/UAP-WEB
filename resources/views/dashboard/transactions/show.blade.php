@extends('layouts.app')

@section('title', 'Transaction Detail - Arterielle Store')

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('transactions.index') }}"
               class="inline-flex items-center text-purple-600 hover:text-purple-700 font-semibold">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Transactions
            </a>
        </div>

        <!-- Transaction Card -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="gradient-bg p-6 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">Transaction Details</h1>
                        <p class="text-purple-100">Order ID: {{ Str::limit($transaction->uuid, 13) }}</p>
                    </div>
                    <span class="px-4 py-2 rounded-full font-semibold {{ $transaction->status === 'completed' ? 'bg-green-500' : 'bg-yellow-500' }}">
                        {{ ucfirst($transaction->status) }}
                    </span>
                </div>
            </div>

            <div class="p-8">
                <!-- Order Information -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Order Information</h2>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Transaction ID</p>
                            <p class="font-mono text-sm text-gray-800">{{ $transaction->uuid }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Order Date</p>
                            <p class="font-semibold text-gray-800">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Customer Information</h2>
                    <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-6 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                                {{ strtoupper(substr($transaction->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 text-lg">{{ $transaction->user->name }}</p>
                                <p class="text-gray-600">{{ $transaction->user->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Information -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Product Details</h2>
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <div class="flex items-center p-6">
                            @if($transaction->figure->image)
                            <img src="{{ asset('storage/' . $transaction->figure->image) }}"
                                 alt="{{ $transaction->figure->name }}"
                                 class="w-32 h-32 object-cover rounded-lg">
                            @else
                            <div class="w-32 h-32 bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg flex items-center justify-center">
                                <span class="text-4xl">🎭</span>
                            </div>
                            @endif

                            <div class="ml-6 flex-1">
                                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $transaction->figure->name }}</h3>
                                @if($transaction->figure->series)
                                <p class="text-sm text-purple-600 font-semibold mb-2">{{ $transaction->figure->series }}</p>
                                @endif
                                <p class="text-gray-600 mb-3">{{ Str::limit($transaction->figure->description, 150) }}</p>

                                <div class="flex items-center space-x-6">
                                    <div>
                                        <p class="text-sm text-gray-600">Unit Price</p>
                                        <p class="text-lg font-bold text-gray-800">Rp {{ number_format($transaction->figure->price, 0, ',', '.') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Quantity</p>
                                        <p class="text-lg font-bold text-purple-600">{{ $transaction->quantity }}x</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Summary -->
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-lg mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Payment Summary</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700">Subtotal ({{ $transaction->quantity }}x)</span>
                            <span class="font-semibold text-gray-800">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700">Shipping</span>
                            <span class="font-semibold text-green-600">FREE</span>
                        </div>
                        <div class="border-t-2 border-green-200 pt-3 mt-3">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-gray-800">Total</span>
                                <span class="text-2xl font-bold text-green-600">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex gap-4">
                    <a href="{{ route('transactions.index') }}"
                       class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold text-center hover:bg-gray-300 transition">
                        Back to Transactions
                    </a>
                    <form action="{{ route('transactions.destroy', $transaction->uuid) }}"
                          method="POST"
                          class="flex-1"
                          onsubmit="return confirm('Are you sure you want to delete this transaction? Stock will be restored.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full bg-red-500 text-white py-3 rounded-lg font-semibold hover:bg-red-600 transition">
                            Delete Transaction
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Transaction Timeline -->
        <div class="mt-6 bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Transaction Timeline</h2>
            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Order Created</p>
                        <p class="text-sm text-gray-600">{{ $transaction->created_at->format('d M Y, H:i:s') }}</p>
                    </div>
                </div>
                @if($transaction->status === 'completed')
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Payment Completed</p>
                        <p class="text-sm text-gray-600">{{ $transaction->updated_at->format('d M Y, H:i:s') }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
