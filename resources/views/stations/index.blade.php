@extends('layouts.app')
@section('title', 'HANSA Aircraft Services Stations Control')
@section('content')
<div class="flex flex-wrap items-start justify-between gap-3 mb-5">
  <div>
    <h1 class="text-2xl font-bold text-navy">HANSA Aircraft Services Stations Control</h1>
    <p class="text-sm text-slate-700 mt-1">Select a station to open its dashboard. Sample stations from the Aviet video.</p>
  </div>
  <button onclick="alert('Request Station Addition is not part of this demo. Please contact HANSA IT.')" class="btn-primary px-4 py-2.5 rounded-lg text-sm font-semibold">Request Station Addition</button>
</div>
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
  @foreach($stations as $s)
  <a href="/stations/{{ $s['code'] }}" data-station="{{ $s['code'] }}" class="glass glass-card rise p-5 block {{ $s['code'] === 'DAC' ? 'selected' : '' }}" style="--d: {{ $loop->index * 40 }}ms">
    <div class="flex items-start justify-between">
      <span class="text-2xl font-extrabold text-navy tracking-wide">{{ $s['code'] }}</span>
      @if($s['code'] === 'DAC')<span class="text-[11px] font-bold text-white px-2 py-1 rounded-full" style="background:linear-gradient(90deg,#159a6c,#0f298f)">Selected</span>@endif
    </div>
    <div class="font-medium mt-1">{{ $s['city'] }}</div>
    <div class="text-xs text-slate-600 mt-1">{{ $s['name'] }}</div>
    @if($s['country'])<div class="text-xs text-slate-500 mt-1">{{ $s['country'] }}</div>@endif
  </a>
  @endforeach
</div>
<p class="text-xs text-slate-600 mt-5">Other stations show the same DAC sample data, clearly labelled as sample, in this demo.</p>
@endsection
