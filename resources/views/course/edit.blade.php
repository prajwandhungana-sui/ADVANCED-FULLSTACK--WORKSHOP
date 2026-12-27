@extends('layouts.app')
@section('title', 'Edit Course')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Learning catalog / Edit</p>
        <h1>Update course</h1>
        <p class="page-description">Make changes to {{ $course->name }}.</p>
    </div>
    <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50" href="{{ route('courses.show', $course) }}">Back to course</a>
</div>

<section class="mx-auto w-full max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:p-8">
    <div class="mb-6">
        <h2>Course information</h2>
        <p>Update the details learners see in the institute catalog.</p>
    </div>
    @include('partials.errors')
    <form class="record-form" action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')
        @include('course.form')
        <div class="mt-7 flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row">
            <button class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" type="submit">Save changes</button>
            <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50" href="{{ route('courses.show', $course) }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
