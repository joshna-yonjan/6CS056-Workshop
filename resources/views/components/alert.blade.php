@props(['type' => 'students'])

@if(session($type))
    <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800">
        {{ session($type) }}
    </div>
@endif
