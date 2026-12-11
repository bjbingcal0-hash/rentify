<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Car, Expense, MaintenanceLog, Payment};
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __invoke(Request $r)
    {
        $from = $r->query('from', now()->startOfMonth()->toDateString());
        $to = $r->query('to', now()->endOfMonth()->toDateString());

        $income = Payment::net($from, $to);
        $expenseTotal = (float) Expense::whereBetween('spent_on', [$from, $to])->sum('amount');
        $maintTotal = (float) MaintenanceLog::whereBetween('serviced_on', [$from, $to])->sum('cost');

        $revByCar = Payment::join('bookings', 'payments.booking_id', '=', 'bookings.id')->whereBetween('payments.paid_on', [$from, $to])
            ->selectRaw("bookings.car_id as car_id, SUM(CASE WHEN payments.type='payment' THEN payments.amount WHEN payments.type='refund' THEN -payments.amount ELSE 0 END) as rev")
            ->groupBy('bookings.car_id')->pluck('rev', 'car_id');
        $expByCar = Expense::whereNotNull('car_id')->whereBetween('spent_on', [$from, $to])->selectRaw('car_id, SUM(amount) as s')->groupBy('car_id')->pluck('s', 'car_id');
        $maintByCar = MaintenanceLog::whereBetween('serviced_on', [$from, $to])->selectRaw('car_id, SUM(cost) as s')->groupBy('car_id')->pluck('s', 'car_id');
        $tripsByCar = Booking::whereIn('status', ['confirmed', 'active', 'completed'])->whereBetween('pickup_date', [$from, $to])
            ->selectRaw('car_id, COUNT(*) as c')->groupBy('car_id')->pluck('c', 'car_id');

        $rows = Car::orderBy('make')->orderBy('model')->get()->map(function ($c) use ($revByCar, $expByCar, $maintByCar, $tripsByCar) {
            $rev = (float) ($revByCar[$c->id] ?? 0); $cost = (float) ($expByCar[$c->id] ?? 0) + (float) ($maintByCar[$c->id] ?? 0);
            return ['car' => $c, 'trips' => (int) ($tripsByCar[$c->id] ?? 0), 'revenue' => $rev, 'cost' => $cost, 'profit' => $rev - $cost];
        })->filter(fn ($x) => $x['trips'] || $x['revenue'] || $x['cost'])->sortByDesc('profit')->values();

        return view('admin.reports', [
            'from' => $from, 'to' => $to, 'income' => $income, 'expenseTotal' => $expenseTotal, 'maintTotal' => $maintTotal,
            'profit' => $income - $expenseTotal - $maintTotal, 'rows' => $rows,
            'byCategory' => Expense::whereBetween('spent_on', [$from, $to])->selectRaw('category, SUM(amount) as s')->groupBy('category')->orderByDesc('s')->get(),
            'depositsHeld' => (float) Payment::where('type', 'deposit')->sum('amount') - (float) Payment::where('type', 'deposit_refund')->sum('amount'),
        ]);
    }
}
