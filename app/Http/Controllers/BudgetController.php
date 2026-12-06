<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $now = Carbon::now();
        $month = (int) $request->get('month', $now->month);
        $year = (int) $request->get('year', $now->year);

        $expenseCategories = Category::where('type', 'expense')
            ->where(function ($q) use ($userId) {
                $q->whereNull('user_id')->orWhere('user_id', $userId);
            })
            ->orderBy('name')
            ->get();

        $budgets = Budget::with('category')
            ->where('user_id', $userId)
            ->where('month', $month)
            ->where('year', $year)
            ->get()
            ->map(function ($budget) use ($userId, $month, $year) {
                $spent = Transaction::where('user_id', $userId)
                    ->where('category_id', $budget->category_id)
                    ->where('type', 'expense')
                    ->whereMonth('transaction_date', $month)
                    ->whereYear('transaction_date', $year)
                    ->sum('amount');

                $budget->spent = $spent;
                $budget->percentage = $budget->limit_amount > 0
                    ? min(100, round(($spent / $budget->limit_amount) * 100, 1))
                    : 0;

                return $budget;
            });

        return view('budgets.index', compact('budgets', 'expenseCategories', 'month', 'year'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'limit_amount' => 'required|numeric|min:1',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
        ]);

        Budget::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'category_id' => $validated['category_id'],
                'month' => $validated['month'],
                'year' => $validated['year'],
            ],
            [
                'limit_amount' => $validated['limit_amount'],
            ]
        );

        return redirect()->route('budgets.index', [
            'month' => $validated['month'],
            'year' => $validated['year'],
        ])->with('success', 'Anggaran kategori berhasil disimpan.');
    }

    public function destroy(Request $request, Budget $budget)
    {
        abort_if($budget->user_id !== $request->user()->id, 403);

        $budget->delete();

        return redirect()->route('budgets.index')->with('success', 'Anggaran dihapus.');
    }
}