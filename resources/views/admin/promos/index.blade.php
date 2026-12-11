@extends('layouts.admin')
@section('title','Promo codes')
@section('content')
@php $in='border border-concrete rounded px-3 py-2 bg-white w-full text-sm'; @endphp
<div class="flex items-center justify-between"><h1 class="font-display text-4xl text-asphalt">Pricing: promo codes</h1>
  <a href="{{ route('admin.extras.index') }}" class="bg-white border border-concrete px-4 py-2 rounded text-sm font-semibold">Manage extras</a></div>
<form method="post" action="{{ route('admin.promos.store') }}" class="mt-6 bg-white border border-concrete rounded-md p-4 grid sm:grid-cols-6 gap-3 text-sm">@csrf
  <label class="font-medium">Code<input name="code" value="{{ old('code') }}" required placeholder="SUMMER10" class="{{ $in }} uppercase"></label>
  <label class="font-medium">Type<select name="type" class="{{ $in }}"><option value="percent">Percent off</option><option value="fixed">Fixed ₱ off</option></select></label>
  <label class="font-medium">Value<input type="number" step="0.01" min="0.01" name="value" value="{{ old('value') }}" required class="{{ $in }}"></label>
  <label class="font-medium">Valid from<input type="date" name="valid_from" value="{{ old('valid_from') }}" class="{{ $in }}"></label>
  <label class="font-medium">Valid until<input type="date" name="valid_until" value="{{ old('valid_until') }}" class="{{ $in }}"></label>
  <label class="font-medium">Max uses<input type="number" min="1" name="max_uses" value="{{ old('max_uses') }}" placeholder="No limit" class="{{ $in }}"></label>
  <button class="sm:col-span-6 bg-lane text-asphalt font-semibold py-2 rounded">Create promo code</button>
</form>
<p class="mt-2 text-xs text-ink/60">Discounts apply to the car rental amount only, not to extras.</p>
<div class="mt-4 bg-white border border-concrete rounded-md overflow-x-auto">
<table class="w-full text-sm">
  <thead class="text-left text-ink/60 border-b border-concrete"><tr><th class="p-3">Code</th><th>Discount</th><th>Valid</th><th>Used</th><th>Status</th><th></th></tr></thead>
  <tbody class="divide-y divide-concrete">
  @forelse($promos as $p)
    <tr><td class="p-3 font-semibold">{{ $p->code }}</td><td>{{ $p->type==='percent' ? rtrim(rtrim(number_format($p->value,2),'0'),'.').'%' : '₱'.number_format($p->value,2) }}</td>
      <td>{{ $p->valid_from?->format('M j, Y') ?? 'Any time' }} to {{ $p->valid_until?->format('M j, Y') ?? 'no end' }}</td><td>{{ $p->uses }}{{ $p->max_uses ? ' / '.$p->max_uses : '' }}</td>
      <td><span class="px-2 py-0.5 rounded text-xs font-semibold {{ $p->isUsable() ? 'bg-green-100 text-green-900' : 'bg-concrete text-ink' }}">{{ $p->isUsable() ? 'Active' : 'Not usable' }}</span></td>
      <td class="p-3 text-right whitespace-nowrap">
        <form method="post" action="{{ route('admin.promos.update',$p) }}" class="inline">@csrf @method('PUT')<input type="hidden" name="active" value="{{ $p->active ? 0 : 1 }}"><button class="font-semibold underline decoration-lane decoration-2">{{ $p->active ? 'Deactivate' : 'Activate' }}</button></form>
        <form method="post" action="{{ route('admin.promos.destroy',$p) }}" class="inline ml-3" onsubmit="return confirm('Delete this code?')">@csrf @method('DELETE')<button class="text-red-700 hover:underline">Delete</button></form></td></tr>
  @empty<tr><td colspan="6" class="p-8 text-center text-ink/60">No promo codes yet.</td></tr>@endforelse
  </tbody>
</table></div>
@endsection
