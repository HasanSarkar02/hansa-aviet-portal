@extends('layouts.app')
@section('title', 'Dhaka (DAC) (WIP) Activity Report — HANSA')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
  <h1 class="text-xl font-bold text-navy">Dhaka ({{ $station['code'] }}) (WIP) Activity Report</h1>
  <div class="flex gap-2">
    <a href="/stations/{{ $station['code'] }}/activity/create" class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">New Activity</a>
    <a href="/stations/{{ $station['code'] }}/activity/export" class="px-4 py-2 rounded-lg bg-white/90 border text-sm font-semibold">Export</a>
  </div>
</div>
<div class="glass-solid p-4">
  <form method="GET" class="flex flex-wrap gap-2 mb-3">
    <input type="text" name="q" value="{{ $q }}" placeholder="Search flight, operator, reg, tech log…" class="flex-1 min-w-[220px] border rounded-lg px-3 py-2 text-sm bg-white">
    <button class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">Search</button>
    <button type="button" onclick="window.print()" class="px-4 py-2 rounded-lg bg-white border text-sm font-semibold">Print</button>
    <a href="/stations/{{ $station['code'] }}/activity/export" class="px-4 py-2 rounded-lg bg-white border text-sm font-semibold">CSV</a>
  </form>
  <div class="overflow-x-auto">
  <table class="w-full text-xs whitespace-nowrap border-collapse">
    <thead><tr class="bg-slate-100 text-left">
      <th class="p-2 border">Flight Date</th><th class="p-2 border">Flight Number</th><th class="p-2 border">Operator</th><th class="p-2 border">Aircraft Reg</th><th class="p-2 border">Aircraft Type</th><th class="p-2 border">STA GMT</th><th class="p-2 border">ATA GMT</th><th class="p-2 border">STD GMT</th><th class="p-2 border">ATD GMT</th><th class="p-2 border">Time Elapsed</th><th class="p-2 border">Oil Uplift</th><th class="p-2 border">Hyd Uplift</th><th class="p-2 border">Sector</th><th class="p-2 border">Defects</th><th class="p-2 border">ETOPS</th><th class="p-2 border">Daily Check</th><th class="p-2 border">Weekly Check</th><th class="p-2 border">Tech Log</th><th class="p-2 border">Extra Services</th><th class="p-2 border">CS M/H</th><th class="p-2 border">MEX M/H</th><th class="p-2 border">Remarks</th><th class="p-2 border">Actions</th>
    </tr></thead>
    <tbody>
    @foreach($rows as $r)
      <tr class="border-b hover:bg-slate-50">
        <td class="p-2 border">{{ $r->flight_date?->format('Y-m-d') }}</td><td class="p-2 border">{{ $r->flight_number }}</td><td class="p-2 border">{{ $r->operator }}</td><td class="p-2 border">{{ $r->aircraft_reg }}</td><td class="p-2 border">{{ $r->aircraft_type }}</td><td class="p-2 border">{{ $r->sta_gmt }}</td><td class="p-2 border">{{ $r->ata_gmt }}</td><td class="p-2 border">{{ $r->std_gmt }}</td><td class="p-2 border">{{ $r->atd_gmt }}</td><td class="p-2 border">{{ $r->time_elapsed ?? '--:--:--' }}</td><td class="p-2 border">{{ $r->oil_uplift }}</td><td class="p-2 border">{{ $r->hyd_uplift }}</td><td class="p-2 border">{{ $r->sector }}</td><td class="p-2 border">{{ $r->defects }}</td><td class="p-2 border">{{ $r->etops }}</td><td class="p-2 border">{{ $r->daily_check }}</td><td class="p-2 border">{{ $r->weekly_check }}</td><td class="p-2 border">{{ $r->tech_log }}</td><td class="p-2 border">{{ $r->extra_services }}</td><td class="p-2 border">{{ $r->cs_mh }}</td><td class="p-2 border">{{ $r->mex_mh }}</td><td class="p-2 border">{{ $r->remarks }}</td>
        <td class="p-2 border">
          <a href="/stations/{{ $station['code'] }}/activity/{{ $r->id }}/edit" class="px-2 py-1 rounded bg-blue-600 text-white text-xs">Edit</a>
          <form method="POST" action="/stations/{{ $station['code'] }}/activity/{{ $r->id }}" class="inline" onsubmit="return confirm('Delete this activity?')">@csrf @method('DELETE')<button class="px-2 py-1 rounded bg-red-600 text-white text-xs">Delete</button></form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  </div>
  <div class="mt-3 text-sm text-slate-600">Showing {{ $rows->firstItem() }} to {{ $rows->lastItem() }} of {{ $rows->total() }} entries</div>
  <div class="mt-2">{{ $rows->links() }}</div>
</div>
@endsection
