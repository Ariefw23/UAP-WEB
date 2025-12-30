@extends('layouts.app')

@section('title', $figure->name . ' - Toko Figure')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('figures.index') }}"
           class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-semibold">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Figures
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="md:flex">
            <!-- Image -->
            <div class="md:w-1/2">
                @if($figure->image)
                <img src="{{ asset('storage/' . $figure->image) }}"
                     alt="{{ $figure->name }}"
                     class="w-full h-96 object-cover">
                @else
                <div class="w-full h-96 bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                    <span class="text-8xl">🎭</span>
                </div>
                @endif
            </div>

            <!-- Details -->
            <div class="md:w-1/2 p-8">
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $figure->name }}</h1>
                    @if($figure->series)
                    <p class="text-indigo-600 font-semibold">📺 {{ $figure->series }}</p>
                    @endif
                </div>

                <div class="mb-6">
                    <h3 class="text-sm text-gray-600 font-semibold mb-2">Description</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $figure->description }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Price</p>
                        <p class="text-2xl font-bold text-indigo-600">
                            Rp {{ number_format($figure->price, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Stock</p>
                        <p class="text-2xl font-bold {{ $figure->stock > 5 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $figure->stock }} pcs
                        </p>
                    </div>
                </div>

                @if($figure->manufacturer)
                <div class="mb-6">
                    <p class="text-sm text-gray-600">Manufacturer</p>
                    <p class="text-lg font-semibold text-gray-800">🏭 {{ $figure->manufacturer }}</p>
                </div>
                @endif

                <div class="border-t pt-6 mb-6">
                    <p class="text-xs text-gray-500 mb-1">UUID</p>
                    <code class="text-sm bg-gray-100 px-3 py-1 rounded block mb-3">{{ $figure->uuid }}</code>

                    <p class="text-xs text-gray-500 mb-1">Slug</p>
                    <code class="text-sm bg-gray-100 px-3 py-1 rounded block">{{ $figure->slug }}</code>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <a href="{{ route('figures.edit', $figure) }}"
                       class="flex-1 bg-yellow-500 text-white text-center py-3 rounded-lg font-semibold hover:bg-yellow-600 transition">
                        Edit Figure
                    </a>
                    <form action="{{ route('figures.destroy', $figure) }}"
                          method="POST"
                          class="flex-1"
                          onsubmit="return confirm('Are you sure you want to delete this figure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full bg-red-500 text-white py-3 rounded-lg font-semibold hover:bg-red-600 transition">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Transaction History -->
        @if($figure->transactions->count() > 0)
        <div class="border-t p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Transaction History</h2>
            <div class="space-y-3">
                @foreach($figure->transactions as $transaction)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $transaction->user->name }}</p>
                        <p class="text-sm text-gray-600">
                            {{ $transaction->quantity }}x • {{ $transaction->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">
                            Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                        </p>
                        <span class="text-xs px-2 py-1 rounded-full {{ $transaction->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Timestamps -->
    <div class="mt-4 text-center text-sm text-gray-500">
        Created: {{ $figure->created_at->format('d M Y, H:i') }} •
        Updated: {{ $figure->updated_at->format('d M Y, H:i') }}
    </div>
</div>
@endsection
