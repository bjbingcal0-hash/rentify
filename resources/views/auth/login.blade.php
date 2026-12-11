@extends('layouts.app')
@section('title', 'Staff login | '.config('app.name'))
@section('content')
<div class="max-w-sm mx-auto px-4 py-14 md:py-20">
  <h1 class="font-display text-5xl text-asphalt leading-none">Staff login</h1>
  <p class="mt-2 text-sm text-ink/70">For team members only. Customers don't need an account.</p>
  <form method="post" action="{{ url('/login') }}" class="mt-6 bg-white border border-concrete rounded-xl shadow-soft p-5 space-y-4">
    @csrf
    @error('email')<p role="alert" class="text-sm text-red-700 bg-red-50 border border-red-200 rounded-lg px-3 py-2">{{ $message }}</p>@enderror
    <label class="block text-sm font-medium">Email<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="mt-1 w-full border border-concrete rounded-lg px-3 py-2 bg-white"></label>
    <label class="block text-sm font-medium">Password<input type="password" name="password" required autocomplete="current-password" class="mt-1 w-full border border-concrete rounded-lg px-3 py-2 bg-white"></label>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Keep me signed in</label>
    <button class="btn btn-dark w-full">Sign in</button>
  </form>
</div>
@endsection
