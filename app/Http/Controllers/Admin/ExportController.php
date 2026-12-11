<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Booking, Customer, Expense, MaintenanceLog, Payment};
use Illuminate\Http\Request;

/** CSV exports (open in Excel). Payments and expenses are admin-only. */
class ExportController extends Controller
{
    public function __invoke(Request $r, string $type)
    {
        abort_unless(in_array($type, ['bookings', 'customers', 'payments', 'expenses', 'maintenance']), 404);
        if (in_array($type, ['payments', 'expenses'])) abort_unless($r->user()->isAdmin(), 403);

        $from = $r->query('from'); $to = $r->query('to');
        [$headers, $rows] = match ($type) {
            'bookings' => [
                ['Reference','Status','Customer','Email','Phone','License','Car','Plate','Pickup','Return','Days','Base','Extras','Discount','Promo','Total','Late fee','Damage fee','Other fee','Paid','Balance'],
                Booking::with(['car', 'payments'])->when($from, fn ($q) => $q->whereDate('pickup_date', '>=', $from))->when($to, fn ($q) => $q->whereDate('pickup_date', '<=', $to))
                    ->orderByDesc('id')->get()->map(fn ($b) => [$b->reference, $b->status, $b->customer_name, $b->customer_email, $b->customer_phone, $b->license_number,
                        $b->car->name, $b->car->plate_number, $b->pickup_date->toDateString(), $b->return_date->toDateString(), $b->days, $b->base_amount, $b->extras_amount,
                        $b->discount_amount, $b->promo_code, $b->total, $b->late_fee, $b->damage_fee, $b->other_fee, $b->paid, $b->balance]),
            ],
            'customers' => [
                ['Name','Email','Phone','License','Blocked','Bookings','Notes'],
                Customer::withCount('bookings')->orderBy('name')->get()->map(fn ($c) => [$c->name, $c->email, $c->phone, $c->license_number, $c->is_blocked ? 'Yes' : 'No', $c->bookings_count, $c->notes]),
            ],
            'payments' => [
                ['Date','Booking','Type','Amount','Method','Reference','Notes'],
                Payment::with('booking')->when($from, fn ($q) => $q->whereDate('paid_on', '>=', $from))->when($to, fn ($q) => $q->whereDate('paid_on', '<=', $to))
                    ->orderByDesc('paid_on')->get()->map(fn ($p) => [$p->paid_on->toDateString(), $p->booking->reference, Payment::TYPES[$p->type] ?? $p->type, $p->amount, $p->method, $p->reference, $p->notes]),
            ],
            'expenses' => [
                ['Date','Category','Description','Car','Amount'],
                Expense::with('car')->when($from, fn ($q) => $q->whereDate('spent_on', '>=', $from))->when($to, fn ($q) => $q->whereDate('spent_on', '<=', $to))
                    ->orderByDesc('spent_on')->get()->map(fn ($e) => [$e->spent_on->toDateString(), $e->category, $e->description, $e->car?->name, $e->amount]),
            ],
            'maintenance' => [
                ['Date','Car','Plate','Type','Vendor','Cost','Odometer','Next due','Description'],
                MaintenanceLog::with('car')->orderByDesc('serviced_on')->get()->map(fn ($m) => [$m->serviced_on->toDateString(), $m->car->name, $m->car->plate_number, $m->type, $m->vendor, $m->cost, $m->odometer, $m->next_due_on?->toDateString(), $m->description]),
            ],
        };

        ActivityLog::record('export', "Exported {$type} to CSV");
        // Neutralise spreadsheet formulas in user-entered text (CSV injection).
        $safe = fn ($v) => is_string($v) && $v !== '' && str_contains('=+-@', $v[0]) ? "'".$v : $v;

        return response()->streamDownload(function () use ($headers, $rows, $safe) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows ₱ and accents correctly
            fputcsv($o, $headers, ',', '"', '\\');
            foreach ($rows as $row) fputcsv($o, array_map($safe, $row), ',', '"', '\\');
            fclose($o);
        }, "{$type}-".now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
