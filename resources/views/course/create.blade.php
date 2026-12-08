@extends('layouts.app')
@section('title', 'Create Course')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Learning catalog</p>
        <h1>Create a course</h1>
        <p class="page-description">Give learners a clear path to their next skill.</p>
    </div>
    <a class="button button-secondary" href="{{ route('courses.index') }}">Back to courses</a>
</div>

<section class="form-panel">
    <div class="form-panel-header">
        <h2>Course information</h2>
        <p>Fields marked as required help learners understand what to expect.</p>
    </div>
    @include('partials.errors')
    <form class="record-form" action="{{ route('courses.store') }}" method="POST">
        @csrf
        @include('course.form')
        <div class="form-footer">
            <button type="submit">Create course</button>
            <a class="button button-secondary" href="{{ route('courses.index') }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
