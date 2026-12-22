@extends('layouts.app')

@section('title', $event->title)

@section('content')
@php
    $colors = ['draft' => 'secondary', 'open' => 'success', 'closed' => 'warning', 'completed' => 'primary'];
@endphp

<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $event->title }}</h1>
        <span class="badge text-bg-{{ $colors[$event->status->value] }}">{{ $event->status->label() }}</span>
    </div>
    <div>
        <a href="{{ route('admin.events.attendance', $event) }}" class="btn btn-outline-primary btn-sm">Attendance</a>
        <a href="{{ route('admin.events.index') }}" class="btn btn-link btn-sm">Back to list</a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-2"><div class="text-muted small">Venue</div>{{ $event->venue }}</div>
            <div class="col-md-3 mb-2"><div class="text-muted small">Date</div>{{ $event->event_date->format('d M Y') }}</div>
            <div class="col-md-3 mb-2"><div class="text-muted small">Time</div>{{ substr($event->start_time, 0, 5) }} - j{{ substr($event->end_time, 0, 5) }}</div>
            <div class="col-md-3 mb-2"><div class="text-muted small">Hours needed for certificate</div>{{ (float) $event->min_hours }}</div>
        </div>
        @if ($event->description)
            <p class="mt-3 mb-0">{{ $event->description }}</p>
        @endif
    </div>
</div>

<h2 class="h5">Roles and slots</h2>
<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light">
                <tr>
                    <th>Role</th>
                    <th class="text-center">Filled</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($event->roles as $role)
                    <tr>
                        <td>
                            {{ $role->name }}
                            @if ($role->description)
                                <div class="small text-muted">{{ $role->description }}</div>
                            @endif
                        </td>
                        <td class="text-center slot-count">{{ $role->confirmed_count }} / {{ $role->slot_limit }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" class="d-inline" data-confirm="Delete this role?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">No roles yet. Add one below.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<h2 class="h5">Add a role</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.events.roles.store', $event) }}" novalidate>
            @csrf
            <div class="row g-3 align-items-start">
                <div class="col-md-4">
                    <label for="name" class="form-label">Role name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Registration Desk" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="description" class="form-label">Description (optional)</label>
                    <input type="text" id="description" name="description" value="{{ old('description') }}"
                           class="form-control @error('description') is-invalid @enderror">
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-2">
                    <label for="slot_limit" class="form-label">Slots</label>
                    <input type="number" min="1" id="slot_limit" name="slot_limit" value="{{ old('slot_limit', 2) }}"
                           class="form-control @error('slot_limit') is-invalid @enderror" required>
                    @error('slot_limit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-2 d-flex align-items-end" style="min-height: 62px;">
                    <button type="submit" class="btn btn-primary w-100">Add role</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection