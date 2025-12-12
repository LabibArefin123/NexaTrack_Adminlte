@extends('adminlte::page')

@section('title', 'User Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1 class="mb-0">User Details</h1>
        <button class="btn btn-warning btn-sm d-flex align-items-center gap-1" onclick="history.back()">
            <i class="fas fa-arrow-left mr-1"></i> Go Back
        </button>
    </div>
@stop

@section('content')
    <div class="container-fluid">

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 20%">Name</th>
                                <td>{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <th style="width: 20%">Company Name</th>
                                <td>{{ $user->company_name }}</td>
                            </tr>
                            <tr>
                                <th>Username</th>
                                <td>{{ $user->username }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone 1</th>
                                <td>{{ $user->phone_1 ?? 'Not Provided' }}</td>
                            </tr>
                            <tr>
                                <th>Phone 2</th>
                                <td>{{ $user->phone_2 ?? 'Not Provided' }}</td>
                            </tr>
                            <tr>
                                <th>User Role</th>
                                <td>{{ $user->userType->name ?? 'Not Assigned' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@stop
