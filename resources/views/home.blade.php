@extends('layouts.app')
@section('content')
<section class="bg-gradient-to-b from-asphalt to-[#23282d] text-paint">
  <div class="max-w-6xl mx-auto px-4 py-12 md:py-20 grid lg:grid-cols-5 gap-10 items-center">
    <div class="lg:col-span-3">
      <h1 class="font-display text-5xl sm:text-6xl lg:text-7xl leading-[0.95]">Pick your dates.<br>We'll show what's free.</h1>
      <p class="mt-5 text-paint/70 max-w-md text-lg">Real cars, flat daily rates, no sign-up. Send a request online and our team confirms it.</p>
    </div>
    <form action="{{ route('cars.index') }}" method="get" class="lg:col-span-2 bg-paint text-ink rounded-xl p-5 shadow-soft grid grid-cols-2 gap-4">
      <label class="text-sm font-medium">Pickup
        <input type="date" name="pickup" min="{{ date('Y-m-d') }}" required class="mt-1 w-full border border-concrete rounded-lg px-3 py-2 bg-white"></label>
      <label class="text-sm font-medium">Return
        <input type="date" name="return" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="mt-1 w-full border border-concrete rounded-lg px-3 py-2 bg-white"></label>
      <label class="col-span-2 text-sm font-medium">Type of car
        <select name="category" class="mt-1 w-full border border-concrete rounded-lg px-3 py-2 bg-white">
          <option value="">Any type</option>
          @foreach($categories as $c)<option>{{ $c }}</option>@endforeach
        </select></label>
      <button class="col-span-2 btn btn-primary">Find available cars</button>
    </form>
  </div>
</section>

<section class="max-w-6xl mx-auto px-4 pt-10">
  <p class="font-medium text-asphalt mb-3">Browse by type</p>
  <div class="flex gap-2 overflow-x-auto pb-2 -mx-4 px-4 sm:flex-wrap sm:overflow-visible">
    @foreach($categories as $c)
      <a href="{{ route('cars.index', ['category' => $c]) }}" class="shrink-0 bg-white border border-concrete rounded-full px-4 py-2 text-sm font-medium hover:border-asphalt hover:bg-asphalt hover:text-paint transition-colors">{{ $c }}</a>
    @endforeach
  </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-10">
  <div class="flex items-end justify-between mb-6 gap-4">
    <h2 class="font-display text-4xl text-asphalt">From the fleet</h2>
    <a href="{{ route('cars.index') }}" class="text-sm font-semibold underline underline-offset-4 decoration-lane decoration-2 shrink-0">See all cars</a>
  </div>
  @if($featured->isEmpty())
    <p class="text-ink/70">No cars listed yet. Add your first car in the admin area.</p>
  @else
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">@foreach($featured as $car) @include('partials.car-card') @endforeach</div>
  @endif
</section>

<section class="bg-white border-y border-concrete">
  <div class="max-w-6xl mx-auto px-4 py-12">
    <h2 class="font-display text-4xl text-asphalt">How booking works</h2>
    <ol class="mt-6 grid md:grid-cols-3 gap-6">
      @foreach([['Choose your car','Pick your dates and a car that is free. The total updates as you go.'],['Send your request','Add your details and any extras. No payment is taken online.'],['We confirm, you drive','Our team confirms by email or phone, then you collect the car with your license.']] as $i => [$t,$d])
        <li class="flex gap-4"><span class="plate shrink-0 w-11 h-11 flex items-center justify-center font-display text-2xl">{{ $i + 1 }}</span>
          <div><h3 class="font-semibold text-asphalt">{{ $t }}</h3><p class="text-sm text-ink/70 mt-1">{{ $d }}</p></div></li>
      @endforeach
    </ol>
  </div>
</section>
@endsection
