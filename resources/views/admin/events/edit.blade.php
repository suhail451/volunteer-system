@extends('layouts.app')

@section('title', 'Edit event')

@section('content')
<h1 class="h3 mb-3">Edit event</h1>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.events.update', $event) }}" novalidate>
            @csrf
            @method('PUT')
            @include('admin.events._form', ['event' => $event])
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-link">Cancel</a>
        </form>
    </div>
</div>
@endsection