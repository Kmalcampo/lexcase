@extends('layouts.app')
@section('title', 'Case Details')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>{{ $case->title }}</h1>
        <p>Case No. {{ $case->case_number }}</p>
    </div>
    <div style="display:flex; gap:8px;">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('cases.edit', $case) }}" class="btn btn-primary">Edit Case</a>
        @endif
        <a href="{{ route('cases.index') }}" class="btn">← Back</a>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">

    {{-- Case Info --}}
    <div class="card">
        <div class="card-header"><span class="card-title">Case Information</span></div>
        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">Case Title</div>
                <div class="detail-value">{{ $case->title }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Case Number</div>
                <div class="detail-value">{{ $case->case_number }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Case Type</div>
                <div class="detail-value"><span class="type-badge">{{ $case->type }}</span></div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    <span class="badge badge-{{ strtolower($case->status) }}">{{ $case->status }}</span>
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Date Filed</div>
                <div class="detail-value">{{ $case->created_at->format('F d, Y') }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Created By</div>
                <div class="detail-value">{{ $case->creator?->name ?? '—' }}</div>
            </div>
        </div>
        @if($case->notes)
        <div style="padding:0 20px 20px;">
            <div class="detail-label" style="margin-bottom:6px;">Notes</div>
            <div style="font-size:13px; color:#3d3d3a; background:#fafaf8; border-radius:8px; padding:12px; line-height:1.7;">
                {{ $case->notes }}
            </div>
        </div>
        @endif
    </div>

    {{-- Client Info + Assigned Attorney --}}
    <div style="display:flex; flex-direction:column; gap:20px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Client Information</span></div>
            <div class="detail-grid">
                <div class="detail-item" style="grid-column:span 2">
                    <div class="detail-label">Client Name</div>
                    <div class="detail-value" style="font-size:16px">{{ $case->client_name }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Email</div>
                    <div class="detail-value" style="color:#185FA5">{{ $case->client_email ?? '—' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value">{{ $case->client_phone ?? '—' }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title">Assigned Attorney / Staff</span></div>
            <div style="padding:16px 20px;">
                @if($case->assignedTo)
                <div style="display:flex; align-items:center; gap:12px;">
                    <div style="width:44px; height:44px; border-radius:50%; background:#185FA5; color:#fff; font-size:14px; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        {{ strtoupper(substr($case->assignedTo->name, 0, 2)) }}
                    </div>
                    <div>
                        <div style="font-size:15px; font-weight:600; color:#1a1a18">{{ $case->assignedTo->name }}</div>
                        <div style="font-size:12px; color:#9c9a92; margin-top:2px">
                            {{ ucfirst($case->assignedTo->role?->name) }} &middot; {{ $case->assignedTo->email }}
                        </div>
                    </div>
                </div>
                @else
                <div style="color:#9c9a92; font-size:13px;">No attorney assigned yet.</div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Case File --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <span class="card-title">Case Document / File</span>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('cases.edit', $case) }}" class="btn btn-sm">Manage File</a>
        @endif
    </div>
    <div style="padding:20px;">
        @if($case->file_name)
        <div style="display:flex; align-items:center; justify-content:space-between; background:#fafaf8; border:1px solid #e5e5e1; border-radius:10px; padding:16px 20px;">
            <div style="display:flex; align-items:center; gap:14px;">
                <div style="width:44px; height:44px; background:#E6F1FB; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px;">
                    &#128196;
                </div>
                <div>
                    <div style="font-weight:600; font-size:14px; color:#1a1a18;">{{ $case->file_name }}</div>
                    <div style="font-size:12px; color:#9c9a92; margin-top:2px;">Attached case document</div>
                </div>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('cases.file.download', $case) }}" class="btn btn-sm btn-primary">
                    &#11123; Download
                </a>
                @if(auth()->user()->isAdmin())
                <form action="{{ route('cases.file.delete', $case) }}" method="POST"
                      onsubmit="return confirm('Remove this file?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">&#10005; Remove</button>
                </form>
                @endif
            </div>
        </div>
        @else
        <div class="empty-state" style="padding:24px;">
            No document attached to this case.
            @if(auth()->user()->isAdmin())
                <a href="{{ route('cases.edit', $case) }}" style="color:#185FA5; margin-left:4px;">Upload one →</a>
            @endif
        </div>
        @endif
    </div>
</div>

{{-- Hearings --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">Scheduled Hearings</span>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('hearings.create') }}" class="btn btn-sm btn-primary">+ Add Hearing</a>
        @endif
    </div>
    @if($case->hearings->isEmpty())
        <div class="empty-state">No hearings scheduled for this case.</div>
    @else
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Location</th>
                <th>Scheduled Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($case->hearings as $hearing)
            <tr>
                <td style="font-weight:500">{{ $hearing->title }}</td>
                <td>{{ $hearing->location ?? '—' }}</td>
                <td style="font-size:12px">
                    {{ \Carbon\Carbon::parse($hearing->scheduled_at)->format('F d, Y h:i A') }}
                </td>
                <td>
                    <span class="badge
                        @if($hearing->status === 'Scheduled') badge-pending
                        @elseif($hearing->status === 'Completed') badge-active
                        @else badge-closed @endif">
                        {{ $hearing->status }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection