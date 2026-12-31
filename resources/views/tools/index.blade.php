@extends('layouts.app')
@section('title', 'Dhaka Station Tools Control — HANSA')
@section('full_width', true)
@section('plain_bg', true)
@section('content')
@php
  $cols = [
    'tool_no' => 'Tool No', 'control_no' => 'Control No', 'specification' => 'Specification',
    'part_description' => 'Part Description', 'serial_no' => 'Serial No', 'status' => 'Status',
    'application' => 'Application', 'position' => 'Position', 'domain' => 'Domain',
    'calibration_date' => 'Calibration Date', 'due_date' => 'Due Date',
    'periodic_maintenance' => 'Periodic Maintenance', 'certificates' => 'Certificates', 'remarks' => 'Remarks',
  ];
  $filters = $filters ?? [];
@endphp
<div class="brand-band px-3 py-3 flex flex-wrap items-center gap-3">
  <div class="flex gap-2">
    <a href="/stations/{{ $station['code'] }}/tools/create" class="btn-primary px-3 py-1.5 rounded text-xs font-semibold">New Tool</a>
    <button type="button" onclick="window.print()" class="btn-primary px-3 py-1.5 rounded text-xs font-semibold">Export</button>
  </div>
  <h1 class="flex-1 text-center text-lg md:text-xl font-bold">Dhaka Station Tools Control</h1>
  <div class="w-[190px] hidden md:block"></div>
</div>
<div class="bg-white border border-slate-300 border-t-0">
  <form method="GET" id="tools-filter">
    <div class="flex flex-wrap items-center gap-2 px-3 py-2 border-b border-slate-300">
      <button type="button" onclick="window.print()" class="px-2 py-1 rounded border border-slate-300 bg-slate-50 text-xs">Copy</button>
      <button type="button" onclick="window.print()" class="px-2 py-1 rounded border border-slate-300 bg-slate-50 text-xs">CSV</button>
      <button type="button" onclick="window.print()" class="px-2 py-1 rounded border border-slate-300 bg-slate-50 text-xs">Excel</button>
      <button type="button" onclick="window.print()" class="px-2 py-1 rounded border border-slate-300 bg-slate-50 text-xs">Print</button>
      <label class="text-xs ml-2">Show
        <select name="per_page" onchange="this.form.submit()" class="border rounded px-1 py-1 text-xs">@foreach([10,20,50,100] as $n)<option value="{{ $n }}" @if(($perPage ?? 10) == $n) selected @endif>{{ $n }}</option>@endforeach</select> entries</label>
      @if($q)<input type="hidden" name="q" value="{{ $q }}">@endif
      <div class="ml-auto flex items-center gap-2 text-xs">
        <label>Search:</label>
        <input type="text" name="q" value="{{ $q }}" class="border rounded px-2 py-1 text-xs w-48">
        <button class="btn-primary px-3 py-1.5 rounded text-xs font-semibold">Search</button>
        @if($q || $filters)<a href="/stations/{{ $station['code'] }}/tools" class="px-2 py-1 rounded border text-xs">Clear</a>@endif
      </div>
    </div>
    <div class="overflow-x-auto">
    <table class="aviet">
      <thead><tr>
        @foreach($cols as $key => $label)
          <th>{{ $label }}<br><input type="text" name="filter[{{ $key }}]" value="{{ $filters[$key] ?? '' }}" placeholder="All" onchange="this.form.submit()"></th>
        @endforeach
        <th>Actions</th>
      </tr></thead>
      <tbody>
      @foreach($rows as $r)
        <tr>
          <td>{{ $r->tool_no }}</td><td>{{ $r->control_no }}</td><td>{{ $r->specification }}</td><td>{{ $r->part_description }}</td><td>{{ $r->serial_no }}</td><td>{{ $r->status }}</td><td>{{ $r->application }}</td><td>{{ $r->position }}</td><td>{{ $r->domain }}</td><td>{{ $r->calibration_date?->format('Y-m-d') }}</td><td>{{ $r->due_date?->format('Y-m-d') }}</td><td>{{ $r->periodic_maintenance }}</td><td>{{ $r->certificates }}</td><td>{{ $r->remarks }}</td>
          <td>
            <a href="/stations/{{ $station['code'] }}/tools/{{ $r->id }}/edit" class="px-2 py-0.5 rounded bg-blue-600 text-white">Edit</a>
            <form method="POST" action="/stations/{{ $station['code'] }}/tools/{{ $r->id }}" class="inline" onsubmit="return confirm('Delete this tool?')">@csrf @method('DELETE')<button class="px-2 py-0.5 rounded bg-red-600 text-white">Delete</button></form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
    </div>
  </form>
  <div class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 text-xs text-slate-600">
    <span>Showing {{ $rows->firstItem() }} to {{ $rows->lastItem() }} of {{ $rows->total() }} entries</span>
    <nav class="flex items-center gap-1">
      @if($rows->onFirstPage())<span class="px-2 py-1 text-slate-400">Previous</span>@else<a href="{{ $rows->previousPageUrl() }}" class="px-2 py-1 border rounded">Previous</a>@endif
      @php $current = $rows->currentPage(); $last = $rows->lastPage(); $pages = array_unique(array_merge([1,2,3,4,5], [$last-1,$last], [$current-1,$current,$current+1])); sort($pages); $prev = 0; @endphp
      @foreach($pages as $p)
        @if($p < 1 || $p > $last) @continue @endif
        @if($p - $prev > 1)<span class="px-1">…</span>@endif
        @if($p === $current)<span class="px-2 py-1 border rounded bg-slate-200 font-bold">{{ $p }}</span>@else<a href="{{ $rows->url($p) }}" class="px-2 py-1 border rounded bg-white">{{ $p }}</a>@endif
        @php $prev = $p; @endphp
      @endforeach
      @if($rows->hasMorePages())<a href="{{ $rows->nextPageUrl() }}" class="px-2 py-1 border rounded">Next</a>@else<span class="px-2 py-1 text-slate-400">Next</span>@endif
    </nav>
  </div>
</div>
@endsection
