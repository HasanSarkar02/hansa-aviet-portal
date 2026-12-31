@extends('layouts.app')
@section('title', 'Forgot Password — HANSA')
@section('content')
<div class="min-h-[60vh] flex items-center justify-center">
  <div class="glass-solid w-full max-w-md p-8 text-center">
    <img src="/images/hansa-logo-256.png" alt="HANSA logo" class="w-16 h-16 mx-auto rounded-full bg-white object-cover">
    <h1 class="text-xl font-bold text-navy mt-4">Forgot Password</h1>
    <p class="text-sm text-slate-600 mt-2">This is a demo — there is no password-reset flow here. Please contact HANSA IT to reset your password.</p>
    <a href="/" class="btn-primary inline-block mt-6 px-5 py-2.5 rounded-lg font-semibold">Back to Login</a>
  </div>
</div>
@endsection
