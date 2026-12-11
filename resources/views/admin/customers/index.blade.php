@extends('layouts.admin')
@section('title','Customers')
@section('content')
<div class="flex items-center justify-between"><h1 class="font-display text-4xl text-asphalt">Customers</h1>
  <a href="{{ route('admin.export','customers') }}" class="bg-white border border-concrete px-4 py-2 rounded text-sm font-semibold">Export to Excel (CSV)</a></div>
<form method="get" class="mt-4 flex flex-wrap gap-3 items-center">
  <input name="q" value="{{ request('q') }}" placeholder="Name, email, or phone" class="border border-concrete rounded px-3 py-2 text-sm w-64 bg-white">
  <label class="text-sm flex items-center gap-2"><input type="checkbox" name="blocked" value="1" @checked(request('blocked'))> Blocked only</label>
  <button class="bg-asphalt text-paint text-sm font-semibold px-4 py-2 rounded">Filter</button>
</form>
<div class="mt-4 bg-white border border-concrete rounded-md overflow-x-auto">
<table class="w-full text-sm">
  <thead class="text-left text-ink/60 border-b border-concrete"><tr><th class="p-3">Name</th><th>Contact</th><th>License</th><th>Bookings</th><th></th></tr></thead>
  <tbody class="divide-y divide-concrete">
  @forelse($customers as $c)
    <tr><td class="p-3 font-semibold">{{ $c->name }} @if($c->is_blocked)<span class="ml-1 text-xs bg-red-100 text-red-800 px-2 py-0.5 rounded">Blocked</span>@endif</td>
      <td>{{ $c->email }}<br><span class="text-ink/60">{{ $c->phone }}</span></td><td>{{ $c->license_number }}</td><td>{{ $c->bookings_count }}</td>
      <td class="p-3 text-right"><a href="{{ route('admin.customers.show',$c) }}" class="font-semibold underline decoration-lane decoration-2 underline-offset-4">Open</a></td></tr>
  @empty<tr><td colspan="5" class="p-8 text-center text-ink/60">No customers yet. They appear automatically when someone books.</td></tr>@endforelse
  </tbody>
</table></div>
<div class="mt-4">{{ $customers->links() }}</div>
@endsection
