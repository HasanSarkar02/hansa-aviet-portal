@extends('layouts.app')
@section('title', ($row->exists ? 'Edit' : 'New') . ' Flight Activity — Dhaka (DAC)')
@section('content')
<div class="glass-solid max-w-3xl mx-auto p-6">
  <h1 class="text-xl font-bold text-navy">{{ $row->exists ? 'Edit' : 'New' }} Flight Activity – Dhaka ({{ $station['code'] }})</h1>
  <form method="POST" action="{{ $row->exists ? "/stations/{$station['code']}/activity/{$row->id}" : "/stations/{$station['code']}/activity" }}" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
    @csrf @if($row->exists) @method('PUT') @endif
    @php $f = function($name, $label, $value, $type='text') { echo '<div><label class="block font-medium mb-1">'.e($label).'</label><input type="'.e($type).'" name="'.e($name).'" value="'.e(old($name, $value)).'" class="w-full border rounded-lg px-3 py-2 bg-white"></div>'; }; @endphp
    {!! $f('flight_date','Flight Date', $row->flight_date?->format('Y-m-d') ?? date('Y-m-d'), 'date') !!}
    {!! $f('flight_number','Flight Number', $row->flight_number) !!}
    {!! $f('operator','Operator', $row->operator) !!}
    {!! $f('aircraft_reg','Aircraft Reg', $row->aircraft_reg) !!}
    {!! $f('aircraft_type','Aircraft Type', $row->aircraft_type) !!}
    {!! $f('sta_gmt','STA GMT', $row->sta_gmt) !!}
    {!! $f('ata_gmt','ATA GMT', $row->ata_gmt) !!}
    {!! $f('std_gmt','STD GMT', $row->std_gmt) !!}
    {!! $f('atd_gmt','ATD GMT', $row->atd_gmt) !!}
    {!! $f('time_elapsed','Time Elapsed (HH:MM:SS)', $row->time_elapsed) !!}
    {!! $f('oil_uplift','Total Oil Uplift (Liters)', $row->oil_uplift) !!}
    {!! $f('hyd_uplift','Total Hyd Uplift (Liters)', $row->hyd_uplift) !!}
    {!! $f('sector','Sector', $row->sector) !!}
    {!! $f('defects','Defects', $row->defects) !!}
    {!! $f('etops','ETOPS', $row->etops) !!}
    {!! $f('daily_check','Daily Check', $row->daily_check) !!}
    {!! $f('weekly_check','Weekly Check', $row->weekly_check) !!}
    {!! $f('tech_log','Tech Log', $row->tech_log) !!}
    {!! $f('extra_services','Extra Services', $row->extra_services) !!}
    {!! $f('cs_mh','Man Hours (CS M/H)', $row->cs_mh) !!}
    {!! $f('mex_mh','MEX M/H', $row->mex_mh) !!}
    <div class="sm:col-span-2"><label class="block font-medium mb-1">Remarks</label><textarea name="remarks" class="w-full border rounded-lg px-3 py-2 bg-white">{{ old('remarks', $row->remarks) }}</textarea></div>
    @if($errors->any())<div class="sm:col-span-2 p-3 rounded bg-red-100 text-red-900">{{ $errors->first() }}</div>@endif
    <div class="sm:col-span-2 flex gap-2">
      <button class="btn-primary px-5 py-2.5 rounded-lg font-semibold">Save</button>
      <a href="/stations/{{ $station['code'] }}/activity" class="px-5 py-2.5 rounded-lg bg-slate-200 font-semibold">Cancel</a>
    </div>
  </form>
</div>
@endsection
