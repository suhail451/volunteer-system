@extends('layouts.app')

@section('title', 'Verify certificate')

@section('content')
@php
    $hoursText = $hours !== null ? rtrim(rtrim(number_format($hours, 2), '0'), '.') : null;
@endphp

<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="h3 mb-1">Verify a certificate</h1>
        <p class="text-muted">Enter the certificate number printed on the certificate. No login is needed.</p>

        <form method="GET" action="{{ route('verify') }}" class="card shadow-sm mb-4">
            <div class="card-body">
                <label for="number" class="form-label">Certificate number</label>
                <div class="input-group">
                    <input type="text" id="number" name="number" value="{{ $number }}"
                           class="form-control text-uppercase" placeholder="e.g. VC-2026-ABCD2345"
                           autocomplete="off" required>
                    <button type="submit" class="btn btn-primary">Verify</button>
                </div>
            </div>
        </form>

        @if ($searched)
            @if ($certificate)
                <div class="card border-success shadow-sm">
                    <div class="card-header bg-success text-white fw-semibold">Valid certificate</div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Awarded to</dt>
                            <dd class="col-sm-8">{{ $certificate->user->name }}</dd>

                            <dt class="col-sm-4">Event</dt>
                            <dd class="col-sm-8">{{ $certificate->event->title }}</dd>

                            <dt class="col-sm-4">Event date</dt>
                            <dd class="col-sm-8">{{ $certificate->event->event_date->format('d F Y') }}</dd>

                            <dt class="col-sm-4">Venue</dt>
                            <dd class="col-sm-8">{{ $certificate->event->venue }}</dd>

                            <dt class="col-sm-4">Hours of service</dt>
                            <dd class="col-sm-8">{{ $hoursText }}</dd>

                            <dt class="col-sm-4">Issued on</dt>
                            <dd class="col-sm-8">{{ $certificate->issued_at->format('d F Y') }}</dd>

                            <dt class="col-sm-4">Certificate number</dt>
                            <dd class="col-sm-8 mb-0"><code>{{ $certificate->certificate_no }}</code></dd>
                        </dl>
                    </div>
                </div>
            @else
                <div class="alert alert-danger">
                    <strong>No certificate found</strong> for "{{ $number }}". Check the number and try again.
                </div>
            @endif
        @endif
    </div>
</div>
@endsection