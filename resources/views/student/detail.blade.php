@extends('layouts.app')
@section('title', 'Student Details')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Student directory / Profile</p>
        <h1>Student profile</h1>
        <p class="page-description">A shared institute record for your student community.</p>
    </div>
    <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50" href="{{ route('students.index') }}">Back to students</a>
</div>

<section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:p-8" aria-labelledby="student-name">
    <div class="flex flex-col gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-center">
        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-xl bg-blue-50 text-blue-600" aria-hidden="true">
            <svg width="27" height="27" viewBox="0 0 24 24" fill="none">
                <path d="M16 20v-1.6a3.4 3.4 0 0 0-3.4-3.4H6.4A3.4 3.4 0 0 0 3 18.4V20M9.5 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM16 4.3a3.5 3.5 0 0 1 0 6.8M17 15h1.6a3.4 3.4 0 0 1 3.4 3.4V20" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
        </span>
        <div class="min-w-0 flex-1">
            <p class="eyebrow">Student profile / #{{ $student->id }}</p>
            <h1 class="mt-2 text-2xl font-bold text-slate-900" id="student-name">{{ $student->name }}</h1>
            <p>{{ $student->email }}</p>
        </div>
    </div>

    <dl class="grid grid-cols-1 gap-4 py-6 md:grid-cols-2">
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
            <dt class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">Phone</dt>
            <dd class="font-semibold text-slate-900">{{ $student->phone }}</dd>
        </div>
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
            <dt class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">Date of birth</dt>
            <dd class="font-semibold text-slate-900">{{ $student->date_of_birth?->format('d M Y') ?: 'Not provided' }}</dd>
        </div>
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
            <dt class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">Age</dt>
            <dd class="font-semibold text-slate-900">{{ $student->age ?? 'Not available' }}</dd>
        </div>
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 md:col-span-2">
            <dt class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">Address</dt>
            <dd class="text-slate-600">{{ $student->address ?: 'No address has been added yet.' }}</dd>
        </div>
    </dl>

    <div class="flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row">
        <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('students.edit', $student) }}">Edit student</a>
        <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50" href="{{ route('students.index') }}">Back to students</a>
    </div>
</section>
@endsection
