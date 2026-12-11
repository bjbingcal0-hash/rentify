<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Booking};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $r)
    {
        $bookings = Booking::with(['car', 'payments'])
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('reference', 'like', "%$s%")
                ->orWhere('customer_name', 'like', "%$s%")->orWhere('customer_email', 'like', "%$s%")))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['car', 'customer', 'payments.user']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function update(Request $r, Booking $booking)
    {
        $data = $r->validate(['status' => ['required', Rule::in(Booking::STATUSES)]]);
        $old = $booking->status;
        $booking->update($data);
        ActivityLog::record('booking.status', "Booking {$booking->reference}: {$old} to {$data['status']}", $booking);
        return back()->with('ok', "Booking {$booking->reference} is now {$data['status']}.");
    }

    /** Hand the car over: record odometer, fuel and condition, mark the booking active. */
    public function checkout(Request $r, Booking $booking)
    {
        if ($booking->status !== 'confirmed') {
            return back()->withErrors(['status' => 'Confirm the booking before handing over the car.']);
        }
        $d = $r->validate([
            'pickup_odometer' => 'required|integer|min:0|max:2000000',
            'pickup_fuel' => ['required', Rule::in(Booking::FUEL_LEVELS)],
            'pickup_notes' => 'nullable|string|max:1000',
        ]);
        $booking->update($d + ['picked_up_at' => now(), 'status' => 'active']);
        ActivityLog::record('booking.checkout', "Checked out {$booking->reference} at {$d['pickup_odometer']} km", $booking);
        return back()->with('ok', 'Car handed over. Booking is now active.');
    }

    /** Take the car back: record return condition, add fees, mark the booking completed. */
    public function checkin(Request $r, Booking $booking)
    {
        if ($booking->status !== 'active') {
            return back()->withErrors(['status' => 'Only an active rental can be checked in.']);
        }
        $d = $r->validate([
            'return_odometer' => 'required|integer|min:'.($booking->pickup_odometer ?? 0).'|max:2000000',
            'return_fuel' => ['required', Rule::in(Booking::FUEL_LEVELS)],
            'return_notes' => 'nullable|string|max:1000',
            'damage_notes' => 'nullable|string|max:1000',
            'late_fee' => 'nullable|numeric|min:0|max:1000000',
            'damage_fee' => 'nullable|numeric|min:0|max:1000000',
            'other_fee' => 'nullable|numeric|min:0|max:1000000',
        ]);
        foreach (['late_fee', 'damage_fee', 'other_fee'] as $k) { $d[$k] = $d[$k] ?? 0; }
        $booking->update($d + ['returned_at' => now(), 'status' => 'completed']);
        ActivityLog::record('booking.checkin', "Checked in {$booking->reference} at {$d['return_odometer']} km", $booking);
        return back()->with('ok', 'Car returned. Booking completed. Record any payment due below.');
    }

    public function invoice(Booking $booking)
    {
        $booking->load(['car', 'customer', 'payments']);
        return view('admin.bookings.invoice', compact('booking'));
    }
}
