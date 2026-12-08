<div class="field">
    <label for="name">Course Name</label>
    <input id="name" name="name" value="{{ old('name', $course->name ?? '') }}" required>
</div>
<div class="field">
    <label for="description">Description</label>
    <textarea id="description" name="description">{{ old('description', $course->description ?? '') }}</textarea>
</div>
<div class="field">
    <label for="duration">Duration (weeks)</label>
    <input id="duration" type="number" min="1" name="duration" value="{{ old('duration', $course->duration ?? '') }}" required>
</div>
<div class="field">
    <label for="fee">Fee</label>
    <input id="fee" type="number" min="0" step="0.01" name="fee" value="{{ old('fee', $course->fee ?? '') }}" required>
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
    <input type="hidden" name="is_active" value="0">
    <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', ($course->is_active ?? true))) style="width:auto"> Course is active</label>
</div>
