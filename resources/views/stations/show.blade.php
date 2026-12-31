@extends('layouts.app')
@section('title', 'Welcome to HANSA ' . $station['city'] . ' (' . $station['code'] . ') Station Control')
@section('content')
<h1 class="text-2xl font-bold text-navy">Welcome to HANSA Aircraft Services {{ $station['city'] }} ({{ $station['code'] }}) Station Control</h1>
<p class="text-sm text-slate-700 mt-1">{{ $station['name'] }} @if($station['country'])— {{ $station['country'] }}@endif. Sample data from the Aviet video.</p>

<div class="flex flex-wrap gap-2 mt-5 text-sm">
  <a href="/stations/{{ $station['code'] }}/activity" class="px-4 py-2 rounded-lg bg-white/80 border font-medium">Activity</a>
  <a href="/stations/{{ $station['code'] }}/tools" class="px-4 py-2 rounded-lg bg-white/80 border font-medium">Tools</a>
  <a href="/stations/{{ $station['code'] }}/chemicals" class="px-4 py-2 rounded-lg bg-white/80 border font-medium">Chemicals/Consumables</a>
  <a href="/stations/{{ $station['code'] }}/parts" class="px-4 py-2 rounded-lg bg-white/80 border font-medium">Parts</a>
  <button onclick="alert('Staff is not in this demo — it was not shown in the Aviet video.')" class="px-4 py-2 rounded-lg bg-white/80 border font-medium">Staff</button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
  <a href="/stations/{{ $station['code'] }}/activity" class="glass glass-card rise p-5 block" style="--d: 0ms">
    <b class="text-navy">{{ $station['city'] }} ({{ $station['code'] }}) Activity</b>
    <span class="block text-sm text-slate-600 mt-1">WIP Activity Report — 217 entries (sample).</span>
    <span class="inline-block mt-3 text-sm font-bold text-brand">Click Here &rarr;</span>
  </a>
  <a href="/stations/{{ $station['code'] }}/tools" class="glass glass-card rise p-5 block" style="--d: 60ms">
    <b class="text-navy">Tools</b>
    <span class="block text-sm text-slate-600 mt-1">Tools Control — calibration and due dates.</span>
    <span class="inline-block mt-3 text-sm font-bold text-brand">Click Here &rarr;</span>
  </a>
  <a href="/stations/{{ $station['code'] }}/chemicals" class="glass glass-card rise p-5 block" style="--d: 120ms">
    <b class="text-navy">Chemicals/Consumables</b>
    <span class="block text-sm text-slate-600 mt-1">15 entries (sample) — MSDS included.</span>
    <span class="inline-block mt-3 text-sm font-bold text-brand">Click Here &rarr;</span>
  </a>
  <a href="/stations/{{ $station['code'] }}/parts" class="glass glass-card rise p-5 block" style="--d: 180ms">
    <b class="text-navy">Parts</b>
    <span class="block text-sm text-slate-600 mt-1">Parts Control — 208 entries (sample).</span>
    <span class="inline-block mt-3 text-sm font-bold text-brand">Click Here &rarr;</span>
  </a>
</div>
@endsection
