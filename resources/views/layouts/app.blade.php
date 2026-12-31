<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'HANSA Aircraft Services PLC — Station Control')</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="preload" as="image" href="/images/bg-aircraft.jpg">
<style>
  body.login-bg {
    background: linear-gradient(180deg, #7db3e8 0%, #cfe4f7 55%, #eaf3fb 100%), url('/images/bg-aircraft.jpg') center/cover no-repeat;
    background-image: url('/images/bg-aircraft.jpg');
    background-size: cover; background-position: center;
    min-height: 100vh;
  }
  body.app-bg { background: #e9edf2; min-height: 100vh; }
  body.dashboard-bg { background: linear-gradient(rgba(7,28,58,.82), rgba(7,28,58,.86)), url('/images/bg-aircraft.jpg') center/cover no-repeat; min-height: 100vh; }
  .dash-card { background: rgba(255,255,255,.10); border: 1px solid rgba(255,255,255,.22); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); border-radius: 12px; color: #fff; transition: transform .18s ease, background .18s ease; }
  a.dash-card:hover, button.dash-card:hover { transform: translateY(-3px); background: rgba(255,255,255,.17); }
  .dash-card.denied { opacity: .55; cursor: not-allowed; }
  .dash-card.denied:hover { transform: none; }
  .glass {
    background: rgba(255,255,255,0.35);
    backdrop-filter: blur(18px) saturate(1.4); -webkit-backdrop-filter: blur(18px) saturate(1.4);
    border: 1px solid rgba(255,255,255,0.55);
    box-shadow: 0 8px 32px rgba(10,42,94,0.18);
    border-radius: 14px;
  }
  .glass-solid {
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.65);
    box-shadow: 0 8px 32px rgba(10,42,94,0.12);
    border-radius: 14px;
  }
  .glass-card { transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease; cursor: pointer; }
  .glass-card:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(10,42,94,0.20); border-color: #0f298f; }
  .glass-card:active, .glass-card.pressed { transform: scale(.96); box-shadow: 0 0 0 3px rgba(15,41,143,.35), 0 10px 28px rgba(15,41,143,.20); }
  @keyframes rise { from { opacity: 0; transform: translateY(10px) scale(.98); } to { opacity: 1; transform: none; } }
  .rise { animation: rise .25s ease-out both; animation-delay: var(--d, 0ms); }
  @media (prefers-reduced-motion: reduce) { .rise { animation: none; } .glass-card { transition: none; } }
  .glass-card.selected { background: rgba(255,255,255,0.50); border: 2px solid #0f298f; box-shadow: 0 10px 28px rgba(15,41,143,0.20); }
  .btn-primary { background: #0f298f; color: #fff; }
  .btn-primary:hover { background: #0c216f; }
  .brand-band { background: #fff; color: #0a2a5e; border-bottom: 1px solid #d7dce3; }
  .navy { background: #0a2a5e; }
  .text-navy { color: #0a2a5e; }
  .text-brand { color: #0f298f; }
  table.aviet { border-collapse: collapse; width: 100%; font-size: 11px; }
  table.aviet th { background: #1e3a8a; color: #fff; text-transform: uppercase; font-weight: 700; text-align: left; padding: 6px 6px; border: 1px solid #1e3a8a; white-space: nowrap; }
  table.aviet th input { width: 100%; margin-top: 4px; padding: 2px 4px; font-size: 11px; color: #1c2733; border: 1px solid #cbd5e1; border-radius: 3px; text-transform: none; font-weight: 400; }
  table.aviet td { padding: 5px 6px; border: 1px solid #d7dce3; white-space: nowrap; vertical-align: middle; }
  table.aviet tbody tr:nth-child(even) { background: #f4f6f9; }
  table.aviet tbody tr:hover { background: #e8eef7; }
</style>
</head>
@php
  $bodyBg = 'login-bg';
  if ($__env->hasSection('dashboard_bg')) $bodyBg = 'dashboard-bg';
  elseif ($__env->hasSection('plain_bg')) $bodyBg = 'app-bg';
@endphp
<body class="text-slate-800 {{ $bodyBg }}">
@if(session('demo_logged_in'))
<nav class="navy text-white">
  <div class="w-full px-4 h-16 flex items-center gap-4">
    <a href="/dashboard" class="flex items-center gap-2 font-bold whitespace-nowrap">
      <img src="/images/hansa-logo-256.png" alt="HANSA logo" class="w-10 h-10 rounded-full bg-white object-cover">
      <span>HANSA <span class="font-normal opacity-80 text-sm">Aircraft Services PLC</span></span>
    </a>
    <div class="hidden md:flex gap-1 ml-4 text-sm">
      <a href="/dashboard" class="px-3 py-2 rounded hover:bg-white/10">Home</a>
      <a href="/approvals" class="px-3 py-2 rounded hover:bg-white/10">Approvals</a>
      <a href="/stations" class="px-3 py-2 rounded hover:bg-white/10">Stations</a>
      <a href="/manuals" class="px-3 py-2 rounded hover:bg-white/10">Manuals</a>
    </div>
    <div class="ml-auto flex items-center gap-3 text-sm">
      <span class="opacity-80 hidden sm:inline">Dhaka Station</span>
      <form method="POST" action="/logout">@csrf<button class="px-3 py-1.5 rounded bg-white/10 hover:bg-white/20">Logout</button></form>
    </div>
  </div>
</nav>
@endif
<main class="@hasSection('full_width') w-full p-0 @else max-w-6xl mx-auto px-4 py-6 @endif">
  @if(session('ok'))<div class="mb-4 p-3 rounded bg-green-100 text-green-900 text-sm">{{ session('ok') }}</div>@endif
  @if(session('error'))<div class="mb-4 p-3 rounded bg-red-100 text-red-900 text-sm">{{ session('error') }}</div>@endif
  @yield('content')
</main>
<script>
  // Subtle station -> dashboard transition: the clicked station card gets a
  // press highlight, and the dashboard tiles rise in staggered, 250ms, as if
  // emerging from that card. Data is already rendered; animation only decorates it.
  document.querySelectorAll('[data-station]').forEach(function (card) {
    card.addEventListener('click', function () { card.classList.add('pressed'); });
  });
</script>
</body>
</html>
