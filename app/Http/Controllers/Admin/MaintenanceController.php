<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Car, MaintenanceLog};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaintenanceController extends Controller
{
    public function index(Request $r)
    {
        $logs = MaintenanceLog::with('car')->when($r->car_id, fn ($q, $c) => $q->where('car_id', $c))
            ->orderByDesc('serviced_on')->paginate(15)->withQueryString();
        return view('admin.maintenance.index', ['logs' => $logs, 'cars' => Car::orderBy('make')->orderBy('model')->get(), 'due' => MaintenanceLog::dueSoon(14)]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'car_id' => 'required|exists:cars,id', 'type' => ['required', Rule::in(MaintenanceLog::TYPES)],
            'description' => 'nullable|string|max:1000', 'vendor' => 'nullable|string|max:120',
            'cost' => 'required|numeric|min:0|max:10000000', 'odometer' => 'nullable|integer|min:0|max:2000000',
            'serviced_on' => 'required|date', 'next_due_on' => 'nullable|date|after_or_equal:serviced_on',
        ]);
        $log = MaintenanceLog::create($d);
        ActivityLog::record('maintenance.added', "{$log->type} for car #{$log->car_id} (₱".number_format($log->cost, 2).')', $log);
        return back()->with('ok', 'Service record added.');
    }

    public function destroy(MaintenanceLog $maintenance)
    {
        ActivityLog::record('maintenance.deleted', "Deleted {$maintenance->type} record for car #{$maintenance->car_id}");
        $maintenance->delete();
        return back()->with('ok', 'Service record deleted.');
    }
}
