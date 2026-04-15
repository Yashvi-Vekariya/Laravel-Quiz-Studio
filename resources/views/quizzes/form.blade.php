<div class="mb-3">
    <label class="form-label">Quiz Title</label>
    <input class="form-control form-control-lg" name="title" value="{{ old('title', $quiz?->title) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea class="form-control" name="description" rows="5">{{ old('description', $quiz?->description) }}</textarea>
</div>

<label class="switch-row">
    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $quiz?->is_published ?? true))>
    <span>Publish quiz so candidates can attempt it</span>
</label>

<div class="form-actions">
    <button class="btn btn-primary">{{ $quiz ? 'Update Quiz' : 'Create Quiz' }}</button>
    <a class="btn btn-outline-dark" href="{{ route('dashboard') }}">Cancel</a>
</div>
