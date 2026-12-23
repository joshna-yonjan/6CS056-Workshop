<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight md:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Search courses and manage fees, duration and difficulty.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Create Course</a>
    </div>

    <section class="min-w-0 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:p-5">
            <label class="shrink-0 text-sm font-medium" for="course-search">Search courses</label>
            <input class="block w-full min-w-0 rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none sm:max-w-md" type="search" id="course-search" name="search" placeholder="Search by course name">
            <button type="button" id="search-button" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Search</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm whitespace-nowrap [&_th]:px-4 [&_th]:py-3 [&_td]:px-4 [&_td]:py-3">
                <thead class="border-y border-gray-200 bg-gray-50 text-gray-600">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Active</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 [&_tr:hover]:bg-gray-50" id="course-results">
                    @include('course.partials.results', ['courses' => $courses])
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
