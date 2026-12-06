<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Dompet</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm border">
                <form action="{{ route('wallets.update', $wallet) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Dompet</label>
                        <input type="text" name="name" value="{{ old('name', $wallet->name) }}" class="mt-1 w-full rounded-md border-gray-300" required>
                        @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Saldo (Rp)</label>
                        <input type="number" step="0.01" name="balance" value="{{ old('balance', $wallet->balance) }}" class="mt-1 w-full rounded-md border-gray-300" required>
                        @error('balance') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('wallets.index') }}" class="px-4 py-2 border rounded-md text-sm">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>