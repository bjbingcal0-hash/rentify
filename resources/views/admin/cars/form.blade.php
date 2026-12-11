@extends('layouts.admin')
@section('title', $car->exists ? 'Edit car' : 'Add car')
@section('content')
<h1 class="font-display text-4xl text-asphalt">{{ $car->exists ? 'Edit '.$car->name : 'Add a car' }}</h1>
<form method="post" enctype="multipart/form-data" action="{{ $car->exists ? route('admin.cars.update',$car) : route('admin.cars.store') }}"
      class="mt-6 bg-white border border-concrete rounded-md p-6 grid sm:grid-cols-2 gap-4 max-w-3xl">
  @csrf @if($car->exists) @method('PUT') @endif
  @php $f = fn($n) => old($n, $car->$n); $in = 'mt-1 w-full border border-concrete rounded px-3 py-2 bg-white'; @endphp
  @foreach([['make','Make'],['model','Model and trim'],['year','Year','number'],['color','Color'],['plate_number','Plate number'],['seats','Seats','number'],['daily_rate','Daily rate (₱)','number']] as $x)
    <label class="text-sm font-medium">{{ $x[1] }}<input type="{{ $x[2] ?? 'text' }}" name="{{ $x[0] }}" value="{{ $f($x[0]) }}" step="any" class="{{ $in }}"></label>
  @endforeach
  @foreach([['category','Type',\App\Models\Car::CATEGORIES],['transmission','Transmission',['Automatic','Manual']],['fuel','Fuel',['Gasoline','Diesel','Hybrid','Electric']],['status','Status',['available','maintenance']]] as [$n,$l,$opts])
    <label class="text-sm font-medium">{{ $l }}<select name="{{ $n }}" class="{{ $in }}">@foreach($opts as $o)<option value="{{ $o }}" @selected($f($n)===$o)>{{ ucfirst($o) }}</option>@endforeach</select></label>
  @endforeach
  <label class="text-sm font-medium sm:col-span-2">Description<textarea name="description" rows="3" class="{{ $in }}">{{ $f('description') }}</textarea></label>
  <label class="text-sm font-medium">Upload photo<input type="file" name="image" accept="image/*" class="mt-1 w-full text-sm"></label>
  <label class="text-sm font-medium">...or photo URL<input type="url" name="image_url" placeholder="https://..." value="{{ old('image_url') }}" class="{{ $in }}"></label>
  @if($car->image_url)<img src="{{ $car->image_url }}" alt="" class="sm:col-span-2 h-32 rounded object-cover">@endif
  <div class="sm:col-span-2 flex gap-3"><button class="bg-lane text-asphalt font-semibold px-5 py-2 rounded">Save car</button>
    <a href="{{ route('admin.cars.index') }}" class="px-5 py-2 text-ink/70">Cancel</a></div>
</form>
@endsection
