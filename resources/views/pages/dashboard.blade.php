@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1 class="mb-0">Welcome to the Dashboard</h1>
    <p class="text-muted">Your centralized hub for managing contact submissions with ease.</p>
@endsection

@section('content')
    <style>
        /* Friendly custom colors */
        .bg-skyblue {
            background: #87CEEB !important;
            color: #fff !important;
        }

        .bg-skygreen {
            background: #90EE90 !important;
            color: #fff !important;
        }

        .bg-cyan {
            background: #00CED1 !important;
            color: #fff !important;
        }

        .bg-lightpink {
            background: #FFB6C1 !important;
            color: #fff !important;
        }

        .bg-purple {
            background: #9370DB !important;
            color: #fff !important;
        }

        .bg-orange {
            background: #FFA07A !important;
            color: #fff !important;
        }

        .bg-teal {
            background: #20B2AA !important;
            color: #fff !important;
        }

        .bg-grey {
            background: #708090 !important;
            color: #fff !important;
        }

        .small-box {
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .small-box .icon {
            top: 10px;
            right: 15px;
            font-size: 48px;
            opacity: 0.25;
            transition: opacity 0.3s ease;
        }

        .small-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .small-box:hover .icon {
            opacity: 0.4;
        }
    </style>

    <div class="row">
        {{-- BidTrack Users --}}
        <div class="col-md-6">
            <div onclick="window.location='{{ route('customers.index', ['filter_field' => 'software', 'filter_value' => 'Bidtrack']) }}'"
                class="small-box bg-skyblue shadow-sm" style="cursor: pointer;">
                <div class="inner">
                    <h3>{{ $totalBidTrackUsers }}</h3>
                    <p>BidTrack Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-project-diagram"></i>
                </div>
            </div>
        </div>

        {{-- TimeTrack Users --}}
        <div class="col-md-6">
            <div onclick="window.location='{{ route('customers.index', ['filter_field' => 'software', 'filter_value' => 'Timetrack']) }}'"
                class="small-box bg-skygreen shadow-sm" style="cursor: pointer;">
                <div class="inner">
                    <h3>{{ $totalTimeTrackUsers }}</h3>
                    <p>TimeTracks Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-stopwatch"></i>
                </div>
            </div>
        </div>

        {{-- Other Users --}}
        <div class="col-md-6">
            <div onclick="window.location='{{ route('customers.index', ['filter_field' => 'software', 'filter_value' => 'other']) }}'"
                class="small-box bg-cyan shadow-sm" style="cursor: pointer;">
                <div class="inner">
                    <h3>{{ $otherUsers }}</h3>
                    <p>Other Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        {{-- Total Users --}}
        <div class="col-md-6">
            <div onclick="window.location='{{ route('customers.index') }}'" class="small-box bg-lightpink shadow-sm"
                style="cursor: pointer;">
                <div class="inner">
                    <h3>{{ $totalUsers }}</h3>
                    <p>Total Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
        </div>

        {{-- BidTrack Plan Users --}}
        <div class="col-md-6">
            <div class="small-box bg-purple shadow-sm"
                onclick="window.location='{{ route('plans.index', ['filter_field' => 'software', 'filter_value' => 'Bidtrack']) }}'"
                style="cursor: pointer;">
                <div class="inner">
                    <h3>{{ $totalBidTrackPlanUsers }}</h3>
                    <p>BidTrack Plan Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
            </div>
        </div>

        {{-- TimeTrack Plan Users --}}
        <div class="col-md-6">
            <div class="small-box bg-orange shadow-sm"
                onclick="window.location='{{ route('plans.index', ['filter_field' => 'software', 'filter_value' => 'Timetrack']) }}'"
                style="cursor: pointer;">
                <div class="inner">
                    <h3>{{ $totalTimetracksPlanUsers }}</h3>
                    <p>TimeTracks Plan Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </div>

        {{-- Other Plan Users --}}
        <div class="col-md-6">
            <div class="small-box bg-teal shadow-sm"
                onclick="window.location='{{ route('plans.index', ['filter_field' => 'software', 'filter_value' => 'other']) }}'">
                <div class="inner">
                    <h3>{{ $otherPlanUsers }}</h3>
                    <p>Other Plan Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-id-badge"></i>
                </div>
            </div>
        </div>

        {{-- Total Plan Users --}}
        <div class="col-md-6">
            <div class="small-box bg-grey shadow-sm">
                <div class="inner">
                    <h3>{{ $totalPlanUsers }}</h3>
                    <p>Total Plan Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-database"></i>
                </div>
            </div>
        </div>
    </div>
@endsection
