@extends('layouts.app')
@section('title', 'Students')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Institute community</p>
        <h1>Students</h1>
        <p class="page-description">A shared directory for the people learning and growing at your institute.</p>
    </div>
    <a class="button" href="{{ route('students.create') }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        Add student
    </a>
</div>

<section class="panel" aria-labelledby="student-directory-title">
    <div class="panel-heading">
        <div>
            <h2 id="student-directory-title">Student directory</h2>
            <p id="student-result-count">Loading students...</p>
        </div>
        <span class="scope-chip">Shared with your team</span>
    </div>
    <div class="search-toolbar">
        <div class="field search-field">
            <label for="student-search">Search students</label>
            <input type="search" id="student-search" placeholder="Search by name, email, or phone..." autocomplete="off">
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Student</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col"><span class="visually-hidden">Actions</span></th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                <tr><td class="empty-cell" colspan="5">Loading students...</td></tr>
            </tbody>
        </table>
    </div>
    <div id="student-pagination" class="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" disabled>Next</button>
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
        return `<tr><td class="empty-cell" colspan="5"><div class="empty-state"><h3>No students found.</h3></div></td></tr>`;
    }

    return data.students.map(student => `
        <tr>
            <td data-label="ID"><span class="table-id">#${escapeStudentHtml(student.id)}</span></td>
            <td data-label="Student"><span class="cell-primary">${escapeStudentHtml(student.name)}</span></td>
            <td data-label="Email">${escapeStudentHtml(student.email)}</td>
            <td data-label="Phone">${escapeStudentHtml(student.phone)}</td>
            <td class="actions-cell" data-label="Actions">
                <div class="actions">
                    <a class="button button-secondary button-small" href="/students/${student.id}">View</a>
                    <a class="button button-secondary button-small" href="/students/${student.id}/edit">Edit</a>
                    <form action="/students/${student.id}" method="POST" onsubmit="return confirm('Delete this student?')">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="button-danger button-small" type="submit">Delete</button>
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
            `<tr><td class="empty-cell" colspan="5">Unable to load students. Please try again.</td></tr>`;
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
