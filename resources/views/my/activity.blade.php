@extends('layouts.app')

@section('title', 'My activity')

@section('content')
@php
    $badge = ['confirmed' => 'success', 'waitlisted' => 'warning', 'cancelled' => 'secondary'];
@endphp

<h1 class="h3 mb-3">My activity</h1>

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

{{-- Module D will add "Hours worked" and "My certificates" sections here --}}
@endsection