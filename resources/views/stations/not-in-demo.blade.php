@extends('layouts.app')
@section('title', $page . ' — Coming soon')
@section('content')
<div class="glass-solid max-w-xl mx-auto p-8 text-center">
  <h1 class="text-xl font-bold text-navy">{{ $page }} — coming soon</h1>
  <p class="text-sm text-slate-600 mt-2">This section is planned for Phase 2.</p>
  <a href="/stations" class="btn-primary inline-block mt-6 px-5 py-2.5 rounded-lg font-semibold">Back to Stations</a>
</div>
@endsection
