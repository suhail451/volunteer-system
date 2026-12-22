@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $colors = ['draft' => 'secondary', 'open' => 'success', 'closed' => 'warning', 'completed' => 'primary'];
    $hoursText = rtrim(rtrim(number_format($stats['hours'], 2), '0'), '.');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Dashboard</h1>
    <div>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm">Create event</a>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-primary btn-sm">Manage events</a>
        <a href="{{ route('admin.certificates.index') }}" class="btn btn-outline-primary btn-sm">Certificates</a>
    </div>
</div>

<div class="row g-3 row-cols-2 row-cols-md-3 row-cols-xl-5 mb-4">
    <div class="col">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Events</div>
            <div class="display-6">{{ $stats['events'] }}</div>
            <div class="small text-muted">{{ $stats['open_events'] }} open for signup</div>
        </div></div>
    </div>
    <div class="col">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Volunteers</div>
            <div class="display-6">{{ $stats['volunteers'] }}</div>
            <div class="small text-muted">registered</div>
        </div></div>
    </div>
    <div class="col">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Confirmed signups</div>
            <div class="display-6">{{ $stats['confirmed'] }}</div>
            <div class="small text-muted">{{ $stats['waitlisted'] }} on waitlists</div>
        </div></div>
    </div>
    <div class="col">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Hours logged</div>
            <div class="display-6">{{ $hoursText }}</div>
            <div class="small text-muted">all events</div>
        </div></div>
    </div>
    <div class="col">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Certificates issued</div>
            <div class="display-6">{{ $stats['certificates'] }}</div>
            <div class="small text-muted">verifiable online</div>
        </div></div>
    </div>
</div>

<h2 class="h5">Role fill rate by event</h2>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Role</th>
                    <th style="width: 110px;">Filled</th>
                    <th style="width: 280px;">Fill rate</th>
                    <th style="width: 110px;" class="text-center">Waitlisted</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr class="table-light">
                        <td colspan="4">
                            <a href="{{ route('admin.events.show', $event) }}" class="fw-semibold">{{ $event->title }}</a>
                            <span class="badge text-bg-{{ $colors[$event->status->value] }} ms-1">{{ $event->status->label() }}</span>
                            <span class="text-muted small ms-2">{{ $event->event_date->format('d M Y') }}</span>
                        </td>
                    </tr>
                    @forelse ($event->roles as $role)
                        @php
                            $percent = $role->slot_limit > 0 ? min(100, round($role->confirmed_count / $role->slot_limit * 100)) : 0;
                            $isFull = $role->confirmed_count >= $role->slot_limit;
                        @endphp
                        <tr>
                            <td class="ps-4">{{ $role->name }}</td>
                            <td class="slot-count">{{ $role->confirmed_count }} / {{ $role->slot_limit }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar {{ $isFull ? 'bg-danger' : 'bg-success' }}" @style(['width: ' . $percent . '%'])></div>
                                    </div>
                                    <span class="small text-muted" style="width: 42px;">{{ $percent }}%</span>
                                </div>
                            </td>
                            <td class="text-center">
                                @if ($role->waitlisted_count > 0)
                                    <span class="badge text-bg-warning">{{ $role->waitlisted_count }}</span>
                                @else
                                    <span class="text-muted">0</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="ps-4 text-muted small">No roles added yet.</td></tr>
                    @endforelse
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No events yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection