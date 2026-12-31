@extends('layouts.app')
@section('title', 'Welcome to HANSA ' . $station['city'] . ' (' . $station['code'] . ') Station Control')
@section('content')
<h1 class="text-2xl font-bold text-navy">Welcome to HANSA Aircraft Services {{ $station['city'] }} ({{ $station['code'] }}) Station Control</h1>
<p class="text-sm text-slate-700 mt-1">{{ $station['name'] }} @if($station['country'])— {{ $station['country'] }}@endif.</p>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
  <a href="/stations/{{ $station['code'] }}/activity" class="glass glass-card rise p-5 block" style="--d: 0ms">
    <b class="text-navy">{{ $station['city'] }} ({{ $station['code'] }}) Activity</b>
    <span class="block text-sm text-slate-600 mt-1">WIP Activity Report — 217 entries.</span>
    <span class="inline-block mt-3 text-sm font-bold text-brand">Click Here &rarr;</span>
  </a>
  <a href="/stations/{{ $station['code'] }}/tools" class="glass glass-card rise p-5 block" style="--d: 60ms">
    <b class="text-navy">Tools</b>
    <span class="block text-sm text-slate-600 mt-1">Tools Control — calibration and due dates.</span>
    <span class="inline-block mt-3 text-sm font-bold text-brand">Click Here &rarr;</span>
  </a>
  <a href="/stations/{{ $station['code'] }}/chemicals" class="glass glass-card rise p-5 block" style="--d: 120ms">
    <b class="text-navy">Chemicals/Consumables</b>
    <span class="block text-sm text-slate-600 mt-1">15 entries — MSDS included.</span>
    <span class="inline-block mt-3 text-sm font-bold text-brand">Click Here &rarr;</span>
  </a>
  <a href="/stations/{{ $station['code'] }}/parts" class="glass glass-card rise p-5 block" style="--d: 180ms">
    <b class="text-navy">Parts</b>
    <span class="block text-sm text-slate-600 mt-1">Parts Control — 208 entries.</span>
    <span class="inline-block mt-3 text-sm font-bold text-brand">Click Here &rarr;</span>
  </a>
  <a href="/stations/{{ $station['code'] }}/staff" class="glass glass-card rise p-5 block" style="--d: 240ms">
    <b class="text-navy">Staff</b>
    <span class="block text-sm text-slate-600 mt-1">Station staff — planned for Phase 2.</span>
    <span class="inline-block mt-3 text-sm font-bold text-brand">Click Here &rarr;</span>
  </a>
</div>
@endsection
