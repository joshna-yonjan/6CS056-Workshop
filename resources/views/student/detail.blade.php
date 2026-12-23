<x-layouts.app title="Student Details">
    <section class="mx-auto w-full max-w-3xl rounded-xl border border-gray-200 bg-white shadow-sm p-5 sm:p-8">
        <h1 class="mb-6 text-2xl font-bold tracking-tight md:text-3xl"> Student Details </h1>

        <div class="grid grid-cols-1 gap-6 font-medium wrap-anywhere md:grid-cols-2">
            <p>
                <strong class="mb-1 block text-sm font-normal text-gray-500">ID:</strong>
                {{ $student -> id }}
            </p>

            <p>
                <strong class="mb-1 block text-sm font-normal text-gray-500">Name:</strong>
                {{ $student -> name }}
            </p>

            <p>
                <strong class="mb-1 block text-sm font-normal text-gray-500">Email:</strong>
                {{ $student -> email }}
            </p>

            <p>
                <strong class="mb-1 block text-sm font-normal text-gray-500">Phone:</strong>
                {{ $student-> phone }}
            </p>

            <p>
                <strong class="mb-1 block text-sm font-normal text-gray-500">Address:</strong>
                {{ $student -> address }}
            </p>

            <p>
                <strong class="mb-1 block text-sm font-normal text-gray-500">Date of Birth:</strong>
                {{ $student -> date_of_birth?->format('d M Y') }}
            </p>

            <p>
                <strong class="mb-1 block text-sm font-normal text-gray-500">Age:</strong>
                {{ $student -> age ?? 'Not Available' }}
            </p>
        </div>

        <div class="mt-6 flex flex-wrap gap-3 border-t border-gray-200 pt-5">
            <a href="{{ route('students.edit', $student) }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"> Edit Student </a>

            <a class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium hover:bg-gray-100" href="{{ route('students.index') }}">Back to Students</a>
        </div>
    </section>
</x-layouts.app>
