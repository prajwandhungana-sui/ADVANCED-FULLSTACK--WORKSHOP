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
            <p>{{ $courses->count() }} {{ $courses->count() === 1 ? 'course' : 'courses' }} available to you</p>
        </div>
        <span class="scope-chip">{{ auth()->user()->role === 'admin' ? 'Institute-wide view' : 'Your courses' }}</span>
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
            <tbody>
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
@endsection
