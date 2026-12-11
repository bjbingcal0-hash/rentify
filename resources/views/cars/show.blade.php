@extends('layouts.app')
@section('title', $car->name.' | '.config('app.name'))
@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 lg:py-10 grid lg:grid-cols-5 gap-8 lg:gap-10">
  <div class="lg:col-span-3">
    <a href="{{ route('cars.index') }}" class="text-sm font-semibold underline underline-offset-4 decoration-lane decoration-2">All cars</a>
    <div class="mt-3 aspect-[16/10] bg-asphalt rounded-xl overflow-hidden shadow-soft">
      @if($car->image_url)<img src="{{ $car->image_url }}" alt="{{ $car->name }}" class="w-full h-full object-cover">
      @else<div class="w-full h-full flex items-end p-8 bg-gradient-to-br from-asphalt to-ink"><span class="font-display text-5xl sm:text-6xl text-paint/80 leading-none">{{ $car->make }}<br><span class="text-lane">{{ $car->model }}</span></span></div>@endif
    </div>
    <h1 class="font-display text-4xl sm:text-5xl text-asphalt mt-6 leading-none">{{ $car->name }}</h1>
    <dl class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
      @foreach(['Type'=>$car->category,'Seats'=>$car->seats,'Gearbox'=>$car->transmission,'Fuel'=>$car->fuel] as $k=>$v)
        <div class="bg-white border border-concrete rounded-lg px-4 py-3"><dt class="text-ink/60">{{ $k }}</dt><dd class="font-semibold text-asphalt">{{ $v }}</dd></div>
      @endforeach
    </dl>
    @if($car->description)<p class="mt-6 max-w-prose leading-relaxed">{{ $car->description }}</p>@endif
  </div>

  <aside class="lg:col-span-2" id="book">
    <form method="post" action="{{ route('cars.book', $car) }}" class="bg-white border border-concrete rounded-xl p-5 shadow-soft space-y-4 lg:sticky lg:top-24 scroll-mt-24" data-rate="{{ $car->daily_rate }}" id="bookForm">
      @csrf
      <div class="plate inline-block px-3 py-1 font-display text-3xl text-asphalt leading-none">₱{{ number_format($car->daily_rate) }}<span class="text-base text-ink/60"> /day</span></div>
      @if($errors->any())<div role="alert" class="bg-red-50 border border-red-200 text-red-800 text-sm rounded-lg p-3">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
      <div class="grid grid-cols-2 gap-3">
        <label class="text-sm font-medium">Pickup<input type="date" name="pickup_date" id="pickup" required min="{{ date('Y-m-d') }}" value="{{ old('pickup_date', $pickup) }}" class="mt-1 w-full border border-concrete rounded-lg px-2 py-2 bg-white"></label>
        <label class="text-sm font-medium">Return<input type="date" name="return_date" id="ret" required value="{{ old('return_date', $return) }}" class="mt-1 w-full border border-concrete rounded-lg px-2 py-2 bg-white"></label>
      </div>

      @if($extras->isNotEmpty())
      <fieldset class="text-sm"><legend class="font-medium mb-1">Add extras</legend>
        @foreach($extras as $e)
          <label class="flex items-center justify-between gap-2 py-2 border-b border-concrete/70 last:border-0"><span class="flex items-center gap-3"><input type="checkbox" name="extras[]" value="{{ $e->id }}" data-price="{{ $e->price }}" data-perday="{{ $e->per_day ? 1 : 0 }}" @checked(in_array($e->id, old('extras', [])))> {{ $e->name }}</span>
            <span class="text-ink/60 whitespace-nowrap">₱{{ number_format($e->price) }}{{ $e->per_day ? '/day' : '' }}</span></label>
        @endforeach
      </fieldset>
      @endif

      <label class="block text-sm font-medium">Promo code (optional)<input name="promo_code" value="{{ old('promo_code') }}" class="mt-1 w-full border border-concrete rounded-lg px-3 py-2 bg-white uppercase"></label>
      <p id="total" class="text-sm font-medium bg-paint border border-concrete rounded-lg px-3 py-2">Pick dates to see your total.</p>

      @foreach([['customer_name','Full name','text'],['customer_email','Email','email'],['customer_phone','Mobile number','tel'],['license_number',"Driver's license number",'text']] as [$n,$l,$t])
        <label class="block text-sm font-medium">{{ $l }}<input type="{{ $t }}" name="{{ $n }}" value="{{ old($n) }}" required class="mt-1 w-full border border-concrete rounded-lg px-3 py-2 bg-white"></label>
      @endforeach
      <label class="block text-sm font-medium">Notes (optional)<textarea name="notes" rows="2" class="mt-1 w-full border border-concrete rounded-lg px-3 py-2 bg-white">{{ old('notes') }}</textarea></label>
      <button class="btn btn-primary w-full">Request this booking</button>
      <p class="text-xs text-ink/60">No payment now. Promo discounts are applied when you submit. We'll confirm availability and arrange payment and pickup with you.</p>
    </form>
  </aside>
</div>

{{-- Mobile quick-book bar --}}
<div class="lg:hidden h-20"></div>
<div class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-concrete px-4 py-3 flex items-center justify-between gap-3" style="padding-bottom:calc(.75rem + env(safe-area-inset-bottom,0px))">
  <div class="leading-tight"><p class="font-display text-2xl text-asphalt">₱{{ number_format($car->daily_rate) }}<span class="text-sm text-ink/60"> /day</span></p><p class="text-xs text-ink/60">{{ $car->name }}</p></div>
  <a href="#bookForm" class="btn btn-primary">Book this car</a>
</div>

<script>
(() => {
  const f = document.getElementById('bookForm'), rate = +f.dataset.rate, p = f.pickup_date, r = f.return_date, out = document.getElementById('total');
  const peso = n => '₱' + Math.round(n).toLocaleString();
  const calc = () => {
    if (!p.value || !r.value) return;
    r.min = p.value;
    const d = Math.round((new Date(r.value) - new Date(p.value)) / 864e5);
    if (d <= 0) { out.textContent = 'Return date must be after pickup.'; return; }
    let extras = 0;
    f.querySelectorAll('input[name="extras[]"]:checked').forEach(c => { extras += (+c.dataset.price) * (c.dataset.perday === '1' ? d : 1); });
    out.textContent = `${d} day${d>1?'s':''} × ${peso(rate)} = ${peso(d*rate)}` + (extras ? ` + extras ${peso(extras)} = ${peso(d*rate+extras)}` : '');
  };
  f.addEventListener('change', calc); calc();
})();
</script>
@endsection
