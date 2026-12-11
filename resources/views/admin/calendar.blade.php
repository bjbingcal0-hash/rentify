@extends('layouts.admin')
@section('title','Calendar')
@section('content')
@php $colors = ['pending'=>'bg-amber-300','confirmed'=>'bg-blue-400','active'=>'bg-green-500','completed'=>'bg-concrete']; @endphp
<div class="flex flex-wrap items-center justify-between gap-3">
  <h1 class="font-display text-4xl text-asphalt">Calendar: {{ $month->format('F Y') }}</h1>
  <div class="flex gap-2 text-sm font-semibold">
    <a href="{{ route('admin.calendar',['month'=>$prev]) }}" class="bg-white border border-concrete rounded px-3 py-2">Previous</a>
    <a href="{{ route('admin.calendar') }}" class="bg-white border border-concrete rounded px-3 py-2">This month</a>
    <a href="{{ route('admin.calendar',['month'=>$next]) }}" class="bg-white border border-concrete rounded px-3 py-2">Next</a>
  </div>
</div>
<p class="mt-2 text-sm flex flex-wrap gap-4">@foreach($colors as $s=>$c)<span class="flex items-center gap-1"><i class="inline-block w-4 h-4 rounded {{ $c }}"></i>{{ ucfirst($s) }}</span>@endforeach<span class="text-ink/60">Click a colored cell to open the booking.</span></p>
<div class="mt-4 bg-white border border-concrete rounded-md overflow-x-auto">
<table class="text-xs border-collapse">
  <thead><tr><th class="sticky left-0 bg-white text-left p-2 min-w-[190px] border-b border-concrete">Car</th>
    @for($d=1;$d<=$days;$d++)@php $wk = $month->copy()->day($d)->isWeekend(); @endphp<th class="w-8 min-w-[32px] p-1 border-b border-l border-concrete {{ $wk ? 'bg-concrete/60' : '' }}">{{ $d }}</th>@endfor</tr></thead>
  <tbody>
  @foreach($cars as $car)
    <tr><td class="sticky left-0 bg-white p-2 border-b border-concrete font-semibold whitespace-nowrap">{{ $car->name }}<br><span class="font-normal text-ink/60">{{ $car->plate_number }}@if($car->status==='maintenance') <b class="text-amber-700">(maintenance)</b>@endif</span></td>
      @for($d=1;$d<=$days;$d++)
        @php $b = $grid[$car->id][$d] ?? null; @endphp
        <td class="h-9 border-b border-l border-concrete p-0">@if($b)<a href="{{ route('admin.bookings.show',$b) }}" title="{{ $b->reference }}: {{ $b->customer_name }} ({{ $b->status }})" class="block h-9 {{ $colors[$b->status] ?? 'bg-concrete' }}"></a>@endif</td>
      @endfor</tr>
  @endforeach
  </tbody>
</table></div>
@endsection
