@extends('layouts.app')

@section('title', 'Events')

@section('content')
@php
    $colors = ['draft' => 'secondary', 'open' => 'success', 'closed' => 'warning', 'completed' => 'secondary'];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Events</h1>
    <form method="GET" action="{{ route('events.index') }}" class="d-flex gap-2">
        <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search title or venue">
        <button type="submit" class="btn btn-primary">Search</button>
        @if ($search !== '')
            <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">Clear</a>
        @endif
    </form>
</div>

<div class="row g-3">
    @forelse ($events as $event)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h2 class="h5 mb-0">{{ $event->title }}</h2>
                        <span class="badge text-bg-{{ $colors[$event->status->value] }}">{{ $event->status->label() }}</span>
                    </div>
                    <div class="text-muted small">{{ $event->event_date->format('D, d M Y') }}, {{ substr($event->start_time, 0, 5) }} - {{ substr($event->end_time, 0, 5) }}</div>
                    <div class="text-muted small mb-3">{{ $event->venue }}</div>
                    <div class="small mb-3">{{ $event->roles_count }} roles &middot; {{ (int) $event->total_slots }} volunteer slots</div>
                    <a href="{{ route('events.show', $event) }}" class="btn btn-outline-primary mt-auto">View details</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border text-center mb-0">
                @if ($search !== '')
                    No events match "{{ $search }}".
                @else
                    No events are available yet. Please check back soon.
                @endif
            </div>
        </div>
    @endforelse
</div>
@endsection