@extends('layouts.app')
@section('title', 'Edit Case')

@section('content')

@if(auth()->user()->isAttorney())
{{-- Attorney can only change status --}}
<div class="page-header">
    <div class="page-header-left">
        <h1>Update Case Status</h1>
        <p>{{ $case->title }} — {{ $case->case_number }}</p>
    </div>
</div>

<div class="form-card">
    <form action="{{ route('cases.update', $case) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Case Status <span>*</span></label>
            <select name="status" class="form-control">
                @foreach(['Active','Pending','Closed'] as $status)
                    <option value="{{ $status }}" {{ $case->status == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>
        <div style="padding:12px 16px; background:#fafaf8; border-radius:8px; font-size:13px; color:#6b6b67; margin-bottom:16px;">
            <strong>Client:</strong> {{ $case->client_name }} &nbsp;|&nbsp;
            <strong>Type:</strong> {{ $case->type }} &nbsp;|&nbsp;
            <strong>Case No:</strong> {{ $case->case_number }}
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Status</button>
            <a href="{{ route('cases.index') }}" class="btn">Cancel</a>
        </div>
    </form>
</div>

@else
{{-- Admin full edit form --}}
<div class="page-header">
    <div class="page-header-left">
        <h1>Edit Case</h1>
        <p>Updating: {{ $case->title }}</p>
    </div>
</div>

<div class="form-card" style="max-width:700px">
    <form action="{{ route('cases.update', $case) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        {{-- Case Details --}}
        <div class="form-section-label">Case Details</div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Case Title <span>*</span></label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $case->title) }}">
                @error('title')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Case Number <span>*</span></label>
                <input type="text" name="case_number" class="form-control"
                       value="{{ old('case_number', $case->case_number) }}">
                @error('case_number')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Case Type <span>*</span></label>
                <select name="type" class="form-control">
                    @foreach(['Civil','Criminal','Corporate','Labor','Probate','Administrative'] as $type)
                        <option value="{{ $type }}" {{ old('type', $case->type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Status <span>*</span></label>
                <select name="status" class="form-control">
                    @foreach(['Active','Pending','Closed'] as $status)
                        <option value="{{ $status }}" {{ old('status', $case->status) == $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Client Details --}}
        <div class="form-section-label" style="margin-top:8px">Client Details</div>
        <div class="form-group">
            <label class="form-label">Client Full Name <span>*</span></label>
            <input type="text" name="client_name" class="form-control"
                   value="{{ old('client_name', $case->client_name) }}">
            @error('client_name')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Client Phone</label>
                <input type="text" name="client_phone" class="form-control"
                       value="{{ old('client_phone', $case->client_phone) }}"
                       maxlength="11"
                       oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)">
            </div>
            <div class="form-group">
                <label class="form-label">Client Address</label>
                <input type="text" name="client_address" class="form-control"
                       value="{{ old('client_address', $case->client_address) }}">
            </div>
        </div>

        {{-- Assignment --}}
        <div class="form-section-label" style="margin-top:8px">Assignment</div>
        <div class="form-group">
            <label class="form-label">Assign to Attorney</label>
            <select name="assigned_to" class="form-control">
                <option value="">— Unassigned —</option>
                @foreach($attorneys as $member)
                    <option value="{{ $member->id }}"
                        {{ old('assigned_to', $case->assigned_to) == $member->id ? 'selected' : '' }}>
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
                    <option value="{{ $client->id }}"
                        {{ old('client_user_id', $case->client_user_id) == $client->id ? 'selected' : '' }}>
                        {{ $client->name }} ({{ $client->email }})
                    </option>
                @endforeach
            </select>
            <p style="font-size:12px; color:#9c9a92; margin-top:4px;">
                Linking an account lets that client log in and see this case.
            </p>
        </div>

        {{-- Notes --}}
        <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control">{{ old('notes', $case->notes) }}</textarea>
        </div>

        {{-- Case File --}}
        <div class="form-section-label" style="margin-top:8px">Case File / Document</div>

        @if($case->file_name)
        <div class="existing-file-box">
            <div style="display:flex; align-items:center; gap:12px;">
                <div style="font-size:28px">&#128196;</div>
                <div>
                    <div style="font-weight:600; font-size:13px; color:#1a1a18">{{ $case->file_name }}</div>
                    <div style="font-size:12px; color:#9c9a92; margin-top:2px">Current uploaded file</div>
                </div>
            </div>
            <div style="display:flex; gap:8px; margin-top:12px;">
                <a href="{{ route('cases.file.download', $case) }}" class="btn btn-sm btn-success">
                    &#11123; Download
                </a>
                <form action="{{ route('cases.file.delete', $case) }}" method="POST"
                      onsubmit="return confirm('Remove this file?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">&#10005; Remove</button>
                </form>
            </div>
        </div>
        @endif

        <div class="form-group" style="margin-top:12px">
            <label class="form-label">{{ $case->file_name ? 'Replace File' : 'Upload File' }}</label>
            <div class="file-upload-box">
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
            <button type="submit" class="btn btn-primary">Update Case</button>
            <a href="{{ route('cases.index') }}" class="btn">Cancel</a>
        </div>
    </form>
</div>

@endif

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