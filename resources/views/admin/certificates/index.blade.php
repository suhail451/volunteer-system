@extends('layouts.app')

@section('title', 'Certificates')

@section('content')
<h1 class="h3 mb-3">Certificates</h1>

<form method="GET" action="{{ route('admin.certificates.index') }}" class="row g-2 align-items-end mb-4">
    <div class="col-md-6 col-lg-5">
        <label for="event" class="form-label">Event</label>
        <select id="event" name="event" class="form-select">
            @foreach ($events as $event)
                <option value="{{ $event->id }}" {{ $selected && $selected->id === $event->id ? 'selected' : '' }}>
                    {{ $event->title }} ({{ $event->event_date->format('d M Y') }}, {{ $event->status->label() }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Show</button>
    </div>
</form>

@if (! $selected)
    <div class="alert alert-light border">Choose an event and click Show.</div>
@else
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <strong>{{ $selected->title }}</strong>
            <span class="text-muted">&middot; certificate rule: at least {{ number_format((float) $selected->min_hours, 2) }} hours worked</span>
        </div>
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Volunteer</th>
                        <th>Hours worked</th>
                        <th>Eligible</th>
                        <th>Certificate number</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            <td>
                                {{ $row['user']->name }}
                                <div class="small text-muted">{{ $row['user']->student_id }}</div>
                            </td>
                            <td>{{ number_format($row['hours'], 2) }} h</td>
                            <td>
                                @if ($row['eligible'])
                                    <span class="badge text-bg-success">Eligible</span>
                                @else
                                    <span class="badge text-bg-secondary">Not eligible</span>
                                @endif
                            </td>
                            <td>
                                @if ($row['certificate'])
                                    <code>{{ $row['certificate']->certificate_no }}</code>
                                    <div class="small text-muted">{{ $row['certificate']->issued_at->format('d M Y') }}</div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                     @if ($row['certificate'])
                                    <a href="{{ route('certificates.show', $row['certificate']) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                @endif
                                @if ($row['eligible'] && ! $row['certificate'])
                                    <form method="POST" action="{{ route('admin.certificates.store', [$selected, $row['user']]) }}"
                                          data-confirm="Issue a certificate to {{ $row['user']->name }}?">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary">Issue certificate</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No attendance has been recorded for this event yet.
                                <a href="{{ route('admin.events.attendance', $selected) }}">Record attendance</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection