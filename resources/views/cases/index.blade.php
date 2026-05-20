@extends('layouts.app')
@section('title', 'Cases')

@section('content')

@if($isClient)
{{-- CLIENT VIEW --}}
<div class="page-header">
    <div class="page-header-left">
        <h1>My Cases</h1>
        <p>All cases linked to your account</p>
    </div>
</div>

<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:24px;">
    <div class="stat-card blue">
        <div class="stat-label">Total Cases</div>
        <div class="stat-value">{{ $activeCases->count() + $archivedCases->count() }}</div>
        <div class="stat-sub">Linked to your account</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Active / Pending</div>
        <div class="stat-value">{{ $activeCases->count() }}</div>
        <div class="stat-sub">Ongoing cases</div>
    </div>
    <div class="stat-card gray">
        <div class="stat-label">Archived</div>
        <div class="stat-value">{{ $archivedCases->count() }}</div>
        <div class="stat-sub">Closed / resolved</div>
    </div>
</div>

{{-- Active Cases --}}
<div style="margin-bottom:28px;">
    <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
        <div style="width:4px; height:18px; background:#185FA5; border-radius:2px;"></div>
        <span style="font-size:14px; font-weight:600; color:#1a1a18;">Active & Pending Cases</span>
        <span style="font-size:12px; color:#9c9a92;">({{ $activeCases->count() }})</span>
    </div>
    <div class="card">
        @if($activeCases->isEmpty())
            <div class="empty-state">No active cases linked to your account.</div>
        @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Case Title</th>
                    <th>Case No.</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Assigned Attorney</th>
                    <th>Filed</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($activeCases as $index => $case)
                <tr>
                    <td style="color:#9c9a92; font-size:12px">{{ $index + 1 }}</td>
                    <td>
                        <div style="font-weight:600">{{ $case->title }}</div>
                        @if($case->client_name)
                            <div style="font-size:11px; color:#9c9a92">{{ $case->client_name }}</div>
                        @endif
                    </td>
                    <td style="color:#9c9a92; font-size:12px">{{ $case->case_number }}</td>
                    <td><span class="type-badge">{{ $case->type }}</span></td>
                    <td><span class="badge badge-{{ strtolower($case->status) }}">{{ $case->status }}</span></td>
                    <td>
                        @if($case->assignedTo)
                            <div style="font-weight:500; font-size:13px">{{ $case->assignedTo->name }}</div>
                            <div style="font-size:11px; color:#9c9a92">{{ ucfirst($case->assignedTo->role?->name) }}</div>
                        @else
                            <span style="color:#9c9a92; font-size:12px">— Unassigned —</span>
                        @endif
                    </td>
                    <td style="font-size:12px; color:#9c9a92">{{ $case->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('cases.show', $case) }}" class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>

{{-- Archived Cases --}}
<div>
    <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
        <div style="width:4px; height:18px; background:#9c9a92; border-radius:2px;"></div>
        <span style="font-size:14px; font-weight:600; color:#1a1a18;">📁 Past / Archived Cases</span>
        <span style="font-size:12px; color:#9c9a92;">({{ $archivedCases->count() }})</span>
    </div>
    <div class="card">
        @if($archivedCases->isEmpty())
            <div class="empty-state">No archived cases yet. Closed cases will appear here.</div>
        @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Case Title</th>
                    <th>Case No.</th>
                    <th>Type</th>
                    <th>Assigned Attorney</th>
                    <th>Date Closed</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($archivedCases as $index => $case)
                <tr style="opacity:0.7">
                    <td style="color:#9c9a92; font-size:12px">{{ $index + 1 }}</td>
                    <td>
                        <div style="font-weight:600">{{ $case->title }}</div>
                        @if($case->client_name)
                            <div style="font-size:11px; color:#9c9a92">{{ $case->client_name }}</div>
                        @endif
                    </td>
                    <td style="color:#9c9a92; font-size:12px">{{ $case->case_number }}</td>
                    <td><span class="type-badge">{{ $case->type }}</span></td>
                    <td>
                        @if($case->assignedTo)
                            <div style="font-weight:500; font-size:13px">{{ $case->assignedTo->name }}</div>
                            <div style="font-size:11px; color:#9c9a92">{{ ucfirst($case->assignedTo->role?->name) }}</div>
                        @else
                            <span style="color:#9c9a92; font-size:12px">— Unassigned —</span>
                        @endif
                    </td>
                    <td style="font-size:12px; color:#9c9a92">{{ $case->updated_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('cases.show', $case) }}" class="btn btn-sm">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>

