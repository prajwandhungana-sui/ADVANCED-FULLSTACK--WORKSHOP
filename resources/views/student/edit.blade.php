@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Student directory / Edit</p>
        <h1>Update student</h1>
        <p class="page-description">Keep {{ $student->name }}'s institute record up to date.</p>
    </div>
    <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50" href="{{ route('students.show', $student) }}">Back to profile</a>
</div>

<section class="mx-auto w-full max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:p-8">
    <div class="mb-6">
        <h2>Student information</h2>
        <p>Changes to this record are shared with your institute team.</p>
    </div>
    @include('partials.errors')
    <form class="record-form" action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        @include('student.form')
        <div class="mt-7 flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row">
            <button class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" type="submit">Save changes</button>
            <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50" href="{{ route('students.show', $student) }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
