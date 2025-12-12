@extends('layouts.app')

@section('title', 'Welcome to NexaTrack')

@section('content')
    @include('welcome_layout.header')
    {{-- @include('welcome_layout.banner') --}}
    @include('welcome_layout.about')
    @include('welcome_layout.features')
    @include('welcome_layout.footer')
@endsection