@elseif($isAttorney ?? false)
{{-- ATTORNEY VIEW — grouped by client --}}
<div class="page-header">
    <div class="page-header-left">
        <h1>My Cases</h1>
        <p>Cases assigned to you — {{ auth()->user()->name }}</p>
    </div>
    <a href="{{ route('cases.create') }}" class="btn btn-primary">+ Add Case</a>
</div>

@if($groupedCases->isEmpty())
    <div class="card"><div class="empty-state">No cases assigned to you yet.</div></div>
@else
    @foreach($groupedCases as $clientName => $clientCases)
    <div style="margin-bottom:24px;">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
            <div style="width:36px; height:36px; border-radius:50%; background:#185FA5; color:#fff; font-size:13px; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                {{ strtoupper(substr($clientName, 0, 2)) }}
            </div>
            <div>
                <div style="font-size:14px; font-weight:700; color:#1a1a18;">{{ $clientName }}</div>
                <div style="font-size:12px; color:#9c9a92;">{{ $clientCases->count() }} case(s)</div>
            </div>
        </div>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Case Title</th>
                        <th>Case No.</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clientCases as $case)
                    <tr>
                        <td style="font-weight:500">{{ $case->title }}</td>
                        <td style="color:#9c9a92; font-size:12px">{{ $case->case_number }}</td>
                        <td><span class="type-badge">{{ $case->type }}</span></td>
                        <td><span class="badge badge-{{ strtolower($case->status) }}">{{ $case->status }}</span></td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <a href="{{ route('cases.show', $case) }}" class="btn btn-sm">View</a>
                                <a href="{{ route('cases.edit', $case) }}" class="btn btn-sm btn-success">Status</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
@endif

@else
{{-- ADMIN VIEW --}}
<div class="page-header">
    <div class="page-header-left">
        <h1>Case Records</h1>
        <p>All legal cases in the system</p>
    </div>
    <a href="{{ route('cases.create') }}" class="btn btn-primary">+ Add Case</a>
</div>

<div class="card">
    <form method="GET" action="{{ route('cases.index') }}">
        <div class="filter-bar">
            <input type="text" name="search" class="search-input"
                   placeholder="Search by title, client, or case no..."
                   value="{{ request('search') }}">
            <select name="status" class="filter-select" onchange="this.form.submit()">
                <option value="">All Status</option>
                @foreach(['Active','Pending','Closed'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
            <select name="type" class="filter-select" onchange="this.form.submit()">
                <option value="">All Types</option>
                @foreach(['Civil','Criminal','Corporate','Labor','Probate','Administrative'] as $t)
                    <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Search</button>
            @if(request()->anyFilled(['search','status','type']))
                <a href="{{ route('cases.index') }}" class="btn btn-sm">Clear</a>
            @endif
        </div>
    </form>

    @if($cases->isEmpty())
        <div class="empty-state">No cases found.</div>
    @else
    <table>
        <thead>
            <tr>
                <th>Case Title</th>
                <th>Case No.</th>
                <th>Client Name</th>
                <th>Type</th>
                <th>Status</th>
                <th>Assigned Attorney</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cases as $case)
            <tr>
                <td style="font-weight:500">{{ $case->title }}</td>
                <td style="color:#9c9a92; font-size:12px">{{ $case->case_number }}</td>
                <td>
                    <div style="font-weight:500">{{ $case->client_name }}</div>
                    @if($case->client_phone)
                        <div style="font-size:11px; color:#9c9a92">{{ $case->client_phone }}</div>
                    @endif
                </td>
                <td><span class="type-badge">{{ $case->type }}</span></td>
                <td><span class="badge badge-{{ strtolower($case->status) }}">{{ $case->status }}</span></td>
                <td>
                    @if($case->assignedTo)
                        <div style="font-weight:500">{{ $case->assignedTo->name }}</div>
                        <div style="font-size:11px; color:#9c9a92">{{ ucfirst($case->assignedTo->role?->name) }}</div>
                    @else
                        <span style="color:#9c9a92; font-size:12px">— Unassigned —</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <a href="{{ route('cases.show', $case) }}" class="btn btn-sm">View</a>
                        <a href="{{ route('cases.edit', $case) }}" class="btn btn-sm btn-success">Edit</a>
                        <form action="{{ route('cases.destroy', $case) }}" method="POST"
                              onsubmit="return confirm('Delete this case?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endif

@endsection