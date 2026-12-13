
@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage the courses offered by the institute.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white transition-colors hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto">
            + Add Course
        </a>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-4">
            <label for="course-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search Courses</label>
            <input
                type="search"
                id="course-search"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-sm"
                placeholder="Search by course name..."
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse text-left text-sm text-gray-700">
                <thead>
                    <tr class="bg-gray-100 text-xs font-semibold uppercase tracking-wide text-gray-600">
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">#</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Name</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Duration</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Fee</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Difficulty</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Status</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">
                    @forelse ($courses as $course)
                        <tr class="transition-colors hover:bg-gray-50">
                            <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">{{ $course->id }}</td>
                            <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">{{ $course->name }}</td>
                            <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">{{ $course->duration }} wks</td>
                            <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                            <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">{{ $course->difficulty }}</td>

                            <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="space-x-1 whitespace-nowrap border-b border-gray-100 px-4 py-3 text-right">
                                <a
                                    href="{{ route('courses.show', $course) }}"
                                    class="inline-flex min-h-9 items-center justify-center rounded bg-sky-600 px-3 py-1.5 text-sm font-medium text-white transition-colors hover:bg-sky-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600"
                                >View</a>

                                <a
                                    href="{{ route('courses.edit', $course) }}"
                                    class="inline-flex min-h-9 items-center justify-center rounded bg-amber-500 px-3 py-1.5 text-sm font-medium text-white transition-colors hover:bg-amber-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-600"
                                >Edit</a>

                                <form
                                    action="{{ route('courses.destroy', $course) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('Delete this course?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="inline-flex min-h-9 cursor-pointer items-center justify-center rounded bg-red-600 px-3 py-1.5 text-sm font-medium text-white transition-colors hover:bg-red-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr class="hover:bg-gray-50">
                            <td colspan="7" class="border-b border-gray-100 px-4 py-8 text-center text-gray-500">
                                No courses yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $courses->links() }}
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();
            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error(`Search failed with status ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr class="hover:bg-gray-50">
                            <td colspan="7" class="border-b border-gray-100 px-4 py-8 text-center text-gray-500">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = `
                    <tr class="hover:bg-gray-50">
                        <td colspan="7" class="border-b border-gray-100 px-4 py-8 text-center text-gray-500">Unable to load courses.</td>
                    </tr>
                `;
            }
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr class="transition-colors hover:bg-gray-50">
                    <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">${course.id}</td>
                    <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">${course.name}</td>
                    <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">${course.duration} wks</td>
                    <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">${course.difficulty}</td>
                    <td class="whitespace-nowrap border-b border-gray-100 px-4 py-3">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium ${course.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700'}">
                            ${course.is_active ? 'Active' : 'Inactive'}
                        </span>
                    </td>
                    <td class="space-x-1 whitespace-nowrap border-b border-gray-100 px-4 py-3 text-right">
                        <a href="/courses/${course.id}" class="inline-flex min-h-9 items-center justify-center rounded bg-sky-600 px-3 py-1.5 text-sm font-medium text-white transition-colors hover:bg-sky-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">View</a>
                        <a href="/courses/${course.id}/edit" class="inline-flex min-h-9 items-center justify-center rounded bg-amber-500 px-3 py-1.5 text-sm font-medium text-white transition-colors hover:bg-amber-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-600">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex min-h-9 cursor-pointer items-center justify-center rounded bg-red-600 px-3 py-1.5 text-sm font-medium text-white transition-colors hover:bg-red-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection