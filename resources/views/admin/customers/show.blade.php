@extends('layouts.admin')
@section('title',$customer->name)
@section('content')
@php $in='border border-concrete rounded px-3 py-2 bg-white w-full text-sm'; @endphp
<h1 class="font-display text-4xl text-asphalt">{{ $customer->name }} @if($customer->is_blocked)<span class="text-base align-middle bg-red-100 text-red-800 px-2 py-1 rounded">Blocked</span>@endif</h1>
<p class="text-sm text-ink/70">{{ $customer->email }}. {{ $bookings->count() }} booking(s), ₱{{ number_format($spent, 2) }} paid in total.</p>
<div class="mt-6 grid lg:grid-cols-3 gap-6">
  <form method="post" action="{{ route('admin.customers.update',$customer) }}" class="bg-white border border-concrete rounded-md p-4 space-y-3 text-sm h-fit">@csrf @method('PUT')
    <h2 class="font-display text-2xl">Details</h2>
    <label class="block font-medium">Name<input name="name" value="{{ old('name',$customer->name) }}" required class="{{ $in }}"></label>
    <label class="block font-medium">Phone<input name="phone" value="{{ old('phone',$customer->phone) }}" class="{{ $in }}"></label>
    <label class="block font-medium">License number<input name="license_number" value="{{ old('license_number',$customer->license_number) }}" class="{{ $in }}"></label>
    <label class="block font-medium">Staff notes<textarea name="notes" rows="3" class="{{ $in }}">{{ old('notes',$customer->notes) }}</textarea></label>
    <label class="flex items-start gap-2"><input type="checkbox" name="is_blocked" value="1" class="mt-1" @checked(old('is_blocked',$customer->is_blocked))><span><b>Block this customer</b><br><span class="text-ink/60">They won't be able to book online.</span></span></label>
    <button class="w-full bg-lane text-asphalt font-semibold py-2 rounded">Save customer</button>
  </form>
  <section class="lg:col-span-2 bg-white border border-concrete rounded-md overflow-x-auto">
    <h2 class="font-display text-2xl p-4 pb-0">Rental history</h2>
    <table class="w-full text-sm mt-2">
      <thead class="text-left text-ink/60 border-b border-concrete"><tr><th class="p-3">Ref</th><th>Car</th><th>Dates</th><th>Total</th><th>Balance</th><th>Status</th></tr></thead>
      <tbody class="divide-y divide-concrete">
      @forelse($bookings as $b)
        <tr><td class="p-3"><a href="{{ route('admin.bookings.show',$b) }}" class="font-semibold underline decoration-lane decoration-2">{{ $b->reference }}</a></td><td>{{ $b->car->name }}</td>
          <td>{{ $b->pickup_date->format('M j') }} to {{ $b->return_date->format('M j, Y') }}</td><td>₱{{ number_format($b->amount_due,2) }}</td>
          <td class="{{ $b->balance > 0 && $b->status!=='cancelled' ? 'text-red-700 font-semibold' : '' }}">₱{{ number_format($b->balance,2) }}</td><td>@include('partials.status-badge',['s'=>$b->status])</td></tr>
      @empty<tr><td colspan="6" class="p-6 text-center text-ink/60">No bookings.</td></tr>@endforelse
      </tbody>
    </table>
  </section>
</div>
@endsection
