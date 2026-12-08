@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
<div class="card">
    <div class="header"><h1>Edit Student</h1></div>
    @include('partials.errors')
    <form action="/students/{{ $student->id }}" method="POST">
        @csrf
        @method('PUT')
        @include('student.form')
        <button type="submit">Update Student</button>
        <a class="button secondary" href="/students">Cancel</a>
    </form>
</div>
@endsection
