@extends('layouts.app')
@section('title', 'Course Details')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Course library / Details</p>
        <h1>Course overview</h1>
        <p class="page-description">Review course information and update its details.</p>
    </div>
    <a class="button button-secondary" href="{{ route('courses.index') }}">Back to courses</a>
</div>

<section class="detail-panel" aria-labelledby="course-name">
    <div class="detail-heading">
        <span class="detail-icon" aria-hidden="true">
            <svg width="27" height="27" viewBox="0 0 24 24" fill="none">
                <path d="M4 8.5 12 4l8 4.5-8 4.5L4 8.5ZM7 10.2v4.4c2.8 2.1 7.2 2.1 10 0v-4.4M20 9v6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
        <div class="detail-heading-copy">
            <p class="eyebrow">Course profile / #{{ $course->id }}</p>
            <h1 id="course-name">{{ $course->name }}</h1>
            <p>{{ $course->difficulty }} learning track</p>
        </div>
        <span class="status-chip {{ $course->is_active ? '' : 'is-inactive' }}">
            {{ $course->is_active ? 'Active' : 'Inactive' }}
        </span>
    </div>

    <dl class="detail-grid">
        <div class="detail-item">
            <dt>Duration</dt>
            <dd>{{ $course->duration }} weeks</dd>
        </div>
        <div class="detail-item">
            <dt>Course fee</dt>
            <dd>{{ number_format((float) $course->fee, 2) }}</dd>
        </div>
        <div class="detail-item">
            <dt>Difficulty</dt>
            <dd>{{ $course->difficulty }}</dd>
        </div>
        <div class="detail-item detail-item-wide">
            <dt>About this course</dt>
            <dd>{{ $course->description ?: 'No description has been added yet.' }}</dd>
        </div>
    </dl>

    <div class="detail-actions">
        <a class="button" href="{{ route('courses.edit', $course) }}">Edit course</a>
        <a class="button button-secondary" href="{{ route('courses.index') }}">Back to courses</a>
    </div>
</section>
@endsection
