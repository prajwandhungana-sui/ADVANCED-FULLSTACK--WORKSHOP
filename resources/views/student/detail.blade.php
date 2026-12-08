@extends('layouts.app')
@section('title', 'Student Details')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Student directory / Profile</p>
        <h1>Student profile</h1>
        <p class="page-description">A shared institute record for your student community.</p>
    </div>
    <a class="button button-secondary" href="{{ route('students.index') }}">Back to students</a>
</div>

<section class="detail-panel" aria-labelledby="student-name">
    <div class="detail-heading">
        <span class="detail-icon" aria-hidden="true">
            <svg width="27" height="27" viewBox="0 0 24 24" fill="none">
                <path d="M16 20v-1.6a3.4 3.4 0 0 0-3.4-3.4H6.4A3.4 3.4 0 0 0 3 18.4V20M9.5 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM16 4.3a3.5 3.5 0 0 1 0 6.8M17 15h1.6a3.4 3.4 0 0 1 3.4 3.4V20" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
        </span>
        <div class="detail-heading-copy">
            <p class="eyebrow">Student profile / #{{ $student->id }}</p>
            <h1 id="student-name">{{ $student->name }}</h1>
            <p>{{ $student->email }}</p>
        </div>
    </div>

    <dl class="detail-grid">
        <div class="detail-item">
            <dt>Phone</dt>
            <dd>{{ $student->phone }}</dd>
        </div>
        <div class="detail-item">
            <dt>Date of birth</dt>
            <dd>{{ $student->date_of_birth?->format('d M Y') ?: 'Not provided' }}</dd>
        </div>
        <div class="detail-item">
            <dt>Age</dt>
            <dd>{{ $student->age ?? 'Not available' }}</dd>
        </div>
        <div class="detail-item detail-item-wide">
            <dt>Address</dt>
            <dd>{{ $student->address ?: 'No address has been added yet.' }}</dd>
        </div>
    </dl>

    <div class="detail-actions">
        <a class="button" href="{{ route('students.edit', $student) }}">Edit student</a>
        <a class="button button-secondary" href="{{ route('students.index') }}">Back to students</a>
    </div>
</section>
@endsection
