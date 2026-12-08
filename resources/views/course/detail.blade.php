@extends('layouts.app')
@section('title', 'Course Details')
@section('content')
<div class="card details">
    <div class="header"><h1>Course Details</h1></div>
    <p><strong>ID:</strong> {{ $course->id }}</p>
    <p><strong>Name:</strong> {{ $course->name }}</p>
    <p><strong>Description:</strong> {{ $course->description ?: 'Not provided' }}</p>
    <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
    <p><strong>Fee:</strong> {{ number_format((float) $course->fee, 2) }}</p>
    <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
    <p><strong>Status:</strong> {{ $course->is_active ? 'Active' : 'Inactive' }}</p>
    <div class="actions">
        <a class="button" href="{{ route('courses.edit', $course) }}">Edit Course</a>
        <a class="button secondary" href="{{ route('courses.index') }}">Back to Courses</a>
    </div>
</div>
@endsection
