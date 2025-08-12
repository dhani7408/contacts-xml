@extends('layouts.app')
@section('title', 'Import Contacts')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Import Contacts (XML)</h2>
    <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left-circle me-1"></i> Back
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('contacts.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="xml_file" class="form-label">XML File</label>
                <input type="file" name="xml_file" id="xml_file" class="form-control" accept=".xml,.txt">
                @error('xml_file') 
                    <div class="text-danger mt-1">{{ $message }}</div> 
                @enderror
            </div>

            <div class="mt-3">
                <button class="btn btn-primary">
                    <i class="bi bi-upload me-1"></i> Upload & Import
                </button>
                <a href="{{ route('contacts.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
@endpush
