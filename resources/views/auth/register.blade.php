<x-layouts.app title="User Registration">
    <section class="mx-auto w-full my-auto max-w-md rounded-xl border border-gray-200 bg-white shadow-sm p-5 sm:p-8">
        <h1 class="mb-6 text-2xl font-bold tracking-tight md:text-3xl">User Registration </h1>

        <form class="space-y-4" action="{{ route('users.register') }}" method="POST" novalidate>

            @csrf

            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">Name</label>
                <input class="block w-full min-w-0 rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" type="text" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                <input class="block w-full min-w-0 rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">Password</label>
                <input class="block w-full min-w-0 rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" type="password" name="password" required>
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">Password Confirmation</label>
                <input class="block w-full min-w-0 rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" type="password" name="password_confirmation" required>
                @error('password_confirmation')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Register</button>
            <a class="block text-center text-sm font-medium text-blue-700 hover:underline" href=" {{ route('login') }}">Already have an account? Login</a>

        </form>
    </section>

</x-layouts.app>
