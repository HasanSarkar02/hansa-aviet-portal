@extends('layouts.app')
@section('title', 'HANSA Aircraft Services — Login')
@section('content')
<div class="min-h-[70vh] flex items-center justify-center">
  <div class="glass-solid w-full max-w-md p-8">
    <div class="text-center">
      <img src="/images/hansa-logo-256.png" alt="HANSA Aircraft Services PLC logo" class="w-28 h-28 mx-auto rounded-full bg-white object-cover">
      <h1 class="text-xl font-bold text-navy mt-4">HANSA Aircraft Services PLC</h1>
      <p class="text-sm text-slate-600 mt-1">Please fill in your credentials to login.</p>
    </div>
    @if($errors->any())<div class="mt-4 p-3 rounded bg-red-100 text-red-900 text-sm">{{ $errors->first() }}</div>@endif
    <form method="POST" action="/login" class="mt-6 space-y-4">
      @csrf
      <div>
        <label class="block text-sm font-medium mb-1">Username or Email</label>
        <input type="text" name="email" value="{{ old('email', 'demo@hansa.aero') }}" placeholder="username or email" required class="w-full border rounded-lg px-3 py-2.5 bg-white">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Password</label>
        <input type="password" name="password" value="demo1234" placeholder="password" required class="w-full border rounded-lg px-3 py-2.5 bg-white">
      </div>
      <button class="btn-primary w-full py-2.5 rounded-lg font-semibold">Login</button>
    </form>
    <p class="text-center text-sm mt-4"><a href="/forgot-password" class="text-brand underline">Forgot Password</a></p>
    <p class="text-center text-xs text-slate-500 mt-4">Demo login: demo@hansa.aero / demo1234</p>
  </div>
</div>
@endsection
