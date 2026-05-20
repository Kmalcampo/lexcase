@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-label">Total Cases</div>
        <div class="stat-value">{{ $total }}</div>
        <div class="stat-sub">All records</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Active</div>
        <div class="stat-value">{{ $active }}</div>
        <div class="stat-sub">In progress</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-label">Pending</div>
        <div class="stat-value">{{ $pending }}</div>
        <div class="stat-sub">Awaiting action</div>
    </div>
    <div class="stat-card gray">
        <div class="stat-label">Closed</div>
        <div class="stat-value">{{ $closed }}</div>
        <div class="stat-sub">Resolved</div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
    {{-- Recent Cases --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Cases</span>
            <a href="{{ route('cases.index') }}" class="btn btn-sm">View all</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentCases as $case)
                <tr>
                    <td style="font-weight:500">{{ Str::limit($case->title, 28) }}</td>
                    <td><span class="type-badge">{{ $case->type }}</span></td>
                    <td>
                        <span class="badge badge-{{ strtolower($case->status) }}">{{ $case->status }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="empty-state">No cases yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Upcoming Hearings --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Upcoming Hearings</span>
            <a href="{{ route('hearings.index') }}" class="btn btn-sm">View all</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($upcomingHearings as $hearing)
                <tr>
                    <td style="font-weight:500">{{ Str::limit($hearing->title, 28) }}</td>
                    <td style="font-size:12px; color:#6b6b67">
                        {{ \Carbon\Carbon::parse($hearing->scheduled_at)->format('M d, Y') }}
                    </td>
                    <td>
                        <span class="badge badge-{{ strtolower($hearing->status) }}">{{ $hearing->status }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="empty-state">No upcoming hearings.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection