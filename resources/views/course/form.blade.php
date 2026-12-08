<div class="form-grid">
    <div class="field field-span-2">
        <label for="name">Course name</label>
        <input id="name" name="name" value="{{ old('name', $course->name ?? '') }}" placeholder="e.g. Introduction to web development" required>
    </div>
    <div class="field field-span-2">
        <label for="description">Description <span class="cell-secondary">Optional</span></label>
        <textarea id="description" name="description" placeholder="What will learners explore in this course?">{{ old('description', $course->description ?? '') }}</textarea>
    </div>
    <div class="field">
        <label for="duration">Duration <span class="cell-secondary">Weeks</span></label>
        <input id="duration" type="number" min="1" name="duration" value="{{ old('duration', $course->duration ?? '') }}" placeholder="8" required>
    </div>
    <div class="field">
        <label for="fee">Course fee</label>
        <input id="fee" type="number" min="0" step="0.01" name="fee" value="{{ old('fee', $course->fee ?? '') }}" placeholder="0.00" required>
    </div>
    <div class="field">
        <label for="difficulty">Difficulty</label>
        <select id="difficulty" name="difficulty" required>
            @foreach(['Easy', 'Medium', 'Hard'] as $difficulty)
                <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty ?? 'Easy') === $difficulty)>
                    {{ $difficulty }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <span class="field-label">Visibility</span>
        <input type="hidden" name="is_active" value="0">
        <label class="checkbox-field">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', ($course->is_active ?? true)))>
            <span>Course is active</span>
        </label>
    </div>
</div>
