<!doctype html>
<html lang="en">
<head>@include('partials.head')<title>@yield('title') | Admin</title></head>
<body class="bg-paint text-ink font-sans antialiased min-h-screen">
  @php
    $u = auth()->user();
    $icons = [
      'dashboard' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
      'calendar' => '<path d="M8 2v4M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
      'bookings' => '<rect width="8" height="4" x="8" y="2" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4M12 16h4M8 11h.01M8 16h.01"/>',
      'car' => '<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/>',
      'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
      'wrench' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
      'file' => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z"/><path d="M14 2v4a2 2 0 0 0 2 2h4M10 9H8M16 13H8M16 17H8"/>',
      'receipt' => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8M12 17.5v-11"/>',
      'chart' => '<path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/>',
      'tag' => '<path d="M12.6 2.6A2 2 0 0 0 11.2 2H4a2 2 0 0 0-2 2v7.2a2 2 0 0 0 .6 1.4l8.7 8.7a2.4 2.4 0 0 0 3.4 0l6.6-6.6a2.4 2.4 0 0 0 0-3.4z"/><circle cx="7.5" cy="7.5" r=".5"/>',
      'shield' => '<path d="M20 13c0 5-3.5 7.5-7.7 8.9a1 1 0 0 1-.6 0C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.2-2.7a1.2 1.2 0 0 1 1.6 0C14.5 3.8 17 5 19 5a1 1 0 0 1 1 1z"/>',
      'activity' => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
    ];
    $groups = ['Operations' => [
      ['admin.dashboard','Dashboard','admin.dashboard','dashboard'],['admin.calendar','Calendar','admin.calendar','calendar'],
      ['admin.bookings.index','Bookings','admin.bookings.*','bookings'],['admin.cars.index','Cars','admin.cars.*','car'],
      ['admin.customers.index','Customers','admin.customers.*','users'],['admin.maintenance.index','Maintenance','admin.maintenance.*','wrench'],
      ['admin.documents.index','Documents','admin.documents.*','file']]];
    if ($u->isAdmin()) {
      $groups['Business'] = [['admin.expenses.index','Expenses','admin.expenses.*','receipt'],['admin.reports','Reports','admin.reports','chart'],
        ['admin.promos.index','Pricing','admin.promos.*|admin.extras.*','tag']];
      $groups['System'] = [['admin.staff.index','Staff','admin.staff.*','shield'],['admin.activity','Activity log','admin.activity','activity']];
    }
  @endphp

  {{-- Mobile top bar --}}
  <div class="lg:hidden sticky top-0 z-30 bg-asphalt text-paint">
    <div class="h-14 px-4 flex items-center justify-between">
      <a href="{{ route('admin.dashboard') }}" class="font-display text-2xl leading-none truncate">{{ config('app.name') }}</a>
      <button id="menuBtn" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Open menu" class="w-11 h-11 -mr-2 flex items-center justify-center rounded-md hover:bg-white/10">
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>
    <div class="lane-line"></div>
  </div>
  <div id="overlay" class="hidden lg:hidden fixed inset-0 z-40 bg-black/50"></div>

  <div class="lg:flex">
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full transition-transform lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:shrink-0 bg-asphalt text-paint flex flex-col">
      <div class="px-5 pt-5 pb-4">
        <a href="{{ route('admin.dashboard') }}" class="font-display text-3xl leading-none block">{{ config('app.name') }}</a>
        <p class="text-xs text-paint/50 mt-1">Staff dashboard</p>
      </div>
      <div class="lane-line mx-5"></div>
      <nav class="flex-1 overflow-y-auto px-3 pb-4" aria-label="Admin">
        @foreach($groups as $heading => $items)
          <p class="px-3 mt-5 mb-1 text-xs text-paint/45">{{ $heading }}</p>
          @foreach($items as [$route,$label,$pattern,$icon])
            @php $active = request()->routeIs(...explode('|',$pattern)); @endphp
            <a href="{{ route($route) }}" @if($active) aria-current="page" @endif
               class="flex items-center gap-3 px-3 py-2.5 rounded-md text-sm font-medium {{ $active ? 'bg-lane text-asphalt' : 'text-paint/80 hover:bg-white/10 hover:text-paint' }}">
              <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$icon] !!}</svg>{{ $label }}
            </a>
          @endforeach
        @endforeach
      </nav>
      <div class="border-t border-white/10 p-4 text-sm">
        <p class="font-semibold truncate">{{ $u->name }}</p>
        <p class="text-paint/50 text-xs">{{ ucfirst($u->role) }}</p>
        <div class="mt-3 flex items-center gap-4">
          <a href="{{ route('home') }}" class="text-paint/70 hover:text-lane">View site</a>
          <form method="post" action="{{ route('logout') }}">@csrf<button class="text-paint/70 hover:text-lane">Sign out</button></form>
        </div>
      </div>
    </aside>

    <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
      <div class="max-w-6xl mx-auto">
        @if(session('ok'))<div role="status" class="mb-6 bg-green-50 border border-green-200 text-green-900 text-sm rounded-lg px-4 py-3">{{ session('ok') }}</div>@endif
        @if($errors->any())<div role="alert" class="mb-6 bg-red-50 border border-red-200 text-red-800 text-sm rounded-lg px-4 py-3">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
        @yield('content')
      </div>
    </main>
  </div>

  <style>
    main table thead th{font-weight:600;white-space:nowrap}
    main table tbody tr:hover{background:rgba(232,230,225,.25)}
    @media (max-width:767px){
      table.stackable thead{display:none}
      table.stackable,table.stackable tbody,table.stackable tr,table.stackable td{display:block;width:100%}
      table.stackable tr{padding:.75rem 1rem}
      table.stackable td{display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;padding:.3rem 0!important;text-align:right}
      table.stackable td::before{content:attr(data-label);flex:none;font-weight:600;color:rgba(43,48,54,.6);text-align:left}
      table.stackable td:not([data-label])::before,table.stackable td[data-label=""]::before{display:none}
      table.stackable td:empty{display:none}
    }
  </style>
  <script>
  (() => {
    // Mobile drawer
    const sb = document.getElementById('sidebar'), ov = document.getElementById('overlay'), btn = document.getElementById('menuBtn');
    const set = open => {
      sb.classList.toggle('-translate-x-full', !open); ov.classList.toggle('hidden', !open);
      btn.setAttribute('aria-expanded', open); btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      document.body.classList.toggle('overflow-hidden', open && innerWidth < 1024);
    };
    btn.addEventListener('click', () => set(btn.getAttribute('aria-expanded') !== 'true'));
    ov.addEventListener('click', () => set(false));
    addEventListener('keydown', e => { if (e.key === 'Escape') set(false); });
    addEventListener('resize', () => { if (innerWidth >= 1024) set(false); });

    // Turn wide tables into stacked cards on phones (skips the calendar grid)
    document.querySelectorAll('main table').forEach(t => {
      const heads = [...t.querySelectorAll('thead th')];
      if (!heads.length || heads.length > 12) return;
      t.classList.add('stackable');
      t.querySelectorAll('tbody tr').forEach(tr => [...tr.children].forEach((td, i) => {
        if (td.tagName === 'TD' && !td.hasAttribute('colspan')) td.dataset.label = (heads[i]?.textContent || '').trim();
      }));
    });
  })();
  </script>
</body>
</html>
