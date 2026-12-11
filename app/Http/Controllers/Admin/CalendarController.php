<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Car};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CalendarController extends Controller
{
    public function __invoke(Request $r)
    {
        try { $month = Carbon::createFromFormat('!Y-m', (string) $r->query('month', now()->format('Y-m'))); } catch (\Throwable) { $month = null; }
        $month = $month ?: now()->startOfMonth();
        $start = $month->copy()->startOfMonth(); $end = $month->copy()->endOfMonth();

        $bookings = Booking::whereIn('status', ['pending', 'confirmed', 'active', 'completed'])
            ->whereDate('pickup_date', '<=', $end)->whereDate('return_date', '>=', $start)->get();

        $grid = [];
        foreach ($bookings as $b) {
            $from = $b->pickup_date->greaterThan($start) ? $b->pickup_date->copy() : $start->copy();
            $to = $b->return_date->lessThan($end) ? $b->return_date : $end;
            for ($d = $from; $d->lte($to); $d->addDay()) { $grid[$b->car_id][$d->day] = $b; }
        }

        return view('admin.calendar', [
            'cars' => Car::orderBy('make')->orderBy('model')->get(), 'grid' => $grid, 'month' => $start,
            'days' => $start->daysInMonth, 'prev' => $start->copy()->subMonth()->format('Y-m'), 'next' => $start->copy()->addMonth()->format('Y-m'),
        ]);
    }
}
