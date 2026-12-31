<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'HANSA Aircraft Services PLC — Station Control')</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  body {
    background: linear-gradient(180deg, #7db3e8 0%, #cfe4f7 55%, #eaf3fb 100%), url('/images/bg-aircraft.jpg') center/cover fixed no-repeat;
    background-image: url('/images/bg-aircraft.jpg');
    background-size: cover; background-position: center; background-attachment: fixed;
    min-height: 100vh;
  }
  .glass {
    background: rgba(255,255,255,0.70);
    backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.65);
    box-shadow: 0 8px 32px rgba(10,42,94,0.12);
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
  .glass-card.selected { background: rgba(255,255,255,0.88); border: 2px solid #0f298f; box-shadow: 0 10px 28px rgba(15,41,143,0.20); }
  .btn-primary { background: linear-gradient(90deg, #159a6c, #0f298f); color: #fff; }
  .btn-primary:hover { opacity: .92; }
  .navy { background: #0a2a5e; }
  .text-navy { color: #0a2a5e; }
  .text-brand { color: #0f298f; }
</style>
</head>
<body class="text-slate-800">
@if(session('demo_logged_in'))
<nav class="navy text-white">
  <div class="max-w-6xl mx-auto px-4 h-16 flex items-center gap-4">
    <a href="/stations" class="flex items-center gap-2 font-bold whitespace-nowrap">
      <img src="/images/hansa-logo-256.png" alt="HANSA logo" class="w-10 h-10 rounded-full bg-white object-cover">
      <span>HANSA <span class="font-normal opacity-80 text-sm">Aircraft Services PLC</span></span>
    </a>
    <div class="hidden md:flex gap-1 ml-4 text-sm">
      <a href="/stations/DAC" class="px-3 py-2 rounded hover:bg-white/10">Home</a>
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
<div class="bg-amber-100/90 text-amber-900 text-xs sm:text-sm text-center px-3 py-2">Demo — sample data from the Aviet video. Not real operational data.</div>
<main class="max-w-6xl mx-auto px-4 py-6">
  @if(session('ok'))<div class="mb-4 p-3 rounded bg-green-100 text-green-900 text-sm">{{ session('ok') }}</div>@endif
  @if(session('error'))<div class="mb-4 p-3 rounded bg-red-100 text-red-900 text-sm">{{ session('error') }}</div>@endif
  @yield('content')
</main>
</body>
</html>
