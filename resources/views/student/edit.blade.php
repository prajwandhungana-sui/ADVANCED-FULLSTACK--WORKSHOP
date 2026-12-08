@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Student directory / Edit</p>
        <h1>Update student</h1>
        <p class="page-description">Keep {{ $student->name }}'s institute record up to date.</p>
    </div>
    <a class="button button-secondary" href="{{ route('students.show', $student) }}">Back to profile</a>
</div>

<section class="form-panel">
    <div class="form-panel-header">
        <h2>Student information</h2>
        <p>Changes to this record are shared with your institute team.</p>
    </div>
    @include('partials.errors')
    <form class="record-form" action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        @include('student.form')
        <div class="form-footer">
            <button type="submit">Save changes</button>
            <a class="button button-secondary" href="{{ route('students.show', $student) }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
