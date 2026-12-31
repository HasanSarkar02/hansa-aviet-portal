@extends('layouts.app')
@section('title', ($row->exists ? 'Edit' : 'New') . ' Part — Dhaka (DAC)')
@section('content')
<div class="glass-solid max-w-3xl mx-auto p-6">
  <h1 class="text-xl font-bold text-navy">{{ $row->exists ? 'Edit' : 'New' }} Part – Dhaka ({{ $station['code'] }})</h1>
  <form method="POST" action="{{ $row->exists ? "/stations/{$station['code']}/parts/{$row->id}" : "/stations/{$station['code']}/parts" }}" enctype="multipart/form-data" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
    @csrf @if($row->exists) @method('PUT') @endif
    @foreach([['part_no','Part Number'],['part_description','Part Description'],['status','Status'],['actual_qty','Actual Quantity'],['minimum_qty','Minimum Quantity'],['due_date','Due Date'],['position','Position'],['serial_no','Serial No.'],['lot_batch_no','LOT/Batch No.'],['certificate','Cert.']] as [$n,$l])
    <div><label class="block font-medium mb-1">{{ $l }}</label><input type="{{ $n === 'due_date' ? 'date' : ($n === 'actual_qty' || $n === 'minimum_qty' ? 'number' : 'text') }}" name="{{ $n }}" value="{{ old($n, $row->$n instanceof \DateTime ? $row->$n->format('Y-m-d') : $row->$n) }}" class="w-full border rounded-lg px-3 py-2 bg-white"></div>
    @endforeach
    <div><label class="block font-medium mb-1">Certificate 1</label><input type="file" name="certificate1" class="w-full border rounded-lg px-3 py-2 bg-white">@if($row->certificate1)<p class="text-xs text-slate-500 mt-1">Saved: {{ $row->certificate1 }}</p>@endif</div>
    <div><label class="block font-medium mb-1">Certificate 2</label><input type="file" name="certificate2" class="w-full border rounded-lg px-3 py-2 bg-white">@if($row->certificate2)<p class="text-xs text-slate-500 mt-1">Saved: {{ $row->certificate2 }}</p>@endif</div>
    <p class="sm:col-span-2 text-xs text-slate-500">Demo: only the uploaded file names are stored, files are not saved to disk.</p>
    <div class="sm:col-span-2"><label class="block font-medium mb-1">Remarks</label><textarea name="remarks" class="w-full border rounded-lg px-3 py-2 bg-white">{{ old('remarks', $row->remarks) }}</textarea></div>
    @if($errors->any())<div class="sm:col-span-2 p-3 rounded bg-red-100 text-red-900">{{ $errors->first() }}</div>@endif
    <div class="sm:col-span-2 flex gap-2"><button class="btn-primary px-5 py-2.5 rounded-lg font-semibold">Save</button><a href="/stations/{{ $station['code'] }}/parts" class="px-5 py-2.5 rounded-lg bg-slate-200 font-semibold">Cancel</a></div>
  </form>
</div>
@endsection
