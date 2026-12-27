@extends('layouts.app')
@section('title', 'Course Details')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Course library / Details</p>
        <h1>Course overview</h1>
        <p class="page-description">Review course information and update its details.</p>
    </div>
    <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50" href="{{ route('courses.index') }}">Back to courses</a>
</div>

<section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:p-8" aria-labelledby="course-name">
    <div class="flex flex-col gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-center">
        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-xl bg-blue-50 text-blue-600" aria-hidden="true">
            <svg width="27" height="27" viewBox="0 0 24 24" fill="none">
                <path d="M4 8.5 12 4l8 4.5-8 4.5L4 8.5ZM7 10.2v4.4c2.8 2.1 7.2 2.1 10 0v-4.4M20 9v6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
        <div class="min-w-0 flex-1">
            <p class="eyebrow">Course profile / #{{ $course->id }}</p>
            <h1 class="mt-2 text-2xl font-bold text-slate-900" id="course-name">{{ $course->name }}</h1>
            <p>{{ $course->difficulty }} learning track</p>
        </div>
        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600' }}">
            {{ $course->is_active ? 'Active' : 'Inactive' }}
        </span>
    </div>

    <dl class="grid grid-cols-1 gap-4 py-6 md:grid-cols-2">
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
            <dt class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">Duration</dt>
            <dd class="font-semibold text-slate-900">{{ $course->duration }} weeks</dd>
        </div>
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
            <dt class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">Course fee</dt>
            <dd class="font-semibold text-slate-900">{{ number_format((float) $course->fee, 2) }}</dd>
        </div>
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
            <dt class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">Difficulty</dt>
            <dd class="font-semibold text-slate-900">{{ $course->difficulty }}</dd>
        </div>
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 md:col-span-2">
            <dt class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">About this course</dt>
            <dd class="text-slate-600">{{ $course->description ?: 'No description has been added yet.' }}</dd>
        </div>
    </dl>

    <div class="flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row">
        <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('courses.edit', $course) }}">Edit course</a>
        <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50" href="{{ route('courses.index') }}">Back to courses</a>
    </div>
</section>
@endsection
