@extends('layouts.admin')
@section('title','Extras')
@section('content')
@php $in='border border-concrete rounded px-3 py-2 bg-white w-full text-sm'; @endphp
<div class="flex items-center justify-between"><h1 class="font-display text-4xl text-asphalt">Pricing: extras</h1>
  <a href="{{ route('admin.promos.index') }}" class="bg-white border border-concrete px-4 py-2 rounded text-sm font-semibold">Manage promo codes</a></div>
<p class="text-sm text-ink/70 mt-1">Add-ons customers can tick when booking online. Prices shown are the starter values: set your own.</p>
<form method="post" action="{{ route('admin.extras.store') }}" class="mt-6 bg-white border border-concrete rounded-md p-4 grid sm:grid-cols-4 gap-3 text-sm items-end">@csrf
  <label class="font-medium sm:col-span-2">Name<input name="name" required class="{{ $in }}"></label>
  <label class="font-medium">Price (₱)<input type="number" step="0.01" min="0" name="price" required class="{{ $in }}"></label>
  <label class="flex items-center gap-2 pb-2"><input type="checkbox" name="per_day" value="1" checked> Charge per day</label>
  <button class="sm:col-span-4 bg-lane text-asphalt font-semibold py-2 rounded">Add extra</button>
</form>
<div class="mt-4 space-y-3">
@foreach($extras as $e)
  <div class="bg-white border border-concrete rounded-md p-3 flex flex-wrap gap-3 items-center text-sm">
    <form method="post" action="{{ route('admin.extras.update',$e) }}" class="flex flex-wrap gap-3 items-center flex-1">@csrf @method('PUT')
      <input name="name" value="{{ $e->name }}" required class="{{ $in }} !w-56">
      <input type="number" step="0.01" min="0" name="price" value="{{ $e->price }}" required class="{{ $in }} !w-28">
      <label class="flex items-center gap-1"><input type="checkbox" name="per_day" value="1" @checked($e->per_day)> per day</label>
      <label class="flex items-center gap-1"><input type="checkbox" name="active" value="1" @checked($e->active)> shown to customers</label>
      <button class="bg-asphalt text-paint font-semibold px-4 py-2 rounded">Save</button>
    </form>
    <form method="post" action="{{ route('admin.extras.destroy',$e) }}" onsubmit="return confirm('Delete this extra?')">@csrf @method('DELETE')<button class="text-red-700 hover:underline">Delete</button></form>
  </div>
@endforeach
</div>
@endsection
