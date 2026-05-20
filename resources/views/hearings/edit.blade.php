@extends('layouts.app')
@section('title', 'Edit Hearing')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>Edit Hearing</h1>
        <p>Update: {{ $hearing->title }}</p>
    </div>
</div>

<div class="form-card">
    <form action="{{ route('hearings.update', $hearing) }}" method="POST">
        @csrf @method('PUT')

        <div class="form-group">
            <label class="form-label">Related Case <span>*</span></label>
            <select name="case_id" class="form-control">
                @foreach($cases as $case)
                    <option value="{{ $case->id }}" {{ $hearing->case_id == $case->id ? 'selected' : '' }}>
                        {{ $case->title }} ({{ $case->case_number }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Hearing Title <span>*</span></label>
            <input type="text" name="title" class="form-control"
                   value="{{ old('title', $hearing->title) }}">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control"
                       value="{{ old('location', $hearing->location) }}">
            </div>
            <div class="form-group">
                <label class="form-label">Scheduled Date & Time <span>*</span></label>
                <input type="datetime-local" name="scheduled_at" class="form-control"
                       value="{{ old('scheduled_at', \Carbon\Carbon::parse($hearing->scheduled_at)->format('Y-m-d\TH:i')) }}">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                @foreach(['Scheduled','Completed','Cancelled'] as $s)
                    <option value="{{ $s }}" {{ $hearing->status == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control">{{ old('notes', $hearing->notes) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Hearing</button>
            <a href="{{ route('hearings.index') }}" class="btn">Cancel</a>
        </div>
    </form>
</div>
@endsection