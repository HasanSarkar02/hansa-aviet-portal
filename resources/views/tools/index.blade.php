@extends('layouts.app')
@section('title', 'Dhaka Station Tools Control — HANSA')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
  <h1 class="text-xl font-bold text-navy">Dhaka Station Tools Control</h1>
  <div class="flex gap-2"><a href="/stations/{{ $station['code'] }}/tools/create" class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">New Tool</a><button onclick="window.print()" class="px-4 py-2 rounded-lg bg-white/90 border text-sm font-semibold">Export</button></div>
</div>
<div class="glass-solid p-4">
  <form method="GET" class="flex gap-2 mb-3"><input type="text" name="q" value="{{ $q }}" placeholder="Search tool no, description, serial…" class="flex-1 border rounded-lg px-3 py-2 text-sm bg-white"><button class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">Search</button></form>
  <div class="overflow-x-auto"><table class="w-full text-xs whitespace-nowrap border-collapse">
    <thead><tr class="bg-slate-100 text-left"><th class="p-2 border">Tool No</th><th class="p-2 border">Control No</th><th class="p-2 border">Specification</th><th class="p-2 border">Part Description</th><th class="p-2 border">Serial No</th><th class="p-2 border">Status</th><th class="p-2 border">Application</th><th class="p-2 border">Position</th><th class="p-2 border">Domain</th><th class="p-2 border">Calibration Date</th><th class="p-2 border">Due Date</th><th class="p-2 border">Periodic Maintenance</th><th class="p-2 border">Certificates</th><th class="p-2 border">Remarks</th><th class="p-2 border">Actions</th></tr></thead>
    <tbody>@foreach($rows as $r)<tr class="border-b hover:bg-slate-50">
      <td class="p-2 border">{{ $r->tool_no }}</td><td class="p-2 border">{{ $r->control_no }}</td><td class="p-2 border">{{ $r->specification }}</td><td class="p-2 border">{{ $r->part_description }}</td><td class="p-2 border">{{ $r->serial_no }}</td><td class="p-2 border">{{ $r->status }}</td><td class="p-2 border">{{ $r->application }}</td><td class="p-2 border">{{ $r->position }}</td><td class="p-2 border">{{ $r->domain }}</td><td class="p-2 border">{{ $r->calibration_date?->format('Y-m-d') }}</td><td class="p-2 border">{{ $r->due_date?->format('Y-m-d') }}</td><td class="p-2 border">{{ $r->periodic_maintenance }}</td><td class="p-2 border">{{ $r->certificates }}</td><td class="p-2 border">{{ $r->remarks }}</td>
      <td class="p-2 border"><a href="/stations/{{ $station['code'] }}/tools/{{ $r->id }}/edit" class="px-2 py-1 rounded bg-blue-600 text-white text-xs">Edit</a> <form method="POST" action="/stations/{{ $station['code'] }}/tools/{{ $r->id }}" class="inline" onsubmit="return confirm('Delete this tool?')">@csrf @method('DELETE')<button class="px-2 py-1 rounded bg-red-600 text-white text-xs">Delete</button></form></td>
    </tr>@endforeach</tbody>
  </table></div>
  <div class="mt-3 text-sm text-slate-600">Showing {{ $rows->firstItem() }} to {{ $rows->lastItem() }} of {{ $rows->total() }} entries</div>
  <div class="mt-2">{{ $rows->links() }}</div>
</div>
@endsection
