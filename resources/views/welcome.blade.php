@extends('layouts.app')
@section('title', 'Welcome')

@section('content')
<div style="text-align:center; padding:80px 24px;">
    <div style="width:72px; height:72px; background:#E6F1FB; border-radius:18px; display:flex; align-items:center; justify-content:center; margin:0 auto 24px; font-size:32px;">⚖</div>
    <h1 style="font-size:36px; font-weight:700; color:#1a1a18; letter-spacing:-0.5px; margin-bottom:14px;">Legal Case Management</h1>
    <p style="font-size:15px; color:#6b6b67; max-width:460px; margin:0 auto 32px; line-height:1.7;">
        Manage your legal cases, track hearings, and keep everything organized — all in one place.
    </p>
    <div style="display:flex; gap:12px; justify-content:center;">
        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        <a href="{{ route('register') }}" class="btn">Register</a>
    </div>
</div>
@endsection