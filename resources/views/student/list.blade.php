@extends('layouts.app')
@section('title', 'Students')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Institute community</p>
        <h1>Students</h1>
        <p class="page-description">A shared directory for the people learning and growing at your institute.</p>
    </div>
    <a class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('students.create') }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        Add student
    </a>
</div>

<section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-labelledby="student-directory-title">
    <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 id="student-directory-title">Student directory</h2>
            <p id="student-result-count">Loading students...</p>
        </div>
        <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">Shared with your team</span>
    </div>
    <div class="border-b border-slate-200 bg-slate-50 px-5 py-4">
        <div class="max-w-md">
            <label class="mb-2 block text-sm font-medium text-slate-700" for="student-search">Search students</label>
            <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" type="search" id="student-search" placeholder="Search by name, email, or phone..." autocomplete="off">
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[600px] border-collapse text-left">
            <thead>
                <tr class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <th class="px-4 py-3" scope="col">ID</th>
                    <th class="px-4 py-3" scope="col">Student</th>
                    <th class="px-4 py-3" scope="col">Email</th>
                    <th class="px-4 py-3" scope="col">Phone</th>
                    <th class="px-4 py-3" scope="col"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                <tr><td class="px-5 py-12 text-center text-slate-500" colspan="5">Loading students...</td></tr>
            </tbody>
        </table>
    </div>
    <div id="student-pagination" class="flex items-center justify-center gap-3 border-t border-slate-200 px-5 py-4">
        <button class="min-h-9 cursor-pointer rounded-md border border-slate-300 px-3 text-sm font-semibold text-slate-700 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400" type="button" id="student-previous" disabled>Previous</button>
        <span class="text-sm font-medium text-slate-600" id="student-page">Page 1</span>
        <button class="min-h-9 cursor-pointer rounded-md border border-slate-300 px-3 text-sm font-semibold text-slate-700 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400" type="button" id="student-next" disabled>Next</button>
    </div>
</section>
<script>
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let studentSearchTimeout;

function escapeStudentHtml(value) {
    const element = document.createElement('span');
    element.textContent = value == null ? '' : String(value);
    return element.innerHTML;
}

function renderStudents(data) {
    if (data.students.length === 0) {
        return `<tr><td class="px-5 py-12 text-center text-slate-500" colspan="5"><h3 class="font-semibold text-slate-900">No students found.</h3></td></tr>`;
    }

    return data.students.map(student => `
        <tr class="border-t border-slate-200 hover:bg-slate-50">
            <td class="px-4 py-3 text-sm" data-label="ID"><span class="whitespace-nowrap">#${escapeStudentHtml(student.id)}</span></td>
            <td class="px-4 py-3 text-sm font-semibold text-slate-900" data-label="Student">${escapeStudentHtml(student.name)}</td>
            <td class="px-4 py-3 text-sm" data-label="Email">${escapeStudentHtml(student.email)}</td>
            <td class="px-4 py-3 text-sm" data-label="Phone">${escapeStudentHtml(student.phone)}</td>
            <td class="px-4 py-3 text-sm" data-label="Actions">
                <div class="flex flex-wrap gap-2 whitespace-nowrap">
                    <a class="inline-flex min-h-9 items-center justify-center rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100" href="/students/${student.id}">View</a>
                    <a class="inline-flex min-h-9 items-center justify-center rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100" href="/students/${student.id}/edit">Edit</a>
                    <form action="/students/${student.id}" method="POST" onsubmit="return confirm('Delete this student?')">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="cursor-pointer rounded-md bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-600 hover:text-white" type="submit">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    `).join('');
}

function updateStudentPagination(currentPage, lastPage) {
    document.querySelector('#student-previous').disabled = currentPage === 1;
    document.querySelector('#student-next').disabled = currentPage === lastPage;
    document.querySelector('#student-page').textContent = `Page ${currentPage}`;
}

async function loadStudents(page = 1) {
    const search = document.querySelector('#student-search').value.trim();
    const params = new URLSearchParams({ page: String(page), search });

    if (studentController) {
        studentController.abort();
    }
    studentController = new AbortController();

    try {
        const response = await fetch(`/students/data?${params}`, {
            signal: studentController.signal,
            headers: { 'Accept': 'application/json' },
        });

        if (!response.ok) {
            throw new Error(`Student load failed (${response.status})`);
        }

        const data = await response.json();
        document.querySelector('#student-table-body').innerHTML = renderStudents(data);
        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;
        updateStudentPagination(currentStudentPage, lastStudentPage);
        document.querySelector('#student-result-count').textContent =
            `${data.students.length} ${data.students.length === 1 ? 'student' : 'students'} on this page`;
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }

        document.querySelector('#student-table-body').innerHTML =
            `<tr><td class="px-5 py-12 text-center text-red-600" colspan="5">Unable to load students. Please try again.</td></tr>`;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    loadStudents(1);
});

document.querySelector('#student-next').addEventListener('click', function () {
    if (currentStudentPage < lastStudentPage) {
        loadStudents(currentStudentPage + 1);
    }
});

document.querySelector('#student-previous').addEventListener('click', function () {
    if (currentStudentPage > 1) {
        loadStudents(currentStudentPage - 1);
    }
});

document.querySelector('#student-search').addEventListener('input', function () {
    clearTimeout(studentSearchTimeout);
    studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
});
</script>
@endsection
