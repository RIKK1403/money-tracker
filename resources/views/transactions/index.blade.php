<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Transaksi</h2>
            <div class="space-x-2">
                <a href="{{ route('transactions.export', request()->query()) }}" class="px-4 py-2 border border-gray-300 bg-white text-gray-700 rounded-md text-sm">
                    Export CSV
                </a>
                <a href="{{ route('transactions.create') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">
                    + Catat Transaksi
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md text-sm">{{ session('success') }}</div>
            @endif

            <form method="GET" action="{{ route('transactions.index') }}" class="bg-white p-4 rounded-lg shadow-sm border grid grid-cols-1 md:grid-cols-5 gap-3">
                <select name="type" class="rounded-md border-gray-300 text-sm">
                    <option value="">Semua Tipe</option>
                    <option value="income" @selected(request('type') === 'income')>Pemasukan</option>
                    <option value="expense" @selected(request('type') === 'expense')>Pengeluaran</option>
                </select>
                <select name="wallet_id" class="rounded-md border-gray-300 text-sm">
                    <option value="">Semua Dompet</option>
                    @foreach($wallets as $wallet)
                        <option value="{{ $wallet->id }}" @selected(request('wallet_id') == $wallet->id)>{{ $wallet->name }}</option>
                    @endforeach
                </select>
                <select name="category_id" class="rounded-md border-gray-300 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-md border-gray-300 text-sm">
                <div class="flex gap-2">
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full rounded-md border-gray-300 text-sm">
                    <button type="submit" class="px-3 py-2 bg-gray-800 text-white rounded-md text-sm">Filter</button>
                </div>
            </form>

            <div class="bg-white p-6 rounded-lg shadow-sm border overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b text-gray-500">
                        <tr>
                            <th class="py-2">Tanggal</th>
                            <th class="py-2">Tipe</th>
                            <th class="py-2">Kategori</th>
                            <th class="py-2">Dompet</th>
                            <th class="py-2">Catatan</th>
                            <th class="py-2 text-right">Nominal</th>
                            <th class="py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($transactions as $trx)
                            <tr>
                                <td class="py-3">{{ $trx->transaction_date->format('d/m/Y') }}</td>
                                <td class="py-3 capitalize">{{ $trx->type }}</td>
                                <td class="py-3">{{ $trx->category->name ?? '-' }}</td>
                                <td class="py-3">{{ $trx->wallet->name ?? '-' }}</td>
                                <td class="py-3 text-gray-500">{{ $trx->note ?? '-' }}</td>
                                <td class="py-3 text-right font-semibold {{ $trx->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $trx->type === 'income' ? '+' : '-' }}Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3 text-right space-x-2">
                                    <a href="{{ route('transactions.edit', $trx) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('transactions.destroy', $trx) }}" method="POST" class="inline" onsubmit="return confirm('Hapus transaksi ini? Saldo dompet akan disesuaikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-gray-500">Tidak ada data transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>