@extends('layouts.app')
@section('title', ($row->exists ? 'Edit' : 'New') . ' Tool — Dhaka (DAC)')
@section('content')
<div class="glass-solid max-w-3xl mx-auto p-6">
  <h1 class="text-xl font-bold text-navy">{{ $row->exists ? 'Edit' : 'New' }} Tool – Dhaka ({{ $station['code'] }})</h1>
  <form method="POST" action="{{ $row->exists ? "/stations/{$station['code']}/tools/{$row->id}" : "/stations/{$station['code']}/tools" }}" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
    @csrf @if($row->exists) @method('PUT') @endif
    @foreach([['tool_no','Tool No'],['control_no','Control No'],['specification','Specification'],['part_description','Part Description'],['serial_no','Serial No'],['status','Status'],['application','Application'],['position','Position'],['domain','Domain'],['calibration_date','Calibration Date'],['due_date','Due Date'],['periodic_maintenance','Periodic Maintenance'],['certificates','Certificates']] as [$n,$l])
    <div><label class="block font-medium mb-1">{{ $l }}</label><input type="{{ str_contains($n,'date') ? 'date' : 'text' }}" name="{{ $n }}" value="{{ old($n, $row->$n instanceof \DateTime ? $row->$n->format('Y-m-d') : $row->$n) }}" class="w-full border rounded-lg px-3 py-2 bg-white"></div>
    @endforeach
    <div class="sm:col-span-2"><label class="block font-medium mb-1">Remarks</label><textarea name="remarks" class="w-full border rounded-lg px-3 py-2 bg-white">{{ old('remarks', $row->remarks) }}</textarea></div>
    @if($errors->any())<div class="sm:col-span-2 p-3 rounded bg-red-100 text-red-900">{{ $errors->first() }}</div>@endif
    <div class="sm:col-span-2 flex gap-2"><button class="btn-primary px-5 py-2.5 rounded-lg font-semibold">Save</button><a href="/stations/{{ $station['code'] }}/tools" class="px-5 py-2.5 rounded-lg bg-slate-200 font-semibold">Cancel</a></div>
  </form>
</div>
@endsection
