@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
@php
  $hour = (int) now()->format('G');
  $greet = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
  $cells = [['Cars in fleet',$stats['cars'],null],['Available now',$stats['available'],null],['Pending requests',$stats['pending'],$stats['pending'] > 0],['Out on rental',$stats['active'],null]];
  if ($isAdmin) $cells[] = ['Income this month','₱'.number_format($stats['income']),null];
  $attention = $overdue->count() + $docs->count() + $maintenanceDue->count();
@endphp

<div class="flex flex-wrap items-end justify-between gap-2">
  <div><h1 class="font-display text-4xl sm:text-5xl text-asphalt leading-none">{{ $greet }}, {{ strtok(auth()->user()->name, ' ') }}</h1>
    <p class="text-sm text-ink/60 mt-1">{{ now()->format('l, F j, Y') }}</p></div>
  <div class="flex gap-2">
    <a href="{{ route('admin.cars.create') }}" class="btn btn-ghost !min-h-[40px] !py-2 text-sm">Add car</a>
    <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="btn btn-dark !min-h-[40px] !py-2 text-sm">Review requests</a>
  </div>
</div>

{{-- Gauge cluster: one panel, divided cells --}}
<div class="mt-6 grid grid-cols-2 sm:grid-cols-3 {{ $isAdmin ? 'lg:grid-cols-5' : 'lg:grid-cols-4' }} gap-px bg-concrete border border-concrete rounded-xl overflow-hidden shadow-soft">
  @foreach($cells as [$label,$value,$hot])
    <div class="bg-white p-4 sm:p-5 {{ $hot ? 'border-t-4 border-lane' : '' }}">
      <p class="text-sm text-ink/60">{{ $label }}</p>
      <p class="font-display text-4xl sm:text-5xl text-asphalt leading-none mt-2">{{ $value }}</p>
    </div>
  @endforeach
</div>

@if($attention > 0)
<section class="mt-6 bg-white border border-concrete border-l-4 border-l-red-600 rounded-xl p-4 sm:p-5 shadow-soft">
  <h2 class="font-display text-2xl text-asphalt">Needs attention <span class="text-ink/50 text-lg">({{ $attention }})</span></h2>
  <ul class="mt-3 text-sm divide-y divide-concrete">
    @foreach($overdue as $b)<li class="py-2"><b class="text-red-700">Overdue return:</b> {{ $b->car->name }} was due {{ $b->return_date->format('M j') }}. <a class="font-semibold underline decoration-lane decoration-2" href="{{ route('admin.bookings.show',$b) }}">{{ $b->reference }}, {{ $b->customer_name }}</a></li>@endforeach
    @foreach($docs as $d)<li class="py-2"><b class="{{ $d->days_left < 0 ? 'text-red-700' : 'text-amber-700' }}">{{ $d->days_left < 0 ? 'Expired' : 'Expires in '.$d->days_left.' days' }}:</b> {{ $d->type }} for {{ $d->car->name }} ({{ $d->expires_on->format('M j, Y') }})</li>@endforeach
    @foreach($maintenanceDue as $m)<li class="py-2"><b class="{{ $m->next_due_on->isPast() ? 'text-red-700' : 'text-amber-700' }}">Service due {{ $m->next_due_on->format('M j') }}:</b> {{ $m->type }} for {{ $m->car->name }}</li>@endforeach
  </ul>
</section>
@endif

<div class="mt-6 grid lg:grid-cols-3 gap-6">
  @if($isAdmin)
  <section class="lg:col-span-2 bg-white border border-concrete rounded-xl p-4 sm:p-5 shadow-soft">
    <h2 class="font-display text-2xl text-asphalt">Income vs costs</h2><p class="text-sm text-ink/60">Last 6 months</p>
    <div class="relative h-64 mt-3"><canvas id="moneyChart" role="img" aria-label="Bar chart of monthly income and costs"></canvas></div>
  </section>
  @endif
  <section class="{{ $isAdmin ? '' : 'lg:col-span-3' }} bg-white border border-concrete rounded-xl p-4 sm:p-5 shadow-soft">
    <h2 class="font-display text-2xl text-asphalt">Bookings by status</h2><p class="text-sm text-ink/60">All time</p>
    <div class="relative h-64 mt-3"><canvas id="statusChart" role="img" aria-label="Doughnut chart of bookings by status"></canvas></div>
  </section>
</div>

<div class="mt-6 grid lg:grid-cols-2 gap-6">
  @foreach([['Upcoming pickups',$upcoming,'pickup_date','No upcoming pickups.'],['Due back',$returning,'return_date','No cars out right now.']] as [$title,$rows,$field,$empty])
  <section class="bg-white border border-concrete rounded-xl shadow-soft overflow-hidden">
    <h2 class="font-display text-2xl text-asphalt px-4 sm:px-5 pt-4">{{ $title }}</h2>
    <ul class="divide-y divide-concrete mt-2">
      @forelse($rows as $b)
        <li class="px-4 sm:px-5 py-3 flex justify-between gap-3 text-sm hover:bg-concrete/25">
          <span class="min-w-0"><a href="{{ route('admin.bookings.show',$b) }}" class="font-semibold text-asphalt underline decoration-lane decoration-2 underline-offset-2">{{ $b->car->name }}</a><br><span class="text-ink/60 truncate inline-block max-w-full">{{ $b->customer_name }}, {{ $b->reference }}</span></span>
          <span class="text-right shrink-0"><b>{{ $b->$field->format('M j') }}</b><br>@include('partials.status-badge',['s'=>$b->status])</span>
        </li>
      @empty<li class="px-5 py-8 text-sm text-ink/60 text-center">{{ $empty }}</li>@endforelse
    </ul>
  </section>
  @endforeach
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = 'Barlow, system-ui, sans-serif';
const opts = {responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}}};
new Chart(document.getElementById('statusChart'), {type:'doughnut', data:{labels:@json($chart['status']['labels']),
  datasets:[{data:@json($chart['status']['data']), backgroundColor:['#f2b705','#3b82f6','#16a34a','#9ca3af','#dc2626'], borderWidth:2, borderColor:'#fff'}]}, options:{...opts, cutout:'62%'}});
@if($isAdmin)
new Chart(document.getElementById('moneyChart'), {type:'bar', data:{labels:@json($chart['money']['labels']),
  datasets:[{label:'Income (₱)', data:@json($chart['money']['income']), backgroundColor:'#f2b705', borderRadius:4},
            {label:'Costs (₱)', data:@json($chart['money']['costs']), backgroundColor:'#1c2024', borderRadius:4}]},
  options:{...opts, scales:{y:{beginAtZero:true, grid:{color:'#e8e6e1'}}, x:{grid:{display:false}}}}});
@endif
</script>
@endsection
