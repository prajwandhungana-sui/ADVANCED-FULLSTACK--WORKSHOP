@extends('layouts.app')
@section('title', 'Create Student')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Institute community</p>
        <h1>Add a student</h1>
        <p class="page-description">Create a shared record for someone in your learning community.</p>
    </div>
    <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50" href="{{ route('students.index') }}">Back to students</a>
</div>

<section class="mx-auto w-full max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:p-8">
    <div class="mb-6">
        <h2>Student information</h2>
        <p>Student records are shared with your institute team.</p>
    </div>
    @include('partials.errors')
    <form class="record-form" action="{{ route('students.store') }}" method="POST">
        @csrf
        @include('student.form')
        <div class="mt-7 flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row">
            <button class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" type="submit">Add student</button>
            <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50" href="{{ route('students.index') }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
