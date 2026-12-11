<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Customer, Payment};
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $r)
    {
        $customers = Customer::withCount('bookings')
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")))
            ->when($r->boolean('blocked'), fn ($q) => $q->where('is_blocked', true))
            ->orderBy('name')->paginate(20)->withQueryString();
        return view('admin.customers.index', compact('customers'));
    }

    public function show(Customer $customer)
    {
        $bookings = $customer->bookings()->with(['car', 'payments'])->latest()->get();
        $spent = $bookings->sum(fn ($b) => $b->paid);
        return view('admin.customers.show', compact('customer', 'bookings', 'spent'));
    }

    public function update(Request $r, Customer $customer)
    {
        $d = $r->validate(['name' => 'required|string|max:120', 'phone' => 'nullable|string|max:40',
            'license_number' => 'nullable|string|max:60', 'notes' => 'nullable|string|max:2000']);
        $d['is_blocked'] = $r->boolean('is_blocked');
        $customer->update($d);
        ActivityLog::record('customer.updated', "Updated customer {$customer->name}".($d['is_blocked'] ? ' (blocked)' : ''), $customer);
        return back()->with('ok', 'Customer saved.');
    }
}
