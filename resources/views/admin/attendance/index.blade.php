@extends('layouts.app')

@section('title', 'Attendance')

@section('content')
<a href="{{ route('admin.events.show', $event) }}" class="small">&larr; Back to event</a>

<h1 class="h3 mt-2 mb-1">Attendance: {{ $event->title }}</h1>
<p class="text-muted">
    {{ $event->event_date->format('D, d M Y') }}, {{ substr($event->start_time, 0, 5) }} - {{ substr($event->end_time, 0, 5) }}.
    The times start as the event's own start and end. Change them if a volunteer came late or left early, then click Save.
    Hours are calculated automatically.
</p>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@forelse ($event->roles as $role)
    <h2 class="h5 mt-4">{{ $role->name }}</h2>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Volunteer</th>
                        <th style="width: 140px;">Check-in</th>
                        <th style="width: 140px;">Check-out</th>
                        <th style="width: 120px;">Hours</th>
                        <th class="text-end" style="width: 100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($role->signups as $signup)
                        @php
                            $record = $signup->attendance;
                            $in = $record ? $record->check_in->format('H:i') : substr($event->start_time, 0, 5);
                            $out = $record ? $record->check_out->format('H:i') : substr($event->end_time, 0, 5);
                        @endphp
                        <tr>
                            <td>
                                {{ $signup->user->name }}
                                <div class="small text-muted">{{ $signup->user->student_id }}</div>
                            </td>
                            <td>
                                <input type="time" name="check_in" value="{{ $in }}" form="att-{{ $signup->id }}" class="form-control form-control-sm" required>
                            </td>
                            <td>
                                <input type="time" name="check_out" value="{{ $out }}" form="att-{{ $signup->id }}" class="form-control form-control-sm" required>
                            </td>
                            <td>
                                @if ($record)
                                    <span class="badge text-bg-success">{{ number_format((float) $record->hours_worked, 2) }} h</span>
                                @else
                                    <span class="text-muted small">Not recorded</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <form id="att-{{ $signup->id }}" method="POST" action="{{ route('admin.signups.attendance', $signup) }}">
                                    @csrf
                                </form>
                                <button type="submit" form="att-{{ $signup->id }}" class="btn btn-sm btn-primary">Save</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No confirmed volunteers for this role.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@empty
    <div class="alert alert-light border">This event has no roles yet.</div>
@endforelse
@endsection