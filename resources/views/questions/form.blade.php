@php
    $selectedType = old('type', $question?->type?->value ?? 'single_choice');
    $oldOptions = old('options');
    $formOptions = $oldOptions ?: ($question?->options?->map(fn ($option) => ['text' => $option->option_text, 'image_path' => $option->image_path])->toArray() ?? [
        ['text' => ''],
        ['text' => ''],
    ]);
    $correctOptions = old('correct_options', $question?->options?->values()->filter->is_correct->keys()->map(fn ($key) => (string) $key)->toArray() ?? []);
@endphp

<div class="builder-grid">
    <div>
        <label class="form-label">Question Text</label>
        <textarea class="form-control form-control-lg" name="question_text" rows="4" required>{{ old('question_text', $question?->question_text) }}</textarea>
        <small class="form-hint">HTML is supported, for example: &lt;strong&gt;Important text&lt;/strong&gt;</small>
    </div>

    <div>
        <label class="form-label">Question Type</label>
        <select class="form-select form-select-lg" name="type" id="question-type" required>
            @foreach($types as $type)
                <option value="{{ $type->value }}" @selected($selectedType === $type->value)>
                    {{ $type->label() }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="form-label">Marks</label>
        <input class="form-control" type="number" min="1" max="100" name="marks" value="{{ old('marks', $question?->marks ?? 1) }}" required>
    </div>

    <div>
        <label class="form-label">Question Image</label>
        <input class="form-control" type="file" name="image" accept="image/*">
        @if($question?->image_path)
            <img class="preview-image" src="{{ asset('storage/'.$question->image_path) }}" alt="Current question image">
        @endif
    </div>

    <div class="span-2">
        <label class="form-label">Video URL</label>
        <input class="form-control" type="url" name="video_url" value="{{ old('video_url', $question?->video_url) }}" placeholder="https://www.youtube.com/embed/...">
        <small class="form-hint">Use an embeddable URL for best display during attempts.</small>
    </div>
</div>

<section class="answer-config" id="choice-config">
    <div class="panel-head compact">
        <div>
            <p class="eyebrow">Choice Options</p>
            <h2>Answer Options</h2>
        </div>
        <button type="button" class="btn btn-outline-dark btn-sm" data-add-option>Add Option</button>
    </div>

    <div id="options-container">
        @foreach($formOptions as $index => $option)
            <div class="option-editor">
                <input class="form-control" name="options[{{ $index }}][text]" value="{{ $option['text'] ?? '' }}" placeholder="Option text">
                <div>
                    <input class="form-control" type="file" name="options[{{ $index }}][image]" accept="image/*">
                    @if(!empty($option['image_path']))
                        <img class="preview-image small" src="{{ asset('storage/'.$option['image_path']) }}" alt="Option image">
                    @endif
                </div>
                <label>
                    <input type="checkbox" name="correct_options[]" value="{{ $index }}" @checked(in_array((string) $index, $correctOptions, true))>
                    Correct
                </label>
                <button type="button" class="btn btn-outline-danger btn-sm" data-remove-option>Remove</button>
            </div>
        @endforeach
    </div>
</section>

<section class="answer-config" id="direct-config">
    <label class="form-label">Correct Answer</label>
    <input class="form-control form-control-lg" name="correct_answer" value="{{ old('correct_answer', $question?->correct_answer) }}" placeholder="Expected number or text answer">
</section>

<div class="form-actions">
    <button class="btn btn-primary">{{ $question ? 'Update Question' : 'Save Question' }}</button>
    <a class="btn btn-outline-dark" href="{{ route('quizzes.show', $quiz) }}">Back to Quiz</a>
</div>
