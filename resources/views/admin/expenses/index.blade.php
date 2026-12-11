@extends('layouts.admin')
@section('title','Expenses')
@section('content')
@php $in='border border-concrete rounded px-3 py-2 bg-white w-full text-sm'; @endphp
<div class="flex items-center justify-between"><h1 class="font-display text-4xl text-asphalt">Expenses</h1>
  <a href="{{ route('admin.export','expenses') }}?from={{ $from }}&to={{ $to }}" class="bg-white border border-concrete px-4 py-2 rounded text-sm font-semibold">Export to Excel (CSV)</a></div>
<p class="text-sm text-ink/70 mt-1">Service costs entered under Maintenance are counted in Reports automatically. Don't enter them twice.</p>

<form method="post" action="{{ route('admin.expenses.store') }}" class="mt-6 bg-white border border-concrete rounded-md p-4 grid sm:grid-cols-5 gap-3 text-sm">@csrf
  <label class="font-medium">Date<input type="date" name="spent_on" value="{{ old('spent_on',date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required class="{{ $in }}"></label>
  <label class="font-medium">Category<select name="category" class="{{ $in }}">@foreach(\App\Models\Expense::CATEGORIES as $c)<option>{{ $c }}</option>@endforeach</select></label>
  <label class="font-medium sm:col-span-2">Description<input name="description" value="{{ old('description') }}" required class="{{ $in }}"></label>
  <label class="font-medium">Amount (₱)<input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount') }}" required class="{{ $in }}"></label>
  <label class="font-medium sm:col-span-2">Car (optional)<select name="car_id" class="{{ $in }}"><option value="">General business expense</option>@foreach($cars as $c)<option value="{{ $c->id }}">{{ $c->name }} ({{ $c->plate_number }})</option>@endforeach</select></label>
  <button class="sm:col-span-3 self-end bg-lane text-asphalt font-semibold py-2 rounded">Add expense</button>
</form>

<form method="get" class="mt-6 flex flex-wrap gap-3 items-end text-sm">
  <label class="font-medium">From<input type="date" name="from" value="{{ $from }}" class="border border-concrete rounded px-3 py-2 bg-white block"></label>
  <label class="font-medium">To<input type="date" name="to" value="{{ $to }}" class="border border-concrete rounded px-3 py-2 bg-white block"></label>
  <button class="bg-asphalt text-paint font-semibold px-4 py-2 rounded">Filter</button>
  <span class="ml-auto font-semibold">Total: ₱{{ number_format($total,2) }}</span>
</form>
<div class="mt-3 bg-white border border-concrete rounded-md overflow-x-auto">
<table class="w-full text-sm">
  <thead class="text-left text-ink/60 border-b border-concrete"><tr><th class="p-3">Date</th><th>Category</th><th>Description</th><th>Car</th><th>Amount</th><th></th></tr></thead>
  <tbody class="divide-y divide-concrete">
  @forelse($expenses as $e)
    <tr><td class="p-3 whitespace-nowrap">{{ $e->spent_on->format('M j, Y') }}</td><td>{{ $e->category }}</td><td>{{ $e->description }}</td><td>{{ $e->car?->name ?? 'General' }}</td><td>₱{{ number_format($e->amount,2) }}</td>
      <td class="p-3"><form method="post" action="{{ route('admin.expenses.destroy',$e) }}" onsubmit="return confirm('Delete this expense?')">@csrf @method('DELETE')<button class="text-red-700 hover:underline">Delete</button></form></td></tr>
  @empty<tr><td colspan="6" class="p-8 text-center text-ink/60">No expenses in this period.</td></tr>@endforelse
  </tbody>
</table></div>
<div class="mt-4">{{ $expenses->links() }}</div>
@endsection
