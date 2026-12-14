<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Overview') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-gray-500 text-sm font-medium">Pendapatan Hari Ini</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($pendapatanHariIni) }}</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 text-sm font-medium">Transaksi Hari Ini</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">{{ $transaksiHariIni }} <span class="text-sm font-normal">Struk</span></div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="text-gray-500 text-sm font-medium">Total Menu</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">{{ $totalMenu }} <span class="text-sm font-normal">Item</span></div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500">
                    <div class="text-gray-500 text-sm font-medium">Total Kategori</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">{{ $totalKategori }} <span class="text-sm font-normal">Jenis</span></div>
                </div>
            </div>

            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                
                <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                    
                    <h3 class="text-lg font-bold text-gray-800">
                        Transaksi Terakhir
                    </h3>

                    <div class="flex items-center gap-3">
                        
                        <form method="GET" action="{{ route('dashboard') }}">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-2 pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                                </div>
                                
                                <select name="filter" onchange="this.form.submit()" 
                                    class="pl-8 pr-8 py-1.5 text-xs font-semibold bg-gray-50 border border-gray-200 rounded-md text-gray-600 focus:ring-indigo-500 focus:border-indigo-500 cursor-pointer hover:bg-gray-100 transition">
                                    <option value="latest" {{ request('filter') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                                    <option value="oldest" {{ request('filter') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                                    <option value="price_high" {{ request('filter') == 'price_high' ? 'selected' : '' }}>Termahal</option>
                                    <option value="price_low" {{ request('filter') == 'price_low' ? 'selected' : '' }}>Termurah</option>
                                </select>
                            </div>
                        </form>

                        <a href="{{ route('admin.transactions.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900 font-medium">
                            Lihat Semua &rarr;
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3">Invoice</th>
                                <th scope="col" class="px-6 py-3">Pelanggan</th>
                                <th scope="col" class="px-6 py-3">Total</th>
                                <th scope="col" class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($transaksiTerbaru as $trx)
                            <tr class="bg-white hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $trx->invoice_code }}
                                    <div class="text-xs text-gray-400 font-normal">
                                        {{ $trx->created_at->format('d M Y H:i') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $trx->customer_name }}
                                </td>
                                <td class="px-6 py-4 font-bold text-green-600">
                                    Rp {{ number_format($trx->total_price) }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded border border-green-200">
                                        Lunas
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-400">
                                    Belum ada transaksi.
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