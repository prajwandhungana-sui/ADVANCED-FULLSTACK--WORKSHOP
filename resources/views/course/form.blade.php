<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-slate-700" for="name">Course name</label>
        <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-slate-900 outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="name" name="name" value="{{ old('name', $course->name ?? '') }}" placeholder="e.g. Introduction to web development" required>
    </div>
    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-slate-700" for="description">Description <span class="font-normal text-slate-400">Optional</span></label>
        <textarea class="block min-h-28 w-full resize-y rounded-md border border-slate-300 bg-white px-3 py-2.5 text-slate-900 outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="description" name="description" placeholder="What will learners explore in this course?">{{ old('description', $course->description ?? '') }}</textarea>
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="duration">Duration <span class="font-normal text-slate-400">Weeks</span></label>
        <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-slate-900 outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="duration" type="number" min="1" name="duration" value="{{ old('duration', $course->duration ?? '') }}" placeholder="8" required>
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="fee">Course fee</label>
        <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-slate-900 outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="fee" type="number" min="0" step="0.01" name="fee" value="{{ old('fee', $course->fee ?? '') }}" placeholder="0.00" required>
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="difficulty">Difficulty</label>
        <select class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="difficulty" name="difficulty" required>
            @foreach(['Easy', 'Medium', 'Hard'] as $difficulty)
                <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty ?? 'Easy') === $difficulty)>
                    {{ $difficulty }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <span class="mb-2 block text-sm font-medium text-slate-700">Visibility</span>
        <input type="hidden" name="is_active" value="0">
        <label class="flex min-h-11 items-center gap-2 text-sm text-slate-700">
            <input class="h-4 w-4 accent-blue-600" type="checkbox" name="is_active" value="1" @checked(old('is_active', ($course->is_active ?? true)))>
            <span>Course is active</span>
        </label>
    </div>
</div>
