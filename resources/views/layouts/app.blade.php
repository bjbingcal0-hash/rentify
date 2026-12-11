<!doctype html>
<html lang="en">
<head>
  @include('partials.head')
  <title>@yield('title', config('app.name').' | Car rental')</title>
  <meta name="description" content="@yield('description', 'Rent a car online. Sedans, SUVs, pickups and vans with clear daily rates.')">
</head>
<body class="bg-paint text-ink font-sans antialiased min-h-screen flex flex-col">
  <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 bg-lane text-asphalt px-3 py-2 rounded">Skip to content</a>
  <header class="sticky top-0 z-40 bg-asphalt text-paint">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
      <a href="{{ route('home') }}" class="font-display text-3xl tracking-wide leading-none truncate">{{ config('app.name') }}</a>
      <nav class="flex items-center gap-1 text-sm font-medium shrink-0">
        <a href="{{ route('cars.index') }}" class="px-3 py-2 rounded-md hover:bg-white/10 {{ request()->routeIs('cars.*') ? 'text-lane' : '' }}">Our cars</a>
        @auth @if(auth()->user()->is_admin)<a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-md bg-white/10 hover:bg-white/20">Dashboard</a>@endif
        @else <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-paint/60 hover:bg-white/10 hover:text-paint">Staff login</a> @endauth
      </nav>
    </div>
    <div class="lane-line {{ request()->routeIs('home') ? 'drive' : '' }}"></div>
  </header>

  <main id="main" class="flex-1">@yield('content')</main>

  <footer class="bg-asphalt text-paint/70 text-sm">
    <div class="lane-line"></div>
    <div class="max-w-6xl mx-auto px-4 py-8 grid gap-4 sm:grid-cols-2">
      <div><p class="font-display text-2xl text-paint">{{ config('app.name') }}</p><p class="mt-1">Self-drive car rental with flat daily rates.</p></div>
      <div class="sm:text-right"><p>Bring a valid driver's license at pickup.</p><p class="mt-1">&copy; {{ date('Y') }} {{ config('app.name') }}</p></div>
    </div>
  </footer>
</body>
</html>
