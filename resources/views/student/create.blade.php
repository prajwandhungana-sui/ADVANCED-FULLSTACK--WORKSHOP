@extends('layouts.app')
@section('title', 'Create Student')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Institute community</p>
        <h1>Add a student</h1>
        <p class="page-description">Create a shared record for someone in your learning community.</p>
    </div>
    <a class="button button-secondary" href="{{ route('students.index') }}">Back to students</a>
</div>

<section class="form-panel">
    <div class="form-panel-header">
        <h2>Student information</h2>
        <p>Student records are shared with your institute team.</p>
    </div>
    @include('partials.errors')
    <form class="record-form" action="{{ route('students.store') }}" method="POST">
        @csrf
        @include('student.form')
        <div class="form-footer">
            <button type="submit">Add student</button>
            <a class="button button-secondary" href="{{ route('students.index') }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
