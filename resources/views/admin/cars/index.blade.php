@extends('layouts.admin')
@section('title','Cars')
@section('content')
<div class="flex items-center justify-between"><h1 class="font-display text-4xl text-asphalt">Cars</h1>
  <a href="{{ route('admin.cars.create') }}" class="bg-lane text-asphalt font-semibold px-4 py-2 rounded">Add car</a></div>
<form method="get" class="mt-4"><input name="q" value="{{ request('q') }}" placeholder="Search make, model, or plate" class="border border-concrete rounded px-3 py-2 text-sm w-72 bg-white"></form>
<div class="mt-4 bg-white border border-concrete rounded-md overflow-x-auto">
<table class="w-full text-sm">
  <thead class="text-left text-ink/60 border-b border-concrete"><tr><th class="p-3">Car</th><th>Plate</th><th>Type</th><th>Rate/day</th><th>Bookings</th><th>Status</th><th></th></tr></thead>
  <tbody class="divide-y divide-concrete">
  @forelse($cars as $car)
    <tr><td class="p-3 font-semibold">{{ $car->name }}</td><td>{{ $car->plate_number }}</td><td>{{ $car->category }}</td>
      <td>₱{{ number_format($car->daily_rate) }}</td><td>{{ $car->bookings_count }}</td><td>@include('partials.status-badge',['s'=>$car->status])</td>
      <td class="p-3 text-right whitespace-nowrap">
        <a href="{{ route('admin.cars.edit',$car) }}" class="font-semibold underline decoration-lane decoration-2 underline-offset-4">Edit</a>
        @if(auth()->user()->isAdmin())<form method="post" action="{{ route('admin.cars.destroy',$car) }}" class="inline" onsubmit="return confirm('Delete {{ addslashes($car->name) }}?')">@csrf @method('DELETE')
          <button class="ml-3 text-red-700 hover:underline">Delete</button></form>@endif</td></tr>
  @empty<tr><td colspan="7" class="p-8 text-center text-ink/60">No cars yet.</td></tr>@endforelse
  </tbody>
</table></div>
<div class="mt-4">{{ $cars->links() }}</div>
@endsection
