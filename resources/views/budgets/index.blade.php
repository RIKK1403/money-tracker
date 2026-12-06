<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Target Anggaran Bulanan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md text-sm">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm border">
                <h3 class="font-semibold text-gray-800 mb-4">Atur Anggaran Kategori</h3>
                <form action="{{ route('budgets.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3">
                    @csrf
                    <select name="category_id" class="rounded-md border-gray-300 text-sm" required>
                        @foreach($expenseCategories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <input type="number" step="0.01" name="limit_amount" placeholder="Batas Anggaran (Rp)" class="rounded-md border-gray-300 text-sm" required>
                    <input type="number" name="month" min="1" max="12" value="{{ $month }}" class="rounded-md border-gray-300 text-sm" required>
                    <input type="number" name="year" min="2020" max="2100" value="{{ $year }}" class="rounded-md border-gray-300 text-sm" required>
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Simpan</button>
                </form>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border space-y-4">
                <h3 class="font-semibold text-gray-800">Progres Anggaran ({{ $month }}/{{ $year }})</h3>
                @forelse($budgets as $budget)
                    <div class="border rounded-md p-4 space-y-2">
                        <div class="flex justify-between items-center text-sm">
                            <span class="font-semibold text-gray-800">{{ $budget->category->name ?? '-' }}</span>
                            <div class="flex items-center gap-3">
                                <span>
                                    Rp {{ number_format($budget->spent, 0, ',', '.') }} / Rp {{ number_format($budget->limit_amount, 0, ',', '.') }} ({{ $budget->percentage }}%)
                                </span>
                                <form action="{{ route('budgets.destroy', $budget) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 text-xs hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="h-2.5 rounded-full {{ $budget->percentage >= 90 ? 'bg-red-600' : 'bg-blue-600' }}" style="width: {{ $budget->percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada target anggaran untuk periode ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>