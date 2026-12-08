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
            <p>{{ $students->count() }} {{ $students->count() === 1 ? 'student' : 'students' }} across the institute</p>
        </div>
        <span class="scope-chip">Shared with your team</span>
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
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td data-label="ID"><span class="table-id">#{{ $student->id }}</span></td>
                        <td data-label="Student"><span class="cell-primary">{{ $student->name }}</span></td>
                        <td data-label="Email">{{ $student->email }}</td>
                        <td data-label="Phone">{{ $student->phone }}</td>
                        <td class="actions-cell" data-label="Actions">
                            <div class="actions">
                                <a class="button button-secondary button-small" href="{{ route('students.show', $student) }}">View</a>
                                <a class="button button-secondary button-small" href="{{ route('students.edit', $student) }}">Edit</a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Delete this student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button-danger button-small" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty-cell" colspan="5">
                            <div class="empty-state">
                                <span class="empty-icon" aria-hidden="true">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                        <path d="M16 20v-1.6a3.4 3.4 0 0 0-3.4-3.4H6.4A3.4 3.4 0 0 0 3 18.4V20M9.5 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM16 4.3a3.5 3.5 0 0 1 0 6.8M17 15h1.6a3.4 3.4 0 0 1 3.4 3.4V20" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <h3>Your directory is ready</h3>
                                <p>Add a student to begin building your institute community.</p>
                                <a class="button" href="{{ route('students.create') }}">Add your first student</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
