@forelse ($courses as $course)
    <tr>
        <td>{{ $course->id }}</td>
        <td class="font-semibold">{{ $course->name }}</td>
        <td class="min-w-48 whitespace-normal wrap-anywhere">{{ $course->description }}</td>
        <td>{{ $course->duration }}</td>
        <td>{{ $course->fee }}</td>
        <td>{{ $course->difficulty }}</td>
        <td>{{ $course->is_active }}</td>
        <td>
            <a class="inline-block rounded-md px-2 py-2 font-medium text-blue-700 hover:bg-blue-50" href="{{ route('courses.show', $course) }}">View</a>
            <a class="inline-block rounded-md px-2 py-2 font-medium text-blue-700 hover:bg-blue-50" href="{{ route('courses.edit', $course) }}">Edit</a>
            <x-delete-form :action="route('courses.destroy', $course)" />
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="8">
            No Courses Found.
        </td>
    </tr>
@endforelse
