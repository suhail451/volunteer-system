@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="p-5 mb-4 bg-white border rounded-3">
    <h1 class="display-6 fw-semibold">Campus Volunteer Management System</h1>
    <p class="lead text-muted">Sign up for event roles, track your hours and earn certificates that anyone can verify online.</p>
    <a class="btn btn-primary btn-lg me-2" href="{{ url('/events') }}">Browse events</a>
    @guest
        <a class="btn btn-outline-primary btn-lg" href="{{ route('register') }}">Create account</a>
    @endguest
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body">
            <h2 class="h5">For volunteers</h2>
            <p class="text-muted mb-0">Pick a role, join a waitlist when it is full, and keep a record of your hours.</p>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body">
            <h2 class="h5">For society leads</h2>
            <p class="text-muted mb-0">Plan events, set slot limits, mark attendance and issue certificates by a fixed rule.</p>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body">
            <h2 class="h5">Verify a certificate</h2>
            <p class="text-muted">Employers and universities can check a certificate number.</p>
            <a href="{{ url('/verify') }}" class="btn btn-sm btn-outline-secondary">Verify now</a>
        </div></div>
    </div>
</div>
@endsection