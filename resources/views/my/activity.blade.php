@extends('layouts.app')

@section('title', 'My activity')

@section('content')
@php
    $badge = ['confirmed' => 'success', 'waitlisted' => 'warning', 'cancelled' => 'secondary'];
    $hoursText = rtrim(rtrim(number_format($totalHours, 2), '0'), '.');
@endphp

<h1 class="h3 mb-3">My activity</h1>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Total hours worked</div>
            <div class="display-6">{{ $hoursText }}</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Events attended</div>
            <div class="display-6">{{ $eventsAttended }}</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Certificates earned</div>
            <div class="display-6">{{ $certificates->count() }}</div>
        </div></div>
    </div>
</div>

<h2 class="h5">My certificates</h2>
<div class="card shadow-sm mb-4">
    <ul class="list-group list-group-flush">
        @forelse ($certificates as $certificate)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-semibold">{{ $certificate->event->title }}</div>
                    <div class="small text-muted">
                        Issued {{ $certificate->issued_at->format('d M Y') }} &middot; <code>{{ $certificate->certificate_no }}</code>
                    </div>
                </div>
                <a href="{{ route('certificates.show', $certificate) }}" class="btn btn-sm btn-primary">View and print</a>
            </li>
        @empty
            <li class="list-group-item text-muted">
                No certificates yet. When you complete enough hours at an event, the admin can issue one.
            </li>
        @endforelse
    </ul>
</div>

<h2 class="h5">Hours worked</h2>
<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light">
                <tr>
                    <th>Event</th>
                    <th>Role</th>
                    <th>Date</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th class="text-end">Hours</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($attendances as $attendance)
                    @php $event = $attendance->signup->eventRole->event; @endphp
                    <tr>
                        <td>{{ $event->title }}</td>
                        <td>{{ $attendance->signup->eventRole->name }}</td>
                        <td>{{ $event->event_date->format('d M Y') }}</td>
                        <td>{{ $attendance->check_in->format('H:i') }}</td>
                        <td>{{ $attendance->check_out->format('H:i') }}</td>
                        <td class="text-end">{{ number_format((float) $attendance->hours_worked, 2) }} h</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">No hours recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<h2 class="h5">My signups</h2>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Event</th>
                    <th>Role</th>
                    <th>When</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($signups as $signup)
                    @php $event = $signup->eventRole->event; @endphp
                    <tr>
                        <td>
                            <a href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
                            <div class="small text-muted">{{ $event->venue }}</div>
                        </td>
                        <td>{{ $signup->eventRole->name }}</td>
                        <td>
                            {{ $event->event_date->format('d M Y') }}
                            <div class="small text-muted">{{ substr($event->start_time, 0, 5) }} - {{ substr($event->end_time, 0, 5) }}</div>
                        </td>
                        <td><span class="badge text-bg-{{ $badge[$signup->status->value] }}">{{ $signup->status->label() }}</span></td>
                        <td class="text-end">
                            @if ($signup->status->value !== 'cancelled' && $event->status->value !== 'completed')
                                <form method="POST" action="{{ route('signups.destroy', $signup) }}" class="d-inline" data-confirm="Cancel this signup?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            You have not signed up for anything yet. <a href="{{ route('events.index') }}">Browse events</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection