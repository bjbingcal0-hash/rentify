@extends('layouts.admin')
@section('title','Activity log')
@section('content')
<h1 class="font-display text-4xl text-asphalt">Activity log</h1>
<form method="get" class="mt-4"><select name="user_id" onchange="this.form.submit()" class="border border-concrete rounded px-3 py-2 text-sm bg-white"><option value="">All staff</option>
  @foreach($users as $u)<option value="{{ $u->id }}" @selected(request('user_id')==$u->id)>{{ $u->name }}</option>@endforeach</select></form>
<div class="mt-3 bg-white border border-concrete rounded-md overflow-x-auto">
<table class="w-full text-sm">
  <thead class="text-left text-ink/60 border-b border-concrete"><tr><th class="p-3">When</th><th>Who</th><th>Action</th><th>Details</th></tr></thead>
  <tbody class="divide-y divide-concrete">
  @forelse($logs as $l)
    <tr><td class="p-3 whitespace-nowrap">{{ $l->created_at->format('M j, Y g:i A') }}</td><td>{{ $l->user?->name ?? 'System / deleted user' }}</td><td><code class="text-xs bg-concrete/60 px-1 rounded">{{ $l->action }}</code></td><td>{{ $l->description }}</td></tr>
  @empty<tr><td colspan="4" class="p-8 text-center text-ink/60">Nothing logged yet.</td></tr>@endforelse
  </tbody>
</table></div>
<div class="mt-4">{{ $logs->links() }}</div>
@endsection
