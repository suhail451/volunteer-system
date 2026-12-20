@extends('layouts.app')

@section('title', 'Create event')

@section('content')
<h1 class="h3 mb-3">Create event</h1>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.events.store') }}" novalidate>
            @csrf
            @include('admin.events._form', ['event' => null])
            <button type="submit" class="btn btn-primary">Create event</button>
            <a href="{{ route('admin.events.index') }}" class="btn btn-link">Cancel</a>
        </form>
    </div>
</div>
@endsection