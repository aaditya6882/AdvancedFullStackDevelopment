
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
        <p class="mt-1 text-sm text-gray-600">Search and manage student records.</p>
    </div>
    <a href="{{ route('students.create') }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white transition-colors hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto">
        + Add Student
    </a>
</div>

<div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
    <input
        type="search"
        id="student-search"
        class="mb-4 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-sm"
        placeholder="Search students..."
    >

    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] border-collapse text-left text-sm text-gray-700">
            <thead>
                <tr class="bg-gray-100 text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">#</th>
                    <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Name</th>
                    <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Email</th>
                    <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Phone</th>
                    <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Date of birth</th>
                    <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body">
                {{-- Students will be loaded using Fetch API --}}
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="mt-4 flex flex-wrap items-center gap-3 border-t border-gray-100 pt-4">
        <button type="button" id="student-previous" class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 transition-colors hover:bg-gray-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-500 disabled:cursor-not-allowed disabled:opacity-50" disabled>
            Previous
        </button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 transition-colors hover:bg-gray-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-500 disabled:cursor-not-allowed disabled:opacity-50">
            Next
        </button>
    </div>
</div>

<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    async function loadStudents(page = 1) {
        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        const search = document.querySelector('#student-search').value;
        const params = new URLSearchParams({ search, page });

        try {
            const response = await fetch(`/students/data?${params.toString()}`, {
                signal: studentController.signal
            });

            if (!response.ok) {
                throw new Error(`Student request failed with status ${response.status}`);
            }

            const data = await response.json();
            document.querySelector('#student-table-body').innerHTML = renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            document.querySelector('#student-table-body').innerHTML = `
                <tr class="hover:bg-gray-50">
                    <td colspan="6" class="border-b border-gray-100 px-4 py-8 text-center text-gray-500">Unable to load students.</td>
                </tr>
            `;
        }
    }

    function renderStudents(data) {
        let studentTableRows = '';

        if (data.students.length === 0) {
            return `
                <tr class="hover:bg-gray-50">
                    <td colspan="6" class="border-b border-gray-100 px-4 py-8 text-center text-gray-500">No students found.</td>
                </tr>
            `;
        }

        data.students.forEach(student => {
            studentTableRows += `
                <tr class="transition-colors hover:bg-gray-50">
                    <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">${student.id}</td>
                    <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">${student.name}</td>
                    <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">${student.email}</td>
                    <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">${student.phone}</td>
                    <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">${student.date_of_birth ? new Date(student.date_of_birth).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : ''}</td>
                    <td class="space-x-1 whitespace-nowrap border-b border-gray-100 px-4 py-3 text-right">
                        <a href="/students/${student.id}" class="inline-flex min-h-9 items-center justify-center rounded bg-sky-600 px-3 py-1.5 text-sm font-medium text-white transition-colors hover:bg-sky-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">View</a>
                        <a href="/students/${student.id}/edit" class="inline-flex min-h-9 items-center justify-center rounded bg-amber-500 px-3 py-1.5 text-sm font-medium text-white transition-colors hover:bg-amber-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-600">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inline" onsubmit="return confirm('Delete this student?');">
                            <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex min-h-9 cursor-pointer items-center justify-center rounded bg-red-600 px-3 py-1.5 text-sm font-medium text-white transition-colors hover:bg-red-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        });

        return studentTableRows;
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        const previousButton = document.querySelector("#student-previous");
        const nextButton = document.querySelector("#student-next");
        const pageLabel = document.querySelector("#student-page");

        previousButton.disabled = currentStudentPage === 1;
        nextButton.disabled = currentStudentPage >= lastStudentPage;
        pageLabel.textContent = `Page ${currentStudentPage}`;
    }

    document.addEventListener("DOMContentLoaded", function () {
        loadStudents(1);
    });

    document
        .querySelector("#student-next")
        .addEventListener("click", function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

    document
        .querySelector("#student-previous")
        .addEventListener("click", function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

    document
        .querySelector("#student-search")
        .addEventListener("input", function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
</script>

@endsection