@extends('layouts.app')
@section('title', 'Contacts List')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Contacts</h1>
    <div>
        <a class="btn btn-primary me-2" href="{{ route('contacts.create') }}">
            <i class="bi bi-plus-circle me-1"></i> Add Contact
        </a>
        <a class="btn btn-secondary" href="{{ route('contacts.import.form') }}">
            <i class="bi bi-upload me-1"></i> Import XML
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle" id="contacts-table" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th class="text-center" style="width: 150px;">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

{{-- DataTables CSS --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

{{-- jQuery & DataTables --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function() {
    $('#contacts-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('contacts.index') }}',
        columns: [
            { data: 'name', name: 'name' },
            { data: 'phone', name: 'phone' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: "text-center" }
        ],
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search contacts..."
        }
    });
});
</script>
@endpush
