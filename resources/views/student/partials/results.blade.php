@forelse($students as $student)
    <tr>
        <td>{{ $student->id }}</td>
        <td class="font-semibold">{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->phone }}</td>
        <td>{{ $student->date_of_birth }}</td>

        <td>
            <a class="inline-block rounded-md px-2 py-2 font-medium text-blue-700 hover:bg-blue-50" href="{{ route('students.show', $student) }}">View</a>
            <a class="inline-block rounded-md px-2 py-2 font-medium text-blue-700 hover:bg-blue-50" href="{{ route('students.edit', $student) }}">Edit</a>

            <x-delete-form :action="route('students.destroy', $student)" />
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6">No students found.</td>
    </tr>
@endforelse
