@extends('layouts.app')
@section('title', 'Add New Case')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>Add New Case</h1>
        <p>Fill in all the details below</p>
    </div>
</div>

<div class="form-card" style="max-width:700px">
    <form action="{{ route('cases.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Case Details --}}
        <div class="form-section-label">Case Details</div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Case Title <span>*</span></label>
                <input type="text" name="title" class="form-control"
                       placeholder="e.g. Santos vs. Dela Cruz"
                       value="{{ old('title') }}">
                @error('title')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Case Number <span>*</span></label>
                <input type="text" name="case_number" class="form-control"
                       placeholder="e.g. CV-2026-0041"
                       value="{{ old('case_number') }}">
                @error('case_number')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Case Type <span>*</span></label>
                <select name="type" class="form-control">
                    @foreach(['Civil','Criminal','Corporate','Labor','Probate','Administrative'] as $type)
                        <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Status <span>*</span></label>
                <select name="status" class="form-control">
                    @foreach(['Active','Pending','Closed'] as $status)
                        <option value="{{ $status }}" {{ old('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Client Details --}}
        <div class="form-section-label" style="margin-top:8px">Client Details</div>
        <div class="form-group">
            <label class="form-label">Client Full Name <span>*</span></label>
            <input type="text" name="client_name" class="form-control"
                   placeholder="Full legal name of the client"
                   value="{{ old('client_name') }}">
            @error('client_name')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Client Phone</label>
                <input type="text" name="client_phone" class="form-control"
                       placeholder="e.g. 09XX XXX XXXX"
                       value="{{ old('client_phone') }}"
                       maxlength="11"
                       oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)">
            </div>
            <div class="form-group">
                <label class="form-label">Client Address</label>
                <input type="text" name="client_address" class="form-control"
                       placeholder="e.g. 123 Rizal St, Davao City"
                       value="{{ old('client_address') }}">
            </div>
        </div>

        {{-- Assignment --}}
        <div class="form-section-label" style="margin-top:8px">Assignment</div>

        @if(auth()->user()->isAdmin())
        <div class="form-group">
            <label class="form-label">Assign to Attorney</label>
            <select name="assigned_to" class="form-control">
                <option value="">— Unassigned —</option>
                @foreach($attorneys as $member)
                    <option value="{{ $member->id }}" {{ old('assigned_to') == $member->id ? 'selected' : '' }}>
                        {{ $member->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Link to Client Account</label>
            <select name="client_user_id" class="form-control">
                <option value="">— No linked account —</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_user_id') == $client->id ? 'selected' : '' }}>
                        {{ $client->name }} ({{ $client->email }})
                    </option>
                @endforeach
            </select>
            <p style="font-size:12px; color:#9c9a92; margin-top:4px;">
                Linking an account lets that client log in and see this case.
            </p>
        </div>
    @else
{{-- Attorney auto-assigned to themselves --}}
<div style="padding:10px 14px; background:#f0f6ff; border-radius:8px; font-size:13px; color:#185FA5; margin-bottom:16px;">
    This case will be automatically assigned to you — <strong>{{ auth()->user()->name }}</strong>
</div>
<div class="form-group">
    <label class="form-label">Link to Client Account</label>
    <select name="client_user_id" class="form-control">
        <option value="">— No linked account —</option>
        @foreach($clients as $client)
            <option value="{{ $client->id }}" {{ old('client_user_id') == $client->id ? 'selected' : '' }}>
                {{ $client->name }} ({{ $client->email }})
            </option>
        @endforeach
    </select>
    <p style="font-size:12px; color:#9c9a92; margin-top:4px;">
        Linking an account lets that client log in and see this case.
    </p>
</div>
@endif

        {{-- Notes --}}
        <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control"
                      placeholder="Optional notes about the case...">{{ old('notes') }}</textarea>
        </div>

        {{-- Case File --}}
        <div class="form-section-label" style="margin-top:8px">Case File / Document</div>
        <div class="form-group">
            <label class="form-label">Upload File</label>
            <div class="file-upload-box" id="upload-box">
                <input type="file" name="case_file" id="case_file"
                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                       onchange="showFileName(this)">
                <div class="file-upload-inner" id="upload-label">
                    <div class="file-upload-icon">&#128196;</div>
                    <div class="file-upload-text">Click to upload or drag and drop</div>
                    <div class="file-upload-hint">PDF, DOC, DOCX, JPG, PNG — max 5MB</div>
                </div>
            </div>
            @error('case_file')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Case</button>
            <a href="{{ route('cases.index') }}" class="btn">Cancel</a>
        </div>
    </form>
</div>

<script>
function showFileName(input) {
    const label = document.getElementById('upload-label');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const size = (file.size / 1024 / 1024).toFixed(2);
        label.innerHTML = `
            <div class="file-upload-icon">&#9989;</div>
            <div class="file-upload-text" style="color:#0F6E56;font-weight:600">${file.name}</div>
            <div class="file-upload-hint">${size} MB — click to change</div>
        `;
    }
}
</script>
@endsection