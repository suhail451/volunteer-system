@extends('layouts.app')

@section('title', $event->title)

@section('content')
@php
    $colors = ['draft' => 'secondary', 'open' => 'success', 'closed' => 'warning', 'completed' => 'secondary'];
@endphp

<a href="{{ route('events.index') }}" class="small">&larr; All events</a>

<div class="d-flex justify-content-between align-items-start mt-2 mb-3">
    <h1 class="h3 mb-0">{{ $event->title }}</h1>
    <span class="badge text-bg-{{ $colors[$event->status->value] }}">{{ $event->status->label() }}</span>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-2"><div class="text-muted small">Venue</div>{{ $event->venue }}</div>
            <div class="col-md-3 mb-2"><div class="text-muted small">Date</div>{{ $event->event_date->format('D, d M Y') }}</div>
            <div class="col-md-3 mb-2"><div class="text-muted small">Time</div>{{ substr($event->start_time, 0, 5) }} - {{ substr($event->end_time, 0, 5) }}</div>
            <div class="col-md-3 mb-2"><div class="text-muted small">Hours needed for certificate</div>{{ (float) $event->min_hours }}</div>
        </div>
        @if ($event->description)
            <p class="mt-3 mb-0">{{ $event->description }}</p>
        @endif
    </div>
</div>

@if ($event->status->value === 'open')
    @guest
        <div class="alert alert-info">
            <a href="{{ route('login') }}">Log in</a> or <a href="{{ route('register') }}">register</a> to sign up for a role.
        </div>
    @endguest
@elseif ($event->status->value === 'closed')
    <div class="alert alert-warning">New signups for this event are closed.</div>
@else
    <div class="alert alert-secondary">This event has finished.</div>
@endif

<h2 class="h5">Volunteer roles</h2>

@forelse ($event->roles as $role)
    @php
        $percent = $role->slot_limit > 0 ? min(100, round($role->confirmed_count / $role->slot_limit * 100)) : 0;
        $isFull = $role->confirmed_count >= $role->slot_limit;
        $mine = $mySignups->get($role->id);
        $active = $mine && $mine->status->value !== 'cancelled';
    @endphp
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h3 class="h6 mb-1">{{ $role->name }}</h3>
                    @if ($role->description)
                        <div class="small text-muted">{{ $role->description }}</div>
                    @endif
                </div>
                <div class="text-end">
                    <span class="slot-count">{{ $role->confirmed_count }} of {{ $role->slot_limit }} filled</span>
                    @if ($isFull)
                        <span class="badge text-bg-danger ms-1">Full</span>
                    @endif
                </div>
            </div>
            <div class="progress mt-2" style="height: 6px;">
                <div class="progress-bar {{ $isFull ? 'bg-danger' : 'bg-success' }}" @style(['width: ' . $percent . '%'])></div>
            </div>

            @auth
                @if (! auth()->user()->isAdmin())
                    @if ($active)
                        <div class="mt-3">
                            <span class="badge text-bg-{{ $mine->status->value === 'confirmed' ? 'success' : 'warning' }} me-2">
                                {{ $mine->status->value === 'confirmed' ? 'You are confirmed' : 'You are on the waitlist' }}
                            </span>
                            @if ($event->status->value !== 'completed')
                                <form method="POST" action="{{ route('signups.destroy', $mine) }}" class="d-inline" data-confirm="Cancel your signup for {{ $role->name }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                </form>
                            @endif
                        </div>
                    @elseif ($event->status->value === 'open')
                        <form method="POST" action="{{ route('signups.store', $role) }}" class="mt-3">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $isFull ? 'btn-warning' : 'btn-primary' }}">
                                {{ $isFull ? 'Join waitlist' : 'Sign up' }}
                            </button>
                        </form>
                    @endif
                @endif
            @endauth
        </div>
    </div>
@empty
    <div class="alert alert-light border">No roles have been added for this event yet.</div>
@endforelse
@endsection