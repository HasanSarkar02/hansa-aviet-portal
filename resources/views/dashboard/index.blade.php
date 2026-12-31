@extends('layouts.app')
@section('title', 'Welcome to HANSA Aircraft Services — Dashboard')
@section('dashboard_bg', true)
@section('content')
@php
  $icons = [
    'monitor' => '<rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
    'mail' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 5L2 7"/>',
    'database' => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"/>',
    'help' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/><path d="m4.9 4.9 4.2 4.2M14.9 14.9l4.2 4.2M19.1 4.9l-4.2 4.2M9.1 14.9l-4.2 4.2"/>',
    'file' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h6"/>',
    'truck' => '<path d="M1 3h15v13H1z"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
    'users' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    'pin' => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
    'globe' => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
    'check' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/>',
    'clipboard' => '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/><path d="m9 14 2 2 4-4"/>',
    'book' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
  ];
  $cards = [
    ['HANSA Internal', 'Web platform for internal uses', null, true, 'monitor'],
    ['HANSA Webmail', 'Web platform to access your emails', null, true, 'mail'],
    ['HANSA Records', 'Self-hosted storage platform', null, true, 'database'],
    ['HANSA Helpdesk', 'Help desk & shared mailbox', null, true, 'help'],
    ['HANSA Contracts', '', null, true, 'file'],
    ['HANSA Approved Suppliers', '', null, true, 'truck'],
    ['HANSA Personnel', '', null, true, 'users'],
    ['HANSA Stations', '', '/stations', false, 'pin'],
    ['HANSA Website', '', 'website', false, 'globe'],
    ['HANSA Approvals', '', '/approvals', false, 'check'],
    ['HANSA Quality', '', null, true, 'clipboard'],
    ['HANSA Manuals', '', '/manuals', false, 'book'],
  ];
@endphp
<div class="max-w-4xl mx-auto px-4 pt-10 pb-12">
  <h1 class="rise text-2xl md:text-3xl font-semibold text-white text-center">Welcome to HANSA Aircraft Services</h1>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
    @foreach($cards as $i => [$name, $sub, $url, $denied, $icon])
      @if($url && $url !== 'website')
        <a href="{{ $url }}" class="dash-card rise p-5 flex flex-col items-center text-center min-h-[150px] justify-center" style="--d: {{ $i * 40 }}ms">
      @elseif($url === 'website')
        <button onclick="alert('The HANSA public website link will be added once confirmed. Please contact HANSA IT.')" class="dash-card rise p-5 flex flex-col items-center text-center min-h-[150px] justify-center" style="--d: {{ $i * 40 }}ms">
      @else
        <button onclick="alert('Access denied. Please contact HANSA IT for access to {{ $name }}.')" class="dash-card denied rise p-5 flex flex-col items-center text-center min-h-[150px] justify-center" style="--d: {{ $i * 40 }}ms">
      @endif
        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="w-9 h-9 opacity-90">{!! $icons[$icon] !!}</svg>
        <span class="font-semibold mt-3 leading-snug">{{ $name }}</span>
        @if($sub)<span class="text-xs opacity-75 mt-1 leading-snug">{{ $sub }}</span>@endif
        @if($denied)
          <span class="text-xs opacity-60 mt-3">Access Denied</span>
        @else
          <span class="mt-3 text-xl leading-none">&rarr;</span>
        @endif
      @if($url && $url !== 'website')
        </a>
      @else
        </button>
      @endif
    @endforeach
  </div>
</div>
@endsection
