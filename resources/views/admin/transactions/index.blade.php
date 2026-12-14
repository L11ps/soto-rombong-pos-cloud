<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                
                <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gray-50/50">
                    
                    <div class="flex items-center gap-3">
                        <div class="bg-indigo-100 p-2 rounded-lg text-indigo-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Laporan Penjualan</h3>
                            <p class="text-sm text-gray-500">Soto Rombong Data Overview</p>
                        </div>
                    </div>
                    
                    <form method="GET" action="{{ route('admin.transactions.index') }}" class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                            </svg>
                        </div>

                        <select name="filter" id="filter" onchange="this.form.submit()" 
                            class="pl-10 pr-10 py-2.5 bg-white border border-gray-300 text-gray-700 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm hover:border-indigo-400 transition cursor-pointer font-medium">
                            <option value="latest" {{ request('filter') == 'latest' ? 'selected' : '' }}>📅 Tanggal Terbaru</option>
                            <option value="oldest" {{ request('filter') == 'oldest' ? 'selected' : '' }}>⏳ Tanggal Terlama</option>
                            <option value="price_high" {{ request('filter') == 'price_high' ? 'selected' : '' }}>💰 Total Termahal</option>
                            <option value="price_low" {{ request('filter') == 'price_low' ? 'selected' : '' }}>📉 Total Termurah</option>
                        </select>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-100 border-b">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-bold">Tanggal</th>
                                <th scope="col" class="px-6 py-4 font-bold">Kode Invoice</th>
                                <th scope="col" class="px-6 py-4 font-bold">Pelanggan</th>
                                <th scope="col" class="px-6 py-4 font-bold">Kasir</th>
                                <th scope="col" class="px-6 py-4 font-bold">Total</th>
                                <th scope="col" class="px-6 py-4 font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($transactions as $transaction)
                            <tr class="bg-white hover:bg-indigo-50/50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="bg-blue-100 text-blue-600 rounded-full p-1 mr-2">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                        {{ $transaction->created_at->format('d M Y') }}
                                        <span class="text-xs text-gray-400 ml-1">{{ $transaction->created_at->format('H:i') }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono font-medium text-gray-900">
                                    {{ $transaction->invoice_code }}
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $transaction->customer_name }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-gray-100 text-gray-600 py-1 px-3 rounded-full text-xs font-semibold">
                                        {{ $transaction->user->name ?? 'Kasir Dihapus' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-bold text-green-600 text-base">
                                    Rp {{ number_format($transaction->total_price) }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.transactions.show', $transaction->id) }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-md text-xs font-bold transition">
                                        Lihat
                                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <p class="text-gray-500 font-medium">Belum ada data transaksi.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>