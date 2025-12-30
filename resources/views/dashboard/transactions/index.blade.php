@extends('layouts.app')

@section('title', 'Transactions - Arterielle Store')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div>
                <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-2">
                    Transaction History
                </h1>
                <p class="text-gray-600">View and manage all orders</p>
            </div>
            <a href="{{ route('transactions.create') }}"
               class="mt-4 md:mt-0 bg-gradient-to-r from-purple-500 to-pink-500 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>New Transaction</span>
            </a>
        </div>

        <!-- Transactions Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gradient-to-r from-purple-500 to-pink-500 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold">Order ID</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Figure</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Customer</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Qty</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Total</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Date</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($transactions as $transaction)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <code class="text-xs bg-gray-100 px-2 py-1 rounded">{{ Str::limit($transaction->uuid, 13) }}</code>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    @if($transaction->figure->image)
                                    <img src="{{ asset('storage/' . $transaction->figure->image) }}"
                                         alt="{{ $transaction->figure->name }}"
                                         class="w-12 h-12 object-cover rounded-lg">
                                    @else
                                    <div class="w-12 h-12 bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg flex items-center justify-center">
                                        <span class="text-xl">🎭</span>
                                    </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ Str::limit($transaction->figure->name, 25) }}</p>
                                        @if($transaction->figure->series)
                                        <p class="text-xs text-purple-600">{{ $transaction->figure->series }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800">{{ $transaction->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $transaction->user->email }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-purple-600">{{ $transaction->quantity }}x</span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-green-600">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full
                                    {{ $transaction->status === 'completed' ? 'bg-green-100 text-green-700' :
                                       ($transaction->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-700">{{ $transaction->created_at->format('d M Y') }}</p>
                                <p class="text-xs text-gray-500">{{ $transaction->created_at->format('H:i') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('transactions.show', $transaction->uuid) }}"
                                       class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                        View
                                    </a>
                                    <form action="{{ route('transactions.destroy', $transaction->uuid) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this transaction?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">
                                <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                <h3 class="text-xl font-semibold text-gray-600 mb-2">No transactions yet</h3>
                                <p class="text-gray-500 mb-6">Start creating transactions to see them here</p>
                                <a href="{{ route('transactions.create') }}"
                                   class="inline-block bg-gradient-to-r from-purple-500 to-pink-500 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition">
                                    Create First Transaction
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
