@extends('layouts.admin')
@section('title','Reports')
@section('content')
<h1 class="font-display text-4xl text-asphalt">Profit report</h1>
<form method="get" class="mt-4 flex flex-wrap gap-3 items-end text-sm">
  <label class="font-medium">From<input type="date" name="from" value="{{ $from }}" class="border border-concrete rounded px-3 py-2 bg-white block"></label>
  <label class="font-medium">To<input type="date" name="to" value="{{ $to }}" class="border border-concrete rounded px-3 py-2 bg-white block"></label>
  <button class="bg-asphalt text-paint font-semibold px-4 py-2 rounded">Run report</button>
  <a href="{{ route('admin.export','payments') }}?from={{ $from }}&to={{ $to }}" class="bg-white border border-concrete px-4 py-2 rounded font-semibold">Export payments (CSV)</a>
  <a href="{{ route('admin.export','expenses') }}?from={{ $from }}&to={{ $to }}" class="bg-white border border-concrete px-4 py-2 rounded font-semibold">Export expenses (CSV)</a>
</form>
<p class="mt-2 text-sm text-ink/60">Income counts money actually received (payments minus refunds) in the period. Security deposits are not income.</p>

<div class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
  @foreach([['Income',$income],['Expenses',$expenseTotal],['Maintenance',$maintTotal],['Profit',$profit]] as [$l,$v])
    <div class="bg-white border border-concrete rounded-md p-4"><p class="text-sm text-ink/60">{{ $l }}</p><p class="font-display text-4xl {{ $l==='Profit' ? ($v < 0 ? 'text-red-700' : 'text-green-700') : 'text-asphalt' }}">{{ $v < 0 ? '-' : '' }}₱{{ number_format(abs($v)) }}</p></div>
  @endforeach
</div>
<p class="mt-3 text-sm">Deposits currently held (all time): <b>₱{{ number_format($depositsHeld,2) }}</b></p>

<div class="mt-6 grid lg:grid-cols-3 gap-6">
  <section class="lg:col-span-2 bg-white border border-concrete rounded-md overflow-x-auto">
    <h2 class="font-display text-2xl p-4 pb-0">By car</h2>
    <table class="w-full text-sm mt-2">
      <thead class="text-left text-ink/60 border-b border-concrete"><tr><th class="p-3">Car</th><th>Trips</th><th>Income</th><th>Costs</th><th>Profit</th></tr></thead>
      <tbody class="divide-y divide-concrete">
      @forelse($rows as $r)
        <tr><td class="p-3">{{ $r['car']->name }}<br><span class="text-ink/60">{{ $r['car']->plate_number }}</span></td><td>{{ $r['trips'] }}</td><td>₱{{ number_format($r['revenue']) }}</td><td>₱{{ number_format($r['cost']) }}</td>
          <td class="font-semibold {{ $r['profit'] < 0 ? 'text-red-700' : 'text-green-700' }}">{{ $r['profit'] < 0 ? '-' : '' }}₱{{ number_format(abs($r['profit'])) }}</td></tr>
      @empty<tr><td colspan="5" class="p-6 text-center text-ink/60">No activity in this period.</td></tr>@endforelse
      </tbody>
    </table>
  </section>
  <section class="bg-white border border-concrete rounded-md h-fit">
    <h2 class="font-display text-2xl p-4 pb-0">Expenses by category</h2>
    <ul class="divide-y divide-concrete mt-2 text-sm">
      @forelse($byCategory as $c)<li class="px-4 py-2 flex justify-between"><span>{{ $c->category }}</span><span>₱{{ number_format($c->s) }}</span></li>@empty<li class="px-4 py-6 text-center text-ink/60">None.</li>@endforelse
    </ul>
  </section>
</div>
<p class="mt-3 text-xs text-ink/60">General business expenses (not tied to a car) are in the totals above but not in the "By car" table.</p>
@endsection
