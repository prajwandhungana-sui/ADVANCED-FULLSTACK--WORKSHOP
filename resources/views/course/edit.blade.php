@extends('layouts.app')
@section('title', 'Edit Course')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Learning catalog / Edit</p>
        <h1>Update course</h1>
        <p class="page-description">Make changes to {{ $course->name }}.</p>
    </div>
    <a class="button button-secondary" href="{{ route('courses.show', $course) }}">Back to course</a>
</div>

<section class="form-panel">
    <div class="form-panel-header">
        <h2>Course information</h2>
        <p>Update the details learners see in the institute catalog.</p>
    </div>
    @include('partials.errors')
    <form class="record-form" action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')
        @include('course.form')
        <div class="form-footer">
            <button type="submit">Save changes</button>
            <a class="button button-secondary" href="{{ route('courses.show', $course) }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
