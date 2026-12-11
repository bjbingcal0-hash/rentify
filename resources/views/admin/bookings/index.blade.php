@extends('layouts.admin')
@section('title','Bookings')
@section('content')
<div class="flex items-center justify-between"><h1 class="font-display text-4xl text-asphalt">Bookings</h1>
  <a href="{{ route('admin.export','bookings') }}" class="bg-white border border-concrete px-4 py-2 rounded text-sm font-semibold">Export to Excel (CSV)</a></div>
<form method="get" class="mt-4 flex flex-wrap gap-3">
  <input name="q" value="{{ request('q') }}" placeholder="Reference, name, or email" class="border border-concrete rounded px-3 py-2 text-sm w-64 bg-white">
  <select name="status" class="border border-concrete rounded px-3 py-2 text-sm bg-white"><option value="">All statuses</option>
    @foreach(\App\Models\Booking::STATUSES as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
  <button class="bg-asphalt text-paint text-sm font-semibold px-4 rounded">Filter</button>
</form>
<div class="mt-4 bg-white border border-concrete rounded-md overflow-x-auto">
<table class="w-full text-sm">
  <thead class="text-left text-ink/60 border-b border-concrete"><tr><th class="p-3">Ref</th><th>Customer</th><th>Car</th><th>Dates</th><th>Total due</th><th>Balance</th><th>Status</th></tr></thead>
  <tbody class="divide-y divide-concrete">
  @forelse($bookings as $b)
    <tr class="align-top">
      <td class="p-3"><a href="{{ route('admin.bookings.show',$b) }}" class="font-semibold underline decoration-lane decoration-2 underline-offset-4">{{ $b->reference }}</a></td>
      <td>{{ $b->customer_name }}<br><span class="text-ink/60">{{ $b->customer_phone }}</span></td>
      <td>{{ $b->car->name }}<br><span class="text-ink/60">{{ $b->car->plate_number }}</span></td>
      <td>{{ $b->pickup_date->format('M j') }} to {{ $b->return_date->format('M j, Y') }}<br><span class="text-ink/60">{{ $b->days }} days</span></td>
      <td>₱{{ number_format($b->amount_due, 2) }}</td>
      <td class="{{ $b->balance > 0 && $b->status!=='cancelled' ? 'text-red-700 font-semibold' : '' }}">₱{{ number_format($b->balance, 2) }}</td>
      <td>@include('partials.status-badge',['s'=>$b->status])</td>
    </tr>
  @empty<tr><td colspan="7" class="p-8 text-center text-ink/60">No bookings match.</td></tr>@endforelse
  </tbody>
</table></div>
<div class="mt-4">{{ $bookings->links() }}</div>
@endsection
