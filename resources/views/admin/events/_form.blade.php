<div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input type="text" id="title" name="title" value="{{ old('title', $event?->title) }}"
           class="form-control @error('title') is-invalid @enderror" required>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description (optional)</label>
    <textarea id="description" name="description" rows="3"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $event?->description) }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="venue" class="form-label">Venue</label>
    <input type="text" id="venue" name="venue" value="{{ old('venue', $event?->venue) }}"
           class="form-control @error('venue') is-invalid @enderror" required>
    @error('venue')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="event_date" class="form-label">Date</label>
        <input type="date" id="event_date" name="event_date"
               value="{{ old('event_date', $event?->event_date?->format('Y-m-d')) }}"
               class="form-control @error('event_date') is-invalid @enderror" required>
        @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="start_time" class="form-label">Start time</label>
        <input type="time" id="start_time" name="start_time"
               value="{{ old('start_time', $event ? substr($event->start_time, 0, 5) : '') }}"
               class="form-control @error('start_time') is-invalid @enderror" required>
        @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="end_time" class="form-label">End time</label>
        <input type="time" id="end_time" name="end_time"
               value="{{ old('end_time', $event ? substr($event->end_time, 0, 5) : '') }}"
               class="form-control @error('end_time') is-invalid @enderror" required>
        @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach (\App\Enums\EventStatus::cases() as $status)
                <option value="{{ $status->value }}"
                    {{ old('status', $event?->status?->value ?? 'draft') === $status->value ? 'selected' : '' }}>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        <div class="form-text">Draft is hidden. Open allows signups. Closed stops new signups.</div>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="min_hours" class="form-label">Minimum hours for a certificate</label>
        <input type="number" step="0.5" id="min_hours" name="min_hours"
               value="{{ old('min_hours', $event ? (float) $event->min_hours : 3) }}"
               class="form-control @error('min_hours') is-invalid @enderror" required>
        @error('min_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>