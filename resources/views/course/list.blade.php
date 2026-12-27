@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Learning catalog</p>
        <h1>Courses</h1>
        <p class="page-description">Build, organize, and keep track of the learning experiences offered by your institute.</p>
    </div>
    <a class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('courses.create') }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        Create course
    </a>
</div>

<section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-labelledby="course-library-title">
    <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 id="course-library-title">Course library</h2>
            <p id="course-result-count">{{ $courses->count() }} {{ $courses->count() === 1 ? 'course' : 'courses' }} available to you</p>
        </div>
        <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">{{ auth()->user()->role === 'admin' ? 'Institute-wide view' : 'Your courses' }}</span>
    </div>
    <div class="border-b border-slate-200 bg-slate-50 px-5 py-4">
        <div class="max-w-md">
            <label class="mb-2 block text-sm font-medium text-slate-700" for="course-search">Search courses</label>
            <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" type="search" id="course-search" placeholder="Search by course name..." autocomplete="off">
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] border-collapse text-left">
            <thead>
                <tr class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <th class="px-4 py-3" scope="col">ID</th>
                    <th class="px-4 py-3" scope="col">Course</th>
                    <th class="px-4 py-3" scope="col">Duration</th>
                    <th class="px-4 py-3" scope="col">Fee</th>
                    <th class="px-4 py-3" scope="col">Level</th>
                    <th class="px-4 py-3" scope="col">Status</th>
                    <th class="px-4 py-3" scope="col"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse($courses as $course)
                    <tr class="border-t border-slate-200 hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm" data-label="ID"><span class="whitespace-nowrap">#{{ $course->id }}</span></td>
                        <td class="px-4 py-3 text-sm" data-label="Course">
                            <span class="block font-semibold text-slate-900">{{ $course->name }}</span>
                            <span class="mt-1 block text-xs text-slate-500">{{ $course->description ?: 'No description added' }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm" data-label="Duration">{{ $course->duration }} weeks</td>
                        <td class="px-4 py-3 text-sm" data-label="Fee">{{ number_format((float) $course->fee, 2) }}</td>
                        <td class="px-4 py-3 text-sm" data-label="Level">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3 text-sm" data-label="Status">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm" data-label="Actions">
                            <div class="flex flex-wrap items-center gap-2 whitespace-nowrap">
                                <a class="inline-flex min-h-9 items-center justify-center rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="inline-flex min-h-9 items-center justify-center rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Delete this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="cursor-pointer rounded-md bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-600 hover:text-white" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-12 text-center text-slate-500" colspan="7">
                            <div class="grid justify-items-center">
                                <span class="grid h-14 w-14 place-items-center rounded-xl bg-blue-50 text-blue-600" aria-hidden="true">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 8.5 12 4l8 4.5-8 4.5L4 8.5ZM7 10.2v4.4c2.8 2.1 7.2 2.1 10 0v-4.4M20 9v6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <h3 class="mt-4 text-base font-semibold text-slate-900">No courses yet</h3>
                                <p class="mt-1 max-w-md text-sm text-slate-500">Your course library is ready. Add a course to start building your institute catalog.</p>
                                <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('courses.create') }}">Create your first course</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
const courseResultCount = document.querySelector('#course-result-count');
let courseSearchTimeout;
let courseController = null;

function escapeHtml(value) {
    const element = document.createElement('span');
    element.textContent = value == null ? '' : String(value);
    return element.innerHTML;
}

function buildTableRow(course) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    return `
        <tr class="border-t border-slate-200 hover:bg-slate-50">
            <td class="px-4 py-3 text-sm" data-label="ID"><span class="whitespace-nowrap">#${escapeHtml(course.id)}</span></td>
            <td class="px-4 py-3 text-sm" data-label="Course">
                <span class="block font-semibold text-slate-900">${escapeHtml(course.name)}</span>
                <span class="mt-1 block text-xs text-slate-500">${escapeHtml(course.description || 'No description added')}</span>
            </td>
            <td class="px-4 py-3 text-sm" data-label="Duration">${escapeHtml(course.duration)} weeks</td>
            <td class="px-4 py-3 text-sm" data-label="Fee">${Number(course.fee).toFixed(2)}</td>
            <td class="px-4 py-3 text-sm" data-label="Level">${escapeHtml(course.difficulty)}</td>
            <td class="px-4 py-3 text-sm" data-label="Status">
                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ${course.is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600'}">${course.is_active ? 'Active' : 'Inactive'}</span>
            </td>
            <td class="px-4 py-3 text-sm" data-label="Actions">
                <div class="flex flex-wrap gap-2 whitespace-nowrap">
                    <a class="inline-flex min-h-9 items-center justify-center rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100" href="/courses/${course.id}">View</a>
                    <a class="inline-flex min-h-9 items-center justify-center rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100" href="/courses/${course.id}/edit">Edit</a>
                    <form action="/courses/${course.id}" method="POST" onsubmit="return confirm('Delete this course?')">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="cursor-pointer rounded-md bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-600 hover:text-white" type="submit">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    `;
}

async function searchCourses(search) {
    if (courseController) {
        courseController.abort();
    }

    courseController = new AbortController();
    const params = new URLSearchParams({ search });

    try {
        const response = await fetch(`/courses/search?${params}`, {
            signal: courseController.signal,
            headers: { 'Accept': 'application/json' },
        });

        if (!response.ok) {
            throw new Error(`Search failed (${response.status})`);
        }

        const courses = await response.json();
        courseResults.innerHTML = courses.length
            ? courses.map(buildTableRow).join('')
            : `<tr><td class="px-5 py-12 text-center text-slate-500" colspan="7"><h3 class="font-semibold text-slate-900">No courses found.</h3></td></tr>`;
        courseResultCount.textContent = `${courses.length} ${courses.length === 1 ? 'course' : 'courses'} available to you`;
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }

        courseResults.innerHTML = `<tr><td class="px-5 py-12 text-center text-red-600" colspan="7">Unable to search courses. Please try again.</td></tr>`;
    }
}

searchInput.addEventListener('input', function () {
    clearTimeout(courseSearchTimeout);
    courseSearchTimeout = setTimeout(() => searchCourses(this.value.trim()), 300);
});
</script>
@endsection
