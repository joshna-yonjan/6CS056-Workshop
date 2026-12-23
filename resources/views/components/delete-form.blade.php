@props(['action'])
<form action="{{ $action }}" method="POST" class="inline-block"
onsubmit="return confirm('Are you sure you want to delete this record?')">
@csrf
@method('DELETE')
<button type="submit" class="cursor-pointer rounded-md px-2 py-2 font-medium text-red-700 hover:bg-red-50">Delete</button>
</form>
