@extends('layouts.app')
@section('title', 'Dhaka (DAC) (WIP) Activity Report — HANSA')
@section('full_width', true)
@section('plain_bg', true)
@section('content')
@php
  $cols = [
    'flight_date' => 'Flight Date', 'flight_number' => 'Flight Number', 'operator' => 'Operator',
    'aircraft_reg' => 'Aircraft Reg', 'aircraft_type' => 'Aircraft Type', 'sta_gmt' => 'STA GMT',
    'ata_gmt' => 'ATA GMT', 'std_gmt' => 'STD GMT', 'atd_gmt' => 'ATD GMT', 'time_elapsed' => 'Time Elapsed',
    'oil_uplift' => 'Oil Uplift', 'hyd_uplift' => 'Hyd Uplift', 'sector' => 'Sector', 'defects' => 'Defects',
    'etops' => 'ETOPS', 'daily_check' => 'Daily Check', 'weekly_check' => 'Weekly Check',
    'tech_log' => 'Tech Log', 'extra_services' => 'Extra Services', 'cs_mh' => 'CS M/H',
    'mex_mh' => 'MEX M/H', 'remarks' => 'Remarks',
  ];
  $filters = $filters ?? [];
@endphp
<div class="brand-band text-white px-3 py-3 flex flex-wrap items-center gap-3">
  <div class="flex gap-2">
    <a href="/stations/{{ $station['code'] }}/activity/create" class="px-3 py-1.5 rounded bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold">New Activity</a>
    <a href="/stations/{{ $station['code'] }}/activity/export" class="px-3 py-1.5 rounded bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold">Export</a>
  </div>
  <h1 class="flex-1 text-center text-lg md:text-xl font-bold">Dhaka ({{ $station['code'] }}) (WIP) Activity Report</h1>
  <div class="w-[190px] hidden md:block"></div>
</div>

<div class="bg-white border border-slate-300 border-t-0">
  <form method="GET" id="activity-filter">
    <div class="flex flex-wrap items-center gap-2 px-3 py-2 border-b border-slate-300">
      <button type="button" onclick="window.print()" class="px-2 py-1 rounded border border-slate-300 bg-slate-50 text-xs">Copy</button>
      <a href="/stations/{{ $station['code'] }}/activity/export" class="px-2 py-1 rounded border border-slate-300 bg-slate-50 text-xs">CSV</a>
      <a href="/stations/{{ $station['code'] }}/activity/export" class="px-2 py-1 rounded border border-slate-300 bg-slate-50 text-xs">Excel</a>
      <button type="button" onclick="window.print()" class="px-2 py-1 rounded border border-slate-300 bg-slate-50 text-xs">Print</button>
      <label class="text-xs ml-2">Show
        <select name="per_page" onchange="this.form.submit()" class="border rounded px-1 py-1 text-xs">
          <option value="10" selected>10</option>
        </select> entries</label>
      @if($q)<input type="hidden" name="q" value="{{ $q }}">@endif
      <div class="ml-auto flex items-center gap-2 text-xs">
        <label>Search:</label>
        <input type="text" name="q" value="{{ $q }}" placeholder="" class="border rounded px-2 py-1 text-xs w-48">
        <button class="btn-primary px-3 py-1.5 rounded text-xs font-semibold">Search</button>
        @if($q || $filters)<a href="/stations/{{ $station['code'] }}/activity" class="px-2 py-1 rounded border text-xs">Clear</a>@endif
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
          <td>{{ $r->flight_date?->format('Y-m-d') }}</td><td>{{ $r->flight_number }}</td><td>{{ $r->operator }}</td><td>{{ $r->aircraft_reg }}</td><td>{{ $r->aircraft_type }}</td><td>{{ $r->sta_gmt }}</td><td>{{ $r->ata_gmt }}</td><td>{{ $r->std_gmt }}</td><td>{{ $r->atd_gmt }}</td><td>{{ $r->time_elapsed }}</td><td>{{ $r->oil_uplift }}</td><td>{{ $r->hyd_uplift }}</td><td>{{ $r->sector }}</td><td>{{ $r->defects }}</td><td>{{ $r->etops }}</td><td>{{ $r->daily_check }}</td><td>{{ $r->weekly_check }}</td><td>{{ $r->tech_log }}</td><td>{{ $r->extra_services }}</td><td>{{ $r->cs_mh }}</td><td>{{ $r->mex_mh }}</td><td>{{ $r->remarks }}</td>
          <td>
            <a href="/stations/{{ $station['code'] }}/activity/{{ $r->id }}/edit" class="px-2 py-0.5 rounded bg-blue-600 text-white">Edit</a>
            <form method="POST" action="/stations/{{ $station['code'] }}/activity/{{ $r->id }}" class="inline" onsubmit="return confirm('Delete this activity?')">@csrf @method('DELETE')<button class="px-2 py-0.5 rounded bg-red-600 text-white">Delete</button></form>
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
