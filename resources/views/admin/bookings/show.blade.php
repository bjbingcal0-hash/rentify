@extends('layouts.admin')
@section('title','Booking '.$booking->reference)
@section('content')
@php $b = $booking; $in='border border-concrete rounded px-3 py-2 bg-white w-full text-sm'; $isAdmin = auth()->user()->isAdmin(); @endphp
<div class="flex flex-wrap items-center justify-between gap-3">
  <h1 class="font-display text-4xl text-asphalt">Booking {{ $b->reference }} @include('partials.status-badge',['s'=>$b->status])</h1>
  <div class="flex gap-3 text-sm font-semibold">
    <a target="_blank" href="{{ route('admin.bookings.invoice',$b) }}" class="bg-asphalt text-paint px-4 py-2 rounded">Invoice</a>
    <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2">Back to bookings</a>
  </div>
</div>

<div class="mt-6 grid lg:grid-cols-2 gap-6">
  {{-- LEFT: details and charges --}}
  <div class="space-y-6">
    <section class="bg-white border border-concrete rounded-md p-4 text-sm">
      <h2 class="font-display text-2xl">Rental</h2>
      <dl class="mt-2 grid grid-cols-3 gap-y-2">
        <dt class="text-ink/60">Customer</dt><dd class="col-span-2">@if($b->customer)<a class="underline decoration-lane decoration-2" href="{{ route('admin.customers.show',$b->customer) }}">{{ $b->customer_name }}</a>@else{{ $b->customer_name }}@endif @if($b->customer?->is_blocked)<b class="text-red-700">(blocked)</b>@endif<br>{{ $b->customer_phone }}, {{ $b->customer_email }}<br>License: {{ $b->license_number }}</dd>
        <dt class="text-ink/60">Car</dt><dd class="col-span-2">{{ $b->car->name }} ({{ $b->car->plate_number }})</dd>
        <dt class="text-ink/60">Dates</dt><dd class="col-span-2">{{ $b->pickup_date->format('D, M j, Y') }} to {{ $b->return_date->format('D, M j, Y') }} ({{ $b->days }} days)</dd>
        @if($b->notes)<dt class="text-ink/60">Customer notes</dt><dd class="col-span-2">{{ $b->notes }}</dd>@endif
        @if($b->picked_up_at)<dt class="text-ink/60">Picked up</dt><dd class="col-span-2">{{ $b->picked_up_at->format('M j, g:i A') }}, {{ number_format($b->pickup_odometer) }} km, fuel {{ $b->pickup_fuel }}@if($b->pickup_notes)<br>{{ $b->pickup_notes }}@endif</dd>@endif
        @if($b->returned_at)<dt class="text-ink/60">Returned</dt><dd class="col-span-2">{{ $b->returned_at->format('M j, g:i A') }}, {{ number_format($b->return_odometer) }} km ({{ number_format($b->return_odometer - $b->pickup_odometer) }} km driven), fuel {{ $b->return_fuel }}@if($b->return_notes)<br>{{ $b->return_notes }}@endif @if($b->damage_notes)<br><b class="text-red-700">Damage:</b> {{ $b->damage_notes }}@endif</dd>@endif
      </dl>
    </section>

    <section class="bg-white border border-concrete rounded-md p-4 text-sm">
      <h2 class="font-display text-2xl">Charges</h2>
      <table class="w-full mt-2">
        @php $lines = [['Rental ('.$b->days.' days)',$b->base_amount]];
          foreach(($b->extras ?? []) as $x) $lines[] = [$x['name'], $x['amount']];
          if ($b->discount_amount > 0) $lines[] = ['Discount'.($b->promo_code ? ' ('.$b->promo_code.')' : ''), -$b->discount_amount];
          foreach([['Late fee',$b->late_fee],['Damage fee',$b->damage_fee],['Other fees',$b->other_fee]] as $f) if ($f[1] > 0) $lines[] = $f; @endphp
        @foreach($lines as [$l,$a])<tr><td class="py-1">{{ $l }}</td><td class="py-1 text-right">{{ $a < 0 ? '-' : '' }}₱{{ number_format(abs($a), 2) }}</td></tr>@endforeach
        <tr class="border-t border-concrete font-semibold"><td class="py-2">Total due</td><td class="py-2 text-right">₱{{ number_format($b->amount_due, 2) }}</td></tr>
        <tr><td>Paid</td><td class="text-right">₱{{ number_format($b->paid, 2) }}</td></tr>
        <tr class="font-semibold {{ $b->balance > 0 ? 'text-red-700' : 'text-green-700' }}"><td class="py-1">Balance</td><td class="text-right">₱{{ number_format($b->balance, 2) }}</td></tr>
        <tr class="text-ink/70"><td>Security deposit held</td><td class="text-right">₱{{ number_format($b->deposit_held, 2) }}</td></tr>
      </table>
    </section>

    <section class="bg-white border border-concrete rounded-md p-4 text-sm">
      <h2 class="font-display text-2xl">Payments</h2>
      <ul class="divide-y divide-concrete mt-2">
        @forelse($b->payments->sortByDesc('paid_on') as $p)
          <li class="py-2 flex justify-between gap-3"><span><b>{{ \App\Models\Payment::TYPES[$p->type] }}</b>, {{ $p->method }}@if($p->reference) ({{ $p->reference }})@endif<br><span class="text-ink/60">{{ $p->paid_on->format('M j, Y') }} by {{ $p->user?->name ?? 'system' }}@if($p->notes), {{ $p->notes }}@endif</span></span>
            <span class="text-right whitespace-nowrap">₱{{ number_format($p->amount, 2) }}
              @if($isAdmin)<form method="post" action="{{ route('admin.payments.destroy',$p) }}" onsubmit="return confirm('Delete this payment record?')">@csrf @method('DELETE')<button class="text-xs text-red-700 hover:underline">Delete</button></form>@endif</span></li>
        @empty<li class="py-3 text-ink/60">No payments yet.</li>@endforelse
      </ul>
      <form method="post" action="{{ route('admin.payments.store',$b) }}" class="mt-4 grid grid-cols-2 gap-3 border-t border-concrete pt-4">@csrf
        <label class="col-span-2 font-medium">Type<select name="type" class="{{ $in }}">@foreach(\App\Models\Payment::TYPES as $k=>$l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></label>
        <label class="font-medium">Amount (₱)<input type="number" step="0.01" min="0.01" name="amount" value="{{ $b->balance > 0 ? $b->balance : '' }}" required class="{{ $in }}"></label>
        <label class="font-medium">Method<select name="method" class="{{ $in }}">@foreach(\App\Models\Payment::METHODS as $m)<option>{{ $m }}</option>@endforeach</select></label>
        <label class="font-medium">Date<input type="date" name="paid_on" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required class="{{ $in }}"></label>
        <label class="font-medium">Reference no.<input name="reference" class="{{ $in }}" placeholder="GCash ref, receipt no."></label>
        <button class="col-span-2 bg-lane text-asphalt font-semibold py-2 rounded">Record payment</button>
      </form>
    </section>
  </div>

  {{-- RIGHT: workflow --}}
  <div class="space-y-6">
    <section class="bg-white border border-concrete rounded-md p-4 text-sm">
      <h2 class="font-display text-2xl">Status</h2>
      <form method="post" action="{{ route('admin.bookings.update',$b) }}" class="mt-2 flex gap-2">@csrf @method('PATCH')
        <select name="status" class="{{ $in }}">@foreach(\App\Models\Booking::STATUSES as $s)<option value="{{ $s }}" @selected($b->status===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
        <button class="bg-asphalt text-paint font-semibold px-4 rounded">Save</button>
      </form>
      <p class="mt-2 text-ink/60">Use Confirmed once you've agreed the booking. Check-out and check-in below set Active and Completed for you.</p>
    </section>

    @if($b->status === 'confirmed')
    <section class="bg-white border-2 border-lane rounded-md p-4 text-sm">
      <h2 class="font-display text-2xl">Check-out: hand over the car</h2>
      <form method="post" action="{{ route('admin.bookings.checkout',$b) }}" class="mt-2 grid grid-cols-2 gap-3">@csrf
        <label class="font-medium">Odometer (km)<input type="number" min="0" name="pickup_odometer" required class="{{ $in }}"></label>
        <label class="font-medium">Fuel level<select name="pickup_fuel" class="{{ $in }}">@foreach(\App\Models\Booking::FUEL_LEVELS as $f)<option>{{ $f }}</option>@endforeach</select></label>
        <label class="col-span-2 font-medium">Condition notes (existing scratches, dents, etc.)<textarea name="pickup_notes" rows="2" class="{{ $in }}"></textarea></label>
        <button class="col-span-2 bg-lane text-asphalt font-semibold py-2 rounded">Hand over car</button>
      </form>
    </section>
    @elseif($b->status === 'active')
    <section class="bg-white border-2 border-lane rounded-md p-4 text-sm">
      <h2 class="font-display text-2xl">Check-in: car returned</h2>
      @if($b->suggested_late_fee > 0)<p class="mt-1 text-red-700 font-semibold">Late by {{ $b->return_date->diffInDays(today()) }} day(s). Suggested late fee is filled in below. Edit or clear it if needed.</p>@endif
      <form method="post" action="{{ route('admin.bookings.checkin',$b) }}" class="mt-2 grid grid-cols-2 gap-3">@csrf
        <label class="font-medium">Odometer (km)<input type="number" min="{{ $b->pickup_odometer ?? 0 }}" name="return_odometer" required class="{{ $in }}"></label>
        <label class="font-medium">Fuel level<select name="return_fuel" class="{{ $in }}">@foreach(\App\Models\Booking::FUEL_LEVELS as $f)<option>{{ $f }}</option>@endforeach</select></label>
        <label class="font-medium">Late fee (₱)<input type="number" step="0.01" min="0" name="late_fee" value="{{ $b->suggested_late_fee ?: 0 }}" class="{{ $in }}"></label>
        <label class="font-medium">Damage fee (₱)<input type="number" step="0.01" min="0" name="damage_fee" value="0" class="{{ $in }}"></label>
        <label class="font-medium">Other fees (₱) e.g. fuel, cleaning<input type="number" step="0.01" min="0" name="other_fee" value="0" class="{{ $in }}"></label>
        <label class="col-span-2 font-medium">Damage found<textarea name="damage_notes" rows="2" class="{{ $in }}"></textarea></label>
        <label class="col-span-2 font-medium">Return notes<textarea name="return_notes" rows="2" class="{{ $in }}"></textarea></label>
        <button class="col-span-2 bg-lane text-asphalt font-semibold py-2 rounded">Complete return</button>
      </form>
    </section>
    @endif
  </div>
</div>
@endsection
