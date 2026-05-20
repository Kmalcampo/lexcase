<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LexCase – @yield('title', 'Legal Case Management')</title>
    <link rel="stylesheet" href="{{ asset('css/lexcase.css') }}">
</head>
<body>

@auth
<div class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('home') }}">Lex<span>Case</span></a>
        <small>Case Management System</small>
    </div>
<div class="sidebar-nav">
    <div class="sidebar-section">Main</div>

    @if(!auth()->user()->isClient())
    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span class="nav-icon">▦</span> Dashboard
    </a>
    @endif

    <a href="{{ route('cases.index') }}" class="nav-item {{ request()->routeIs('cases.index') || request()->routeIs('cases.show') || request()->routeIs('cases.edit') ? 'active' : '' }}">
        <span class="nav-icon">⚖</span> Cases
    </a>

    {{-- Hearings visible to all roles --}}
    <a href="{{ route('hearings.index') }}" class="nav-item {{ request()->routeIs('hearings.*') ? 'active' : '' }}">
        <span class="nav-icon">📅</span> Hearings
    </a>

    @if(auth()->user()->isAdmin() || auth()->user()->isAttorney())
    <a href="{{ route('cases.create') }}" class="nav-item {{ request()->routeIs('cases.create') ? 'active' : '' }}">
        <span class="nav-icon">＋</span> Add Case
    </a>
    @endif

    @if(auth()->user()->isAdmin())
    <div class="sidebar-section">Admin</div>
    <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <span class="nav-icon">👥</span> Users
    </a>
    @endif
</div>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-role">{{ ucfirst(auth()->user()->role?->name) }}</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm" style="width:100%">Logout</button>
        </form>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <span class="topbar-title">@yield('title', 'Dashboard')</span>
        <div class="topbar-right">
            <span class="role-badge {{ auth()->user()->role?->name }}">
                {{ ucfirst(auth()->user()->role?->name ?? 'user') }}
            </span>
        </div>
    </div>

    <div class="page-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>

@else
{{-- Guest layout (no sidebar) --}}
<div style="width:100%">
    <nav style="background:#0f1b2d; padding:0 28px; height:56px; display:flex; align-items:center; justify-content:space-between;">
        <a href="{{ route('home') }}" style="font-size:18px; font-weight:700; color:#fff; text-decoration:none;">
            Lex<span style="color:#4a9eff">Case</span>
        </a>
        <div style="display:flex; gap:12px;">
            <a href="{{ route('login') }}" class="btn btn-sm" style="color:#185FA5; border-color:rgba(255,255,255,0.3)">Login</a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Register</a>
        </div>
    </nav>
    <div style="padding:28px; max-width:1100px; margin:0 auto;">
        @yield('content')
    </div>
</div>
@endauth

</body>
</html>