<x-layouts.app title="Create Student">
    <section class="mx-auto w-full max-w-2xl rounded-xl border border-gray-200 bg-white shadow-sm p-5 sm:p-8">
        <h1 class="mb-6 text-2xl font-bold tracking-tight md:text-3xl">Create Student</h1>
        <form class="space-y-5" action="{{ route('students.store') }}" method="POST">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <div class="flex flex-wrap gap-3 pt-1">
                <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Create Student</button>
                <a class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium hover:bg-gray-100" href="{{ route('students.index') }}">Cancel</a>
            </div>

        </form>
    </section>

</x-layouts.app>
