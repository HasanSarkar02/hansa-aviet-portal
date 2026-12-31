@extends('layouts.app')
@section('title', ($row->exists ? 'Edit' : 'New') . ' Chemicals/Consumables — Dhaka (DAC)')
@section('content')
<div class="glass-solid max-w-3xl mx-auto p-6">
  <h1 class="text-xl font-bold text-navy">{{ $row->exists ? 'Edit' : 'New' }} Chemicals/Consumables – Dhaka ({{ $station['code'] }})</h1>
  <form method="POST" action="{{ $row->exists ? "/stations/{$station['code']}/chemicals/{$row->id}" : "/stations/{$station['code']}/chemicals" }}" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
    @csrf @if($row->exists) @method('PUT') @endif
    @foreach([['control_no','Control No'],['specification','Specification'],['part_description','Part Description'],['status','Status'],['serial_no','Serial No'],['lot_batch_no','Lot/Batch No'],['applicable','Applicable'],['quantity','Quantity'],['use_date','Use Date'],['vendor','Vendor'],['position','Position'],['msds','MSDS']] as [$n,$l])
    <div><label class="block font-medium mb-1">{{ $l }}</label><input type="{{ $n === 'use_date' ? 'date' : 'text' }}" name="{{ $n }}" value="{{ old($n, $row->$n instanceof \DateTime ? $row->$n->format('Y-m-d') : $row->$n) }}" class="w-full border rounded-lg px-3 py-2 bg-white"></div>
    @endforeach
    @if($errors->any())<div class="sm:col-span-2 p-3 rounded bg-red-100 text-red-900">{{ $errors->first() }}</div>@endif
    <div class="sm:col-span-2 flex gap-2"><button class="btn-primary px-5 py-2.5 rounded-lg font-semibold">Save</button><a href="/stations/{{ $station['code'] }}/chemicals" class="px-5 py-2.5 rounded-lg bg-slate-200 font-semibold">Cancel</a></div>
  </form>
</div>
@endsection
