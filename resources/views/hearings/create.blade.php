@extends('layouts.app')
@section('title', 'Add Hearing')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>Add Hearing</h1>
        <p>Schedule a new court date or deadline</p>
    </div>
</div>

<div class="form-card">
    <form action="{{ route('hearings.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Related Case <span>*</span></label>
            <select name="case_id" class="form-control">
                <option value="">Select a case...</option>
                @foreach($cases as $case)
                    <option value="{{ $case->id }}" {{ old('case_id') == $case->id ? 'selected' : '' }}>
                        {{ $case->title }} ({{ $case->case_number }})
                    </option>
                @endforeach
            </select>
            @error('case_id')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Hearing Title <span>*</span></label>
            <input type="text" name="title" class="form-control"
                   placeholder="e.g. Pre-trial Conference"
                   value="{{ old('title') }}">
            @error('title')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control"
                       placeholder="e.g. RTC Branch 14"
                       value="{{ old('location') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Scheduled Date & Time <span>*</span></label>
                <input type="datetime-local" name="scheduled_at" class="form-control"
                       value="{{ old('scheduled_at') }}">
                @error('scheduled_at')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                @foreach(['Scheduled','Completed','Cancelled'] as $s)
                    <option value="{{ $s }}" {{ old('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control"
                      placeholder="Optional notes...">{{ old('notes') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Hearing</button>
            <a href="{{ route('hearings.index') }}" class="btn">Cancel</a>
        </div>
    </form>
</div>
@endsection