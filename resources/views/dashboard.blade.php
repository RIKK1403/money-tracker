<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Money Tracker</h2>
            <a href="{{ route('transactions.create') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">
                + Catat Transaksi
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-lg shadow-sm border">
                    <div class="text-sm text-gray-500">Total Saldo Semua Dompet</div>
                    <div class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalBalance, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border">
                    <div class="text-sm text-gray-500">Pemasukan Bulan Ini</div>
                    <div class="text-2xl font-bold text-green-600 mt-1">Rp {{ number_format($monthlyIncome, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border">
                    <div class="text-sm text-gray-500">Pengeluaran Bulan Ini</div>
                    <div class="text-2xl font-bold text-red-600 mt-1">Rp {{ number_format($monthlyExpense, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border">
                    <div class="text-sm text-gray-500">Selisih Bulan Ini</div>
                    <div class="text-2xl font-bold mt-1 {{ ($monthlyIncome - $monthlyExpense) >= 0 ? 'text-blue-600' : 'text-red-600' }}">
                        Rp {{ number_format($monthlyIncome - $monthlyExpense, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-5 rounded-lg shadow-sm border">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-800">Daftar Dompet</h3>
                        <a href="{{ route('wallets.index') }}" class="text-sm text-blue-600 hover:underline">Kelola</a>
                    </div>
                    <ul class="divide-y">
                        @forelse($wallets as $wallet)
                            <li class="py-2.5 flex justify-between items-center">
                                <span class="text-gray-700">{{ $wallet->name }}</span>
                                <span class="font-semibold text-gray-900">Rp {{ number_format($wallet->balance, 0, ',', '.') }}</span>
                            </li>
                        @empty
                            <li class="py-4 text-sm text-gray-500">Belum ada dompet. Buat dompet terlebih dahulu.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="md:col-span-2 bg-white p-5 rounded-lg shadow-sm border">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-800">Transaksi Terbaru</h3>
                        <a href="{{ route('transactions.index') }}" class="text-sm text-blue-600 hover:underline">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="border-b text-gray-500">
                                <tr>
                                    <th class="py-2">Tanggal</th>
                                    <th class="py-2">Kategori</th>
                                    <th class="py-2">Dompet</th>
                                    <th class="py-2">Catatan</th>
                                    <th class="py-2 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse($recentTransactions as $trx)
                                    <tr>
                                        <td class="py-2.5">{{ $trx->transaction_date->format('d/m/Y') }}</td>
                                        <td class="py-2.5">{{ $trx->category->name ?? '-' }}</td>
                                        <td class="py-2.5">{{ $trx->wallet->name ?? '-' }}</td>
                                        <td class="py-2.5 text-gray-500">{{ $trx->note ?? '-' }}</td>
                                        <td class="py-2.5 text-right font-semibold {{ $trx->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $trx->type === 'income' ? '+' : '-' }}Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4 text-center text-gray-500">Belum ada transaksi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>