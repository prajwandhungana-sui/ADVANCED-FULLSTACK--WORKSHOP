@extends('layouts.app')
@section('title', 'Edit Course')
@section('content')
<div class="card">
    <div class="header"><h1>Edit Course</h1></div>
    @include('partials.errors')
    <form action="/courses/{{ $course->id }}" method="POST">
        @csrf
        @method('PUT')
        @include('course.form')
        <button type="submit">Update Course</button>
        <a class="button secondary" href="/courses">Cancel</a>
    </form>
</div>
@endsection
