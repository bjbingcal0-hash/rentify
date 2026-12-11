<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Car, Expense};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    public function index(Request $r)
    {
        $from = $r->query('from', now()->startOfMonth()->toDateString());
        $to = $r->query('to', now()->endOfMonth()->toDateString());
        $q = Expense::with('car')->whereBetween('spent_on', [$from, $to]);
        return view('admin.expenses.index', [
            'expenses' => (clone $q)->orderByDesc('spent_on')->paginate(20)->withQueryString(),
            'total' => (float) (clone $q)->sum('amount'), 'from' => $from, 'to' => $to,
            'cars' => Car::orderBy('make')->orderBy('model')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate(['category' => ['required', Rule::in(Expense::CATEGORIES)], 'description' => 'required|string|max:200',
            'amount' => 'required|numeric|min:0.01|max:10000000', 'spent_on' => 'required|date|before_or_equal:today', 'car_id' => 'nullable|exists:cars,id']);
        $e = Expense::create($d + ['user_id' => $r->user()->id]);
        ActivityLog::record('expense.added', "{$e->category}: {$e->description} ₱".number_format($e->amount, 2), $e);
        return back()->with('ok', 'Expense added.');
    }

    public function destroy(Expense $expense)
    {
        ActivityLog::record('expense.deleted', "Deleted expense {$expense->description} ₱".number_format($expense->amount, 2));
        $expense->delete();
        return back()->with('ok', 'Expense deleted.');
    }
}
