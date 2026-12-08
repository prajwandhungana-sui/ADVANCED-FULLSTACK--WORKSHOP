@extends('layouts.app')
@section('title', 'Create Student')
@section('content')
<div class="card">
    <div class="header"><h1>Create Student</h1></div>
    @include('partials.errors')
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        @include('student.form')
        <button type="submit">Create Student</button>
    </form>
</div>
@endsection
