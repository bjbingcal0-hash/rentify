<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Car, CarDocument, Expense, MaintenanceLog, Payment};

class DashboardController extends Controller
{
    public function __invoke()
    {
        $isAdmin = auth()->user()->isAdmin();
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $stats = [
            'cars' => Car::count(),
            'available' => Car::where('status', 'available')->count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'active' => Booking::where('status', 'active')->count(),
            'income' => $isAdmin ? Payment::net($monthStart, $monthEnd) : null,
        ];

        $upcoming = Booking::with('car')->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('pickup_date', '>=', today())->orderBy('pickup_date')->limit(8)->get();
        $overdue = Booking::with('car')->where('status', 'active')->whereDate('return_date', '<', today())->orderBy('return_date')->get();
        $returning = Booking::with('car')->where('status', 'active')->whereDate('return_date', '>=', today())->orderBy('return_date')->limit(8)->get();

        $statusCounts = Booking::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');
        $chart = ['status' => ['labels' => array_map('ucfirst', Booking::STATUSES),
            'data' => array_map(fn ($s) => (int) ($statusCounts[$s] ?? 0), Booking::STATUSES)]];

        if ($isAdmin) {
            $labels = $income = $costs = [];
            for ($i = 5; $i >= 0; $i--) {
                $m = now()->startOfMonth()->subMonths($i);
                $f = $m->toDateString(); $t = $m->copy()->endOfMonth()->toDateString();
                $labels[] = $m->format('M Y');
                $income[] = Payment::net($f, $t);
                $costs[] = (float) Expense::whereBetween('spent_on', [$f, $t])->sum('amount') + (float) MaintenanceLog::whereBetween('serviced_on', [$f, $t])->sum('cost');
            }
            $chart['money'] = compact('labels', 'income', 'costs');
        }

        return view('admin.dashboard', [
            'stats' => $stats, 'upcoming' => $upcoming, 'overdue' => $overdue, 'returning' => $returning, 'chart' => $chart,
            'docs' => CarDocument::attention(30)->take(8), 'maintenanceDue' => MaintenanceLog::dueSoon(14)->take(8), 'isAdmin' => $isAdmin,
        ]);
    }
}
