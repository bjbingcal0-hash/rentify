<a href="{{ route('cars.show', ['car' => $car, 'pickup' => request('pickup'), 'return' => request('return')]) }}"
   class="group flex flex-col bg-white border border-concrete rounded-lg overflow-hidden shadow-soft hover:border-asphalt transition-colors">
  <div class="aspect-[16/10] bg-asphalt relative overflow-hidden">
    @if($car->image_url)
      <img src="{{ $car->image_url }}" alt="{{ $car->name }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
    @else
      <div class="w-full h-full flex items-end p-4 bg-gradient-to-br from-asphalt to-ink">
        <span class="font-display text-3xl text-paint/80 leading-none">{{ $car->make }}<br><span class="text-lane">{{ $car->model }}</span></span>
      </div>
    @endif
    <span class="absolute top-3 left-3 bg-paint/95 text-asphalt text-xs font-semibold px-2.5 py-1 rounded-full">{{ $car->category }}</span>
  </div>
  <div class="p-4 flex-1 flex flex-col">
    <h3 class="font-display text-2xl text-asphalt leading-tight">{{ $car->name }}</h3>
    <p class="text-sm text-ink/70 mt-1">{{ $car->seats }} seats &middot; {{ $car->transmission }} &middot; {{ $car->fuel }}</p>
    <div class="mt-auto pt-4 flex items-end justify-between gap-3">
      <div class="plate px-3 py-1 font-display text-2xl text-asphalt leading-none">₱{{ number_format($car->daily_rate) }}<span class="text-sm text-ink/60"> /day</span></div>
      <span class="text-sm font-semibold text-asphalt underline underline-offset-4 decoration-lane decoration-2 group-hover:decoration-asphalt">Book</span>
    </div>
  </div>
</a>
