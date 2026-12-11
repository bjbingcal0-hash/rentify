@extends('layouts.admin')
@section('title','Maintenance')
@section('content')
@php $in='border border-concrete rounded px-3 py-2 bg-white w-full text-sm'; @endphp
<div class="flex items-center justify-between"><h1 class="font-display text-4xl text-asphalt">Maintenance log</h1>
  <a href="{{ route('admin.export','maintenance') }}" class="bg-white border border-concrete px-4 py-2 rounded text-sm font-semibold">Export to Excel (CSV)</a></div>

@if($due->isNotEmpty())<div class="mt-4 border-l-4 border-amber-500 bg-white rounded-md p-4 text-sm"><b>Service due soon:</b>
  @foreach($due as $m)<span class="inline-block mr-4">{{ $m->car->name }}: {{ $m->type }} ({{ $m->next_due_on->format('M j') }}{{ $m->next_due_on->isPast() ? ', overdue' : '' }})</span>@endforeach</div>@endif

<form method="post" action="{{ route('admin.maintenance.store') }}" class="mt-6 bg-white border border-concrete rounded-md p-4 grid sm:grid-cols-4 gap-3 text-sm">@csrf
  <label class="font-medium">Car<select name="car_id" required class="{{ $in }}">@foreach($cars as $c)<option value="{{ $c->id }}" @selected(old('car_id')==$c->id)>{{ $c->name }} ({{ $c->plate_number }})</option>@endforeach</select></label>
  <label class="font-medium">Type<select name="type" class="{{ $in }}">@foreach(\App\Models\MaintenanceLog::TYPES as $t)<option>{{ $t }}</option>@endforeach</select></label>
  <label class="font-medium">Date serviced<input type="date" name="serviced_on" value="{{ old('serviced_on',date('Y-m-d')) }}" required class="{{ $in }}"></label>
  <label class="font-medium">Next due date<input type="date" name="next_due_on" value="{{ old('next_due_on') }}" class="{{ $in }}"></label>
  <label class="font-medium">Cost (₱)<input type="number" step="0.01" min="0" name="cost" value="{{ old('cost',0) }}" required class="{{ $in }}"></label>
  <label class="font-medium">Odometer (km)<input type="number" min="0" name="odometer" value="{{ old('odometer') }}" class="{{ $in }}"></label>
  <label class="font-medium">Shop / vendor<input name="vendor" value="{{ old('vendor') }}" class="{{ $in }}"></label>
  <label class="font-medium">Details<input name="description" value="{{ old('description') }}" class="{{ $in }}"></label>
  <button class="sm:col-span-4 bg-lane text-asphalt font-semibold py-2 rounded">Add service record</button>
</form>

<form method="get" class="mt-6"><select name="car_id" onchange="this.form.submit()" class="border border-concrete rounded px-3 py-2 text-sm bg-white"><option value="">All cars</option>
  @foreach($cars as $c)<option value="{{ $c->id }}" @selected(request('car_id')==$c->id)>{{ $c->name }}</option>@endforeach</select></form>
<div class="mt-3 bg-white border border-concrete rounded-md overflow-x-auto">
<table class="w-full text-sm">
  <thead class="text-left text-ink/60 border-b border-concrete"><tr><th class="p-3">Date</th><th>Car</th><th>Type</th><th>Details</th><th>Cost</th><th>Next due</th><th></th></tr></thead>
  <tbody class="divide-y divide-concrete">
  @forelse($logs as $l)
    <tr class="align-top"><td class="p-3 whitespace-nowrap">{{ $l->serviced_on->format('M j, Y') }}</td><td>{{ $l->car->name }}</td><td>{{ $l->type }}</td>
      <td>{{ $l->description }}<span class="text-ink/60">{{ $l->vendor ? ' ('.$l->vendor.')' : '' }}{{ $l->odometer ? ', '.number_format($l->odometer).' km' : '' }}</span></td>
      <td>₱{{ number_format($l->cost,2) }}</td><td>{{ $l->next_due_on?->format('M j, Y') }}</td>
      <td class="p-3"><form method="post" action="{{ route('admin.maintenance.destroy',$l) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="text-red-700 hover:underline">Delete</button></form></td></tr>
  @empty<tr><td colspan="7" class="p-8 text-center text-ink/60">No service records yet.</td></tr>@endforelse
  </tbody>
</table></div>
<div class="mt-4">{{ $logs->links() }}</div>
@endsection
