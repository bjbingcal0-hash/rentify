@extends('layouts.admin')
@section('title','Documents')
@section('content')
@php $in='border border-concrete rounded px-3 py-2 bg-white w-full text-sm'; @endphp
<h1 class="font-display text-4xl text-asphalt">Vehicle documents</h1>
<p class="text-sm text-ink/70 mt-1">Track registration, insurance and emission tests. Anything expired or expiring within 30 days shows on the dashboard. When you renew, add the new document: the older one stops alerting.</p>

@if($attention->isNotEmpty())<div class="mt-4 border-l-4 border-red-600 bg-white rounded-md p-4 text-sm space-y-1">
  @foreach($attention as $d)<p><b class="{{ $d->days_left < 0 ? 'text-red-700' : 'text-amber-700' }}">{{ $d->days_left < 0 ? 'Expired '.abs($d->days_left).' days ago' : 'Expires in '.$d->days_left.' days' }}:</b> {{ $d->type }}, {{ $d->car->name }} ({{ $d->car->plate_number }})</p>@endforeach</div>@endif

<form method="post" action="{{ route('admin.documents.store') }}" class="mt-6 bg-white border border-concrete rounded-md p-4 grid sm:grid-cols-5 gap-3 text-sm">@csrf
  <label class="font-medium">Car<select name="car_id" required class="{{ $in }}">@foreach($cars as $c)<option value="{{ $c->id }}">{{ $c->name }} ({{ $c->plate_number }})</option>@endforeach</select></label>
  <label class="font-medium">Type<select name="type" class="{{ $in }}">@foreach(\App\Models\CarDocument::TYPES as $t)<option>{{ $t }}</option>@endforeach</select></label>
  <label class="font-medium">Number / policy no.<input name="number" class="{{ $in }}"></label>
  <label class="font-medium">Expires on<input type="date" name="expires_on" required class="{{ $in }}"></label>
  <label class="font-medium">Notes<input name="notes" class="{{ $in }}"></label>
  <button class="sm:col-span-5 bg-lane text-asphalt font-semibold py-2 rounded">Add document</button>
</form>

<div class="mt-6 bg-white border border-concrete rounded-md overflow-x-auto">
<table class="w-full text-sm">
  <thead class="text-left text-ink/60 border-b border-concrete"><tr><th class="p-3">Car</th><th>Type</th><th>Number</th><th>Expires</th><th>Status</th><th></th></tr></thead>
  <tbody class="divide-y divide-concrete">
  @forelse($docs as $d)
    @php $dl = $d->days_left; @endphp
    <tr><td class="p-3">{{ $d->car->name }}<br><span class="text-ink/60">{{ $d->car->plate_number }}</span></td><td>{{ $d->type }}</td><td>{{ $d->number }}</td><td>{{ $d->expires_on->format('M j, Y') }}</td>
      <td><span class="px-2 py-0.5 rounded text-xs font-semibold {{ $dl < 0 ? 'bg-red-100 text-red-800' : ($dl <= 30 ? 'bg-amber-100 text-amber-900' : 'bg-green-100 text-green-900') }}">{{ $dl < 0 ? 'Expired' : ($dl <= 30 ? $dl.' days left' : 'Valid') }}</span></td>
      <td class="p-3"><form method="post" action="{{ route('admin.documents.destroy',$d) }}" onsubmit="return confirm('Delete this document?')">@csrf @method('DELETE')<button class="text-red-700 hover:underline">Delete</button></form></td></tr>
  @empty<tr><td colspan="6" class="p-8 text-center text-ink/60">No documents yet.</td></tr>@endforelse
  </tbody>
</table></div>
<div class="mt-4">{{ $docs->links() }}</div>
@endsection
