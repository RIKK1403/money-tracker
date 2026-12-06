<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Transaksi</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm border">
                <form action="{{ route('transactions.update', $transaction) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tipe Transaksi</label>
                        <select name="type" class="mt-1 w-full rounded-md border-gray-300" required>
                            <option value="expense" @selected(old('type', $transaction->type) === 'expense')>Pengeluaran (Expense)</option>
                            <option value="income" @selected(old('type', $transaction->type) === 'income')>Pemasukan (Income)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Dompet</label>
                        <select name="wallet_id" class="mt-1 w-full rounded-md border-gray-300" required>
                            @foreach($wallets as $wallet)
                                <option value="{{ $wallet->id }}" @selected(old('wallet_id', $transaction->wallet_id) == $wallet->id)>
                                    {{ $wallet->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select name="category_id" class="mt-1 w-full rounded-md border-gray-300" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $transaction->category_id) == $category->id)>
                                    {{ $category->name }} ({{ $category->type }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nominal (Rp)</label>
                        <input type="number" step="0.01" name="amount" value="{{ old('amount', $transaction->amount) }}" class="mt-1 w-full rounded-md border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                        <input type="date" name="transaction_date" value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}" class="mt-1 w-full rounded-md border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Catatan</label>
                        <input type="text" name="note" value="{{ old('note', $transaction->note) }}" class="mt-1 w-full rounded-md border-gray-300">
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('transactions.index') }}" class="px-4 py-2 border rounded-md text-sm">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>