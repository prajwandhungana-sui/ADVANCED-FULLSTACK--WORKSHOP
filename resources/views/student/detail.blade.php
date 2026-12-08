@extends('layouts.app')
@section('title', 'Student Details')
@section('content')
<div class="card details">
    <div class="header"><h1>Student Details</h1></div>
    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <p><strong>Address:</strong> {{ $student->address ?: 'Not provided' }}</p>
    <p><strong>Date of Birth:</strong> {{ $student->date_of_birth ?: 'Not provided' }}</p>
    <div class="actions">
        <a class="button" href="/students/{{ $student->id }}/edit">Edit Student</a>
        <a class="button secondary" href="/students">Back to Students</a>
    </div>
</div>
@endsection
