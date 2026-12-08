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
    <p><strong>Date of Birth:</strong> {{ $student->date_of_birth?->format('d M Y') ?: 'Not provided' }}</p>
    <p><strong>Age:</strong> {{ $student->age ?? 'Not available' }}</p>
    <div class="actions">
        <a class="button" href="{{ route('students.edit', $student) }}">Edit Student</a>
        <a class="button secondary" href="{{ route('students.index') }}">Back to Students</a>
    </div>
</div>
@endsection
