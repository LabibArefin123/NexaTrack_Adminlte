@extends('adminlte::page')

@section('title', 'Leads List')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <div>
            <h1 class="mb-2 fw-bold">Lead List</h1>

        </div>

        <a href="{{ route('leads.create') }}" class="btn btn-success btn-sm d-flex align-items-center gap-2">
            <span>Add New</span>
        </a>
    </div>

@stop

@section('content')

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Plan</th>
                            <th>Amount</th>
                            <th>Assigned To</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($leads as $lead)
                            <tr>
                                <td>{{ $lead->id }}</td>
                                <td>{{ $lead->customer->name ?? '-' }}</td>
                                <td>{{ $lead->customer->email ?? '-' }}</td>
                                <td>{{ $lead->customer->phone ?? '-' }}</td>
                                <td>
                                    <span class="badge status-badge" data-status="{{ $lead->status }}">
                                        {{ ucfirst(str_replace('_', ' ', $lead->status)) }}
                                    </span>
                                </td>
                                <td>{{ $lead->plan }}</td>
                                <td>{{ $lead->amount }} Tk</td>
                                <td>{{ $lead->assignedUser->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('leads.show', $lead->id) }}" class="btn btn-info btn-sm">View</a>
                                    <a href="{{ route('leads.edit', $lead->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('leads.destroy', $lead->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this lead?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    {{-- {{ $leads->links() }} --}}
@stop
@section('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".status-badge").forEach(function(badge) {
                let status = badge.dataset.status;

                switch (status) {
                    case "contacted":
                        badge.classList.add("badge-success");
                        break;
                    case "not_contacted":
                        badge.classList.add("badge-warning");
                        break;
                    case "closed":
                        badge.classList.add("badge-primary");
                        break;
                    case "lost":
                        badge.classList.add("badge-danger");
                        break;
                    default:
                        badge.classList.add("badge-secondary");
                }
            });
        });
    </script>

@endsection
