@extends('layouts.app')

@section('title', 'Manage events')

@section('content')
@php
    $colors = ['draft' => 'secondary', 'open' => 'success', 'closed' => 'warning', 'completed' => 'primary'];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Manage events</h1>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary">Create event</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th class="text-center">Roles</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td>
                            {{ $event->title }}
                            <div class="small text-muted">{{ $event->venue }}</div>
                        </td>
                        <td>{{ $event->event_date->format('d M Y') }}</td>
                        <td>{{ substr($event->start_time, 0, 5) }} - {{ substr($event->end_time, 0, 5) }}</td>
                        <td><span class="badge text-bg-{{ $colors[$event->status->value] }}">{{ $event->status->label() }}</span></td>
                        <td class="text-center">{{ $event->roles_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-sm btn-outline-primary">Manage</a>
                            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="d-inline" data-confirm="Delete this event?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No events yet. Click "Create event" to add one.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection