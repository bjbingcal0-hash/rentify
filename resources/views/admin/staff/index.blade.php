@extends('layouts.admin')
@section('title','Staff')
@section('content')
@php $in='border border-concrete rounded px-3 py-2 bg-white w-full text-sm'; @endphp
<h1 class="font-display text-4xl text-asphalt">Staff accounts</h1>
<p class="text-sm text-ink/70 mt-1"><b>Admin</b>: everything, including payments deletion, expenses, reports, pricing and staff. <b>Staff</b>: day-to-day work (bookings, check-in/out, payments, customers, cars, maintenance, documents) but no financial reports or settings.</p>
<form method="post" action="{{ route('admin.staff.store') }}" class="mt-6 bg-white border border-concrete rounded-md p-4 grid sm:grid-cols-5 gap-3 text-sm items-end">@csrf
  <label class="font-medium">Name<input name="name" value="{{ old('name') }}" required class="{{ $in }}"></label>
  <label class="font-medium">Email<input type="email" name="email" value="{{ old('email') }}" required class="{{ $in }}"></label>
  <label class="font-medium">Password (min 8)<input type="password" name="password" required minlength="8" autocomplete="new-password" class="{{ $in }}"></label>
  <label class="font-medium">Role<select name="role" class="{{ $in }}"><option value="staff">Staff</option><option value="admin">Admin</option></select></label>
  <button class="bg-lane text-asphalt font-semibold py-2 rounded">Create account</button>
</form>
<div class="mt-4 bg-white border border-concrete rounded-md divide-y divide-concrete">
@foreach($users as $u)
  <div class="p-3 flex flex-wrap items-center gap-3 text-sm">
    <div class="w-64"><b>{{ $u->name }}</b>@if($u->id===auth()->id()) <span class="text-ink/60">(you)</span>@endif<br><span class="text-ink/60">{{ $u->email }}</span></div>
    <form method="post" action="{{ route('admin.staff.update',$u) }}" class="flex flex-wrap gap-2 items-center flex-1">@csrf @method('PUT')
      <select name="role" class="{{ $in }} !w-28"><option value="staff" @selected($u->role==='staff')>Staff</option><option value="admin" @selected($u->role==='admin')>Admin</option></select>
      <input type="password" name="password" placeholder="New password (optional)" minlength="8" autocomplete="new-password" class="{{ $in }} !w-56">
      <button class="bg-asphalt text-paint font-semibold px-4 py-2 rounded">Save</button>
    </form>
    @if($u->id !== auth()->id())<form method="post" action="{{ route('admin.staff.destroy',$u) }}" onsubmit="return confirm('Delete {{ addslashes($u->name) }}?')">@csrf @method('DELETE')<button class="text-red-700 hover:underline">Delete</button></form>@endif
  </div>
@endforeach
</div>
@endsection
