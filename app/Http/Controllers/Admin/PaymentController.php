<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Booking, Payment};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function store(Request $r, Booking $booking)
    {
        $d = $r->validate([
            'type' => ['required', Rule::in(array_keys(Payment::TYPES))],
            'amount' => 'required|numeric|min:0.01|max:10000000',
            'method' => ['required', Rule::in(Payment::METHODS)],
            'paid_on' => 'required|date|before_or_equal:today',
            'reference' => 'nullable|string|max:120', 'notes' => 'nullable|string|max:250',
        ]);
        $booking->load('payments');
        if ($d['type'] === 'deposit_refund' && $d['amount'] > $booking->deposit_held) {
            return back()->withInput()->withErrors(['amount' => 'Deposit returned cannot be more than the deposit held (₱'.number_format($booking->deposit_held, 2).').']);
        }
        if ($d['type'] === 'refund' && $d['amount'] > $booking->paid) {
            return back()->withInput()->withErrors(['amount' => 'Refund cannot be more than the amount paid (₱'.number_format($booking->paid, 2).').']);
        }
        $p = $booking->payments()->create($d + ['user_id' => $r->user()->id]);
        ActivityLog::record('payment.added', Payment::TYPES[$p->type]." ₱".number_format($p->amount, 2)." on {$booking->reference}", $p);
        return back()->with('ok', 'Payment recorded.');
    }

    public function destroy(Payment $payment)
    {
        ActivityLog::record('payment.deleted', "Deleted ".Payment::TYPES[$payment->type]." ₱".number_format($payment->amount, 2)." on booking #{$payment->booking_id}");
        $payment->delete();
        return back()->with('ok', 'Payment deleted.');
    }
}
