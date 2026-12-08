@extends('layouts.app')
@section('title', 'Create Course')
@section('content')
<div class="card">
    <div class="header"><h1>Create Course</h1></div>
    @include('partials.errors')
    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        @include('course.form')
        <button type="submit">Create Course</button>
    </form>
</div>
@endsection
