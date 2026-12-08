@extends('layouts.app')
@section('title', 'Edit Course')
@section('content')
<div class="card">
    <div class="header"><h1>Edit Course</h1></div>
    @include('partials.errors')
    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')
        @include('course.form')
        <button type="submit">Update Course</button>
        <a class="button secondary" href="{{ route('courses.index') }}">Cancel</a>
    </form>
</div>
@endsection
