@extends('layouts.app')
@section('title', 'Booking received | '.config('app.name'))
@section('content')
<div class="max-w-xl mx-auto px-4 py-12 md:py-16">
  <h1 class="font-display text-5xl text-asphalt leading-none">Request received</h1>
  <p class="mt-3 text-ink/70">We'll contact you at <b>{{ $booking->customer_email }}</b> to confirm. Keep this reference.</p>
  <div class="plate mt-6 px-5 py-4 font-display text-5xl sm:text-6xl tracking-widest text-asphalt text-center">{{ $booking->reference }}</div>
  <dl class="mt-6 bg-white border border-concrete rounded-xl shadow-soft divide-y divide-concrete text-sm">
    @php $rows = ['Car'=>$booking->car->name,'Pickup'=>$booking->pickup_date->format('D, M j, Y'),'Return'=>$booking->return_date->format('D, M j, Y'),'Days'=>$booking->days,'Rental'=>'₱'.number_format($booking->base_amount, 2)];
      foreach(($booking->extras ?? []) as $x) $rows[$x['name']] = '₱'.number_format($x['amount'], 2);
      if ($booking->discount_amount > 0) $rows['Discount ('.$booking->promo_code.')'] = '-₱'.number_format($booking->discount_amount, 2);
      $rows['Estimated total'] = '₱'.number_format($booking->total, 2); $rows['Status'] = ucfirst($booking->status); @endphp
    @foreach($rows as $k=>$v)
      <div class="flex justify-between gap-4 px-4 py-3 {{ $k==='Estimated total' ? 'bg-paint font-semibold' : '' }}"><dt class="text-ink/60">{{ $k }}</dt><dd class="font-semibold text-right">{{ $v }}</dd></div>
    @endforeach
  </dl>
  <p class="mt-3 text-xs text-ink/60">Late return, damage and fuel charges, if any, are added at return.</p>
  <a href="{{ route('cars.index') }}" class="btn btn-ghost mt-6">Browse more cars</a>
</div>
@endsection
