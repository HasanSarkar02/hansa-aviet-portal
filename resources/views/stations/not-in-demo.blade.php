@extends('layouts.app')
@section('title', $page . ' — Not in demo')
@section('content')
<div class="glass-solid max-w-xl mx-auto p-8 text-center">
  <h1 class="text-xl font-bold text-navy">{{ $page }} — not in this demo</h1>
  <p class="text-sm text-slate-600 mt-2">{{ $page }} was visible in the Aviet portal navigation but its contents were not shown in the video, so it is not included in this demo. It is planned for Phase 2.</p>
  <a href="/stations" class="btn-primary inline-block mt-6 px-5 py-2.5 rounded-lg font-semibold">Back to Stations</a>
</div>
@endsection
