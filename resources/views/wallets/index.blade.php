<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dompet Saya</h2>
            <a href="{{ route('wallets.create') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">+ Tambah Dompet</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md text-sm">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm border">
                <table class="w-full text-sm text-left">
                    <thead class="border-b text-gray-500">
                        <tr>
                            <th class="py-2">Nama Dompet</th>
                            <th class="py-2">Saldo Saat Ini</th>
                            <th class="py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($wallets as $wallet)
                            <tr>
                                <td class="py-3 font-medium">{{ $wallet->name }}</td>
                                <td class="py-3">Rp {{ number_format($wallet->balance, 0, ',', '.') }}</td>
                                <td class="py-3 text-right space-x-2">
                                    <a href="{{ route('wallets.edit', $wallet) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('wallets.destroy', $wallet) }}" method="POST" class="inline" onsubmit="return confirm('Hapus dompet ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-4 text-center text-gray-500">Belum ada dompet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>