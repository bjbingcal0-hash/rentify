@extends('layouts.app')
@section('title', 'Our cars | '.config('app.name'))
@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
  <h1 class="font-display text-5xl text-asphalt">Our cars</h1>
  <form method="get" class="mt-6 bg-white border border-concrete rounded-xl p-4 shadow-soft grid grid-cols-2 lg:grid-cols-6 gap-3 items-end">
    <label class="text-sm font-medium">Pickup<input type="date" name="pickup" value="{{ request('pickup') }}" min="{{ date('Y-m-d') }}" class="mt-1 w-full border border-concrete rounded-lg px-2 py-2 bg-white"></label>
    <label class="text-sm font-medium">Return<input type="date" name="return" value="{{ request('return') }}" class="mt-1 w-full border border-concrete rounded-lg px-2 py-2 bg-white"></label>
    <label class="text-sm font-medium col-span-2 lg:col-span-1">Type
      <select name="category" class="mt-1 w-full border border-concrete rounded-lg px-2 py-2 bg-white"><option value="">Any</option>
        @foreach($categories as $c)<option @selected(request('category')===$c)>{{ $c }}</option>@endforeach</select></label>
    <label class="text-sm font-medium col-span-2 lg:col-span-2">Search<input name="q" value="{{ request('q') }}" placeholder="Toyota, Fortuner..." class="mt-1 w-full border border-concrete rounded-lg px-3 py-2 bg-white"></label>
    <button class="btn btn-dark col-span-2 lg:col-span-1">Filter</button>
    @if($errors->any())<p class="col-span-2 lg:col-span-6 text-sm text-red-700">{{ $errors->first() }}</p>@endif
  </form>

  @if($cars->isEmpty())
    <div class="mt-10 p-10 border-2 border-dashed border-concrete rounded-xl text-center">
      <p class="font-display text-3xl text-asphalt">No cars free for those filters.</p>
      <p class="text-ink/70 mt-1">Try different dates or clear the car type.</p>
      <a href="{{ route('cars.index') }}" class="btn btn-ghost mt-4">Clear filters</a>
    </div>
  @else
    <p class="mt-6 text-sm text-ink/70">{{ $cars->total() }} {{ \Illuminate\Support\Str::plural('car', $cars->total()) }} available{{ request('pickup') ? ' for your dates' : '' }}</p>
    <div class="mt-3 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">@foreach($cars as $car) @include('partials.car-card') @endforeach</div>
    <div class="mt-8">{{ $cars->links() }}</div>
  @endif
</div>
@endsection
