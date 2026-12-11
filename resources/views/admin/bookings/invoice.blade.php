<!doctype html>
<html lang="en">
<head>@include('partials.head')<title>Invoice {{ $booking->reference }}</title>
<style>@media print { .no-print{display:none!important} body{background:#fff!important} }</style></head>
<body class="bg-concrete/40 text-ink font-sans">
@php $b = $booking; @endphp
<div class="max-w-3xl mx-auto my-8 bg-white p-8 border border-concrete">
  <div class="no-print mb-6 flex justify-end gap-3 text-sm font-semibold">
    <button onclick="window.print()" class="bg-lane text-asphalt px-4 py-2 rounded">Print or save as PDF</button>
    <a href="{{ route('admin.bookings.show',$b) }}" class="px-4 py-2">Back</a>
  </div>
  <div class="flex justify-between items-start">
    <div><h1 class="font-display text-4xl text-asphalt">{{ config('app.name') }}</h1><p class="text-sm text-ink/60">Car rental</p></div>
    <div class="text-right text-sm"><p class="font-display text-3xl">INVOICE</p><p>No. INV-{{ $b->reference }}</p><p>Date: {{ now()->format('M j, Y') }}</p></div>
  </div>
  <div class="lane-line my-6"></div>
  <div class="grid grid-cols-2 gap-6 text-sm">
    <div><p class="text-ink/60">Billed to</p><p class="font-semibold">{{ $b->customer_name }}</p><p>{{ $b->customer_email }}</p><p>{{ $b->customer_phone }}</p><p>License: {{ $b->license_number }}</p></div>
    <div><p class="text-ink/60">Vehicle</p><p class="font-semibold">{{ $b->car->name }}</p><p>Plate: {{ $b->car->plate_number }}</p><p>{{ $b->pickup_date->format('M j, Y') }} to {{ $b->return_date->format('M j, Y') }} ({{ $b->days }} days)</p></div>
  </div>
  <table class="w-full mt-8 text-sm">
    <thead><tr class="border-b-2 border-asphalt text-left"><th class="py-2">Description</th><th class="text-right">Amount</th></tr></thead>
    <tbody class="divide-y divide-concrete">
      <tr><td class="py-2">Car rental: {{ $b->days }} day(s) × ₱{{ number_format($b->car->daily_rate, 2) }}</td><td class="text-right">₱{{ number_format($b->base_amount, 2) }}</td></tr>
      @foreach(($b->extras ?? []) as $x)<tr><td class="py-2">{{ $x['name'] }}@if($x['per_day']) ({{ $b->days }} days × ₱{{ number_format($x['price'], 2) }})@endif</td><td class="text-right">₱{{ number_format($x['amount'], 2) }}</td></tr>@endforeach
      @if($b->discount_amount > 0)<tr><td class="py-2">Discount @if($b->promo_code)({{ $b->promo_code }})@endif</td><td class="text-right">-₱{{ number_format($b->discount_amount, 2) }}</td></tr>@endif
      @if($b->late_fee > 0)<tr><td class="py-2">Late return fee</td><td class="text-right">₱{{ number_format($b->late_fee, 2) }}</td></tr>@endif
      @if($b->damage_fee > 0)<tr><td class="py-2">Damage fee</td><td class="text-right">₱{{ number_format($b->damage_fee, 2) }}</td></tr>@endif
      @if($b->other_fee > 0)<tr><td class="py-2">Other charges</td><td class="text-right">₱{{ number_format($b->other_fee, 2) }}</td></tr>@endif
    </tbody>
    <tfoot>
      <tr class="border-t-2 border-asphalt font-semibold"><td class="py-2">Total</td><td class="text-right">₱{{ number_format($b->amount_due, 2) }}</td></tr>
      @foreach($b->payments->whereIn('type',['payment','refund'])->sortBy('paid_on') as $p)<tr class="text-ink/70"><td class="py-1">{{ $p->type==='refund' ? 'Refund' : 'Payment received' }} {{ $p->paid_on->format('M j, Y') }} ({{ $p->method }})</td><td class="text-right">{{ $p->type==='refund' ? '' : '-' }}₱{{ number_format($p->amount, 2) }}</td></tr>@endforeach
      <tr class="font-display text-2xl"><td class="pt-3">Balance due</td><td class="pt-3 text-right">₱{{ number_format($b->balance, 2) }}</td></tr>
    </tfoot>
  </table>
  @if($b->deposit_held > 0)<p class="mt-4 text-sm text-ink/70">Refundable security deposit held: ₱{{ number_format($b->deposit_held, 2) }} (not included in the total above).</p>@endif
  <p class="mt-10 text-xs text-ink/60">Thank you for renting with {{ config('app.name') }}.</p>
</div>
</body></html>
