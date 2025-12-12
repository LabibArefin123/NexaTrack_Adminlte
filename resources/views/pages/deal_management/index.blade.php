@extends('adminlte::page')

@section('title', 'Deal List')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <div>
            <h1 class="mb-2 fw-bold">Deal List</h1>

        </div>

        <a href="{{ route('deals.create') }}" class="btn btn-success btn-sm d-flex align-items-center gap-2">
            <span>Add New</span>
        </a>
    </div>

@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="deals-table" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Stage</th>
                            <th>Amount</th>
                            <th>Currency</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Client</th>
                            <th>Company</th>
                            <th>Deal Type</th>
                            <th>Source</th>
                            <th>Responsible</th>
                            <th>Observer</th>
                            <th>Comment</th>
                            <th>Action</th> <!-- Action column for edit/delete -->
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        /* Observer column width fix */
        #deals-table th:nth-child(13),
        #deals-table td:nth-child(13) {
            width: 20% !important;
            max-width: 20% !important;
            white-space: normal;
            /* wrap text */
        }
    </style>
@stop


@section('js')
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(function() {
            $('#deals-table').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                ajax: '{{ route('deals.index') }}',
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'deal_stage',
                        name: 'deal_stage'
                    },
                    {
                        data: 'amount',
                        name: 'amount'
                    },
                    {
                        data: 'currency',
                        name: 'currency'
                    },
                    {
                        data: 'start_date',
                        name: 'start_date'
                    },
                    {
                        data: 'end_date',
                        name: 'end_date'
                    },
                    {
                        data: 'client_option',
                        name: 'client_option'
                    },
                    {
                        data: 'company_option',
                        name: 'company_option'
                    },
                    {
                        data: 'deal_type',
                        name: 'deal_type'
                    },
                    {
                        data: 'source',
                        name: 'source'
                    },
                    {
                        data: 'responsibles',
                        name: 'responsibles'
                    },
                    {
                        data: 'observer',
                        name: 'observer'
                    },
                    {
                        data: 'comment',
                        name: 'comment'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                order: [
                    [1, 'asc']
                ],
                lengthMenu: [10, 25, 50, 100],
                responsive: false, // scrollX: true + responsive false = fixed width work kore
                language: {
                    processing: '<i class="fas fa-spinner fa-spin"></i> Loading...'
                }
            });
        });
    </script>
@stop
