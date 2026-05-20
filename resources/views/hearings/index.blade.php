@extends('layouts.app')
@section('title', 'Hearings')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>Hearings & Deadlines</h1>
        <p>Scheduled court dates and hearings</p>
    </div>
    @if(auth()->user()->isAdmin() || auth()->user()->isAttorney())
        <a href="{{ route('hearings.create') }}" class="btn btn-primary">+ Add Hearing</a>
    @endif
</div>

{{-- Calendar Navigation --}}
<div class="cal-nav">
    <a href="{{ route('hearings.index', ['month' => $prevMonth, 'year' => $prevYear]) }}" class="btn btn-sm">&#8592; Prev</a>
    <span class="cal-month-title">{{ $monthName }} {{ $year }}</span>
    <a href="{{ route('hearings.index', ['month' => $nextMonth, 'year' => $nextYear]) }}" class="btn btn-sm">Next &#8594;</a>
</div>

{{-- Calendar Grid --}}
<div class="card" style="overflow:visible">
    {{-- Day Headers --}}
    <div class="cal-grid-header">
        @foreach(['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
            <div class="cal-day-name">{{ $day }}</div>
        @endforeach
    </div>

    {{-- Calendar Days --}}
    <div class="cal-grid">
        {{-- Empty cells before first day --}}
        @for($i = 0; $i < $firstDayOfWeek; $i++)
            <div class="cal-cell cal-cell-empty"></div>
        @endfor

        {{-- Day cells --}}
        @for($day = 1; $day <= $daysInMonth; $day++)
            @php
                $dateKey = $year.'-'.str_pad($month,2,'0',STR_PAD_LEFT).'-'.str_pad($day,2,'0',STR_PAD_LEFT);
                $dayHearings = $hearingsByDate[$dateKey] ?? [];
                $isToday = $dateKey === now()->format('Y-m-d');
            @endphp
            <div class="cal-cell {{ $isToday ? 'cal-cell-today' : '' }}">
                <div class="cal-day-number {{ $isToday ? 'cal-today-number' : '' }}">{{ $day }}</div>
                @foreach($dayHearings as $hearing)
                    <div class="cal-event cal-event-{{ strtolower($hearing->status) }}"
                         title="{{ $hearing->title }} — {{ $hearing->legalCase?->title }}">
                        <span class="cal-event-time">
                            {{ \Carbon\Carbon::parse($hearing->scheduled_at)->format('h:i A') }}
                        </span>
                        <span class="cal-event-title">{{ $hearing->title }}</span>
                        <div style="font-size:10px; color:inherit; opacity:0.7; margin-top:2px;">
                            {{ Str::limit($hearing->legalCase?->title, 25) }}
                        </div>
                        @if(auth()->user()->isAdmin() || auth()->user()->isAttorney())
                        <div class="cal-event-actions">
                            <a href="{{ route('hearings.edit', $hearing) }}" class="cal-action-btn cal-edit">Edit</a>
                            <form action="{{ route('hearings.destroy', $hearing) }}" method="POST"
                                  onsubmit="return confirm('Delete this hearing?')" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="cal-action-btn cal-delete">Del</button>
                            </form>
                        </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endfor

        {{-- Empty cells after last day --}}
        @php $lastDayOfWeek = ($firstDayOfWeek + $daysInMonth - 1) % 7; @endphp
        @for($i = $lastDayOfWeek + 1; $i < 7; $i++)
            <div class="cal-cell cal-cell-empty"></div>
        @endfor
    </div>
</div>

{{-- Legend --}}
<div class="cal-legend">
    <span class="cal-legend-item"><span class="cal-dot cal-dot-scheduled"></span> Scheduled</span>
    <span class="cal-legend-item"><span class="cal-dot cal-dot-completed"></span> Completed</span>
    <span class="cal-legend-item"><span class="cal-dot cal-dot-cancelled"></span> Cancelled</span>
</div>

@endsection