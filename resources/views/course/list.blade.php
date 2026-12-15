@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Learning catalog</p>
        <h1>Courses</h1>
        <p class="page-description">Build, organize, and keep track of the learning experiences offered by your institute.</p>
    </div>
    <a class="button" href="{{ route('courses.create') }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        Create course
    </a>
</div>

<section class="panel" aria-labelledby="course-library-title">
    <div class="panel-heading">
        <div>
            <h2 id="course-library-title">Course library</h2>
            <p id="course-result-count">{{ $courses->count() }} {{ $courses->count() === 1 ? 'course' : 'courses' }} available to you</p>
        </div>
        <span class="scope-chip">{{ auth()->user()->role === 'admin' ? 'Institute-wide view' : 'Your courses' }}</span>
    </div>
    <div class="search-toolbar">
        <div class="field search-field">
            <label for="course-search">Search courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off">
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Course</th>
                    <th scope="col">Duration</th>
                    <th scope="col">Fee</th>
                    <th scope="col">Level</th>
                    <th scope="col">Status</th>
                    <th scope="col"><span class="visually-hidden">Actions</span></th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse($courses as $course)
                    <tr>
                        <td data-label="ID"><span class="table-id">#{{ $course->id }}</span></td>
                        <td data-label="Course">
                            <span class="cell-primary">{{ $course->name }}</span>
                            <span class="cell-secondary">{{ $course->description ?: 'No description added' }}</span>
                        </td>
                        <td data-label="Duration">{{ $course->duration }} weeks</td>
                        <td data-label="Fee">{{ number_format((float) $course->fee, 2) }}</td>
                        <td data-label="Level">{{ $course->difficulty }}</td>
                        <td data-label="Status">
                            <span class="status-chip {{ $course->is_active ? '' : 'is-inactive' }}">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="actions-cell" data-label="Actions">
                            <div class="actions">
                                <a class="button button-secondary button-small" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="button button-secondary button-small" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Delete this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button-danger button-small" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty-cell" colspan="7">
                            <div class="empty-state">
                                <span class="empty-icon" aria-hidden="true">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 8.5 12 4l8 4.5-8 4.5L4 8.5ZM7 10.2v4.4c2.8 2.1 7.2 2.1 10 0v-4.4M20 9v6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <h3>No courses yet</h3>
                                <p>Your course library is ready. Add a course to start building your institute catalog.</p>
                                <a class="button" href="{{ route('courses.create') }}">Create your first course</a>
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
        <tr>
            <td data-label="ID"><span class="table-id">#${escapeHtml(course.id)}</span></td>
            <td data-label="Course">
                <span class="cell-primary">${escapeHtml(course.name)}</span>
                <span class="cell-secondary">${escapeHtml(course.description || 'No description added')}</span>
            </td>
            <td data-label="Duration">${escapeHtml(course.duration)} weeks</td>
            <td data-label="Fee">${Number(course.fee).toFixed(2)}</td>
            <td data-label="Level">${escapeHtml(course.difficulty)}</td>
            <td data-label="Status">
                <span class="status-chip ${course.is_active ? '' : 'is-inactive'}">${course.is_active ? 'Active' : 'Inactive'}</span>
            </td>
            <td class="actions-cell" data-label="Actions">
                <div class="actions">
                    <a class="button button-secondary button-small" href="/courses/${course.id}">View</a>
                    <a class="button button-secondary button-small" href="/courses/${course.id}/edit">Edit</a>
                    <form action="/courses/${course.id}" method="POST" onsubmit="return confirm('Delete this course?')">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="button-danger button-small" type="submit">Delete</button>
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
            : `<tr><td class="empty-cell" colspan="7"><div class="empty-state"><h3>No courses found.</h3></div></td></tr>`;
        courseResultCount.textContent = `${courses.length} ${courses.length === 1 ? 'course' : 'courses'} available to you`;
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }

        courseResults.innerHTML = `<tr><td class="empty-cell" colspan="7">Unable to search courses. Please try again.</td></tr>`;
    }
}

searchInput.addEventListener('input', function () {
    clearTimeout(courseSearchTimeout);
    courseSearchTimeout = setTimeout(() => searchCourses(this.value.trim()), 300);
});
</script>
@endsection
