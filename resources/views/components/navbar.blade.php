<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-4 sm:px-6 md:flex-row lg:px-8">
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight hover:text-blue-200">Training Institute</a>

        <div class="flex flex-wrap items-center justify-center gap-1 sm:gap-3">

            @auth
                <a href="{{ route('students.index') }}"
                    class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-blue-600' : '' }}"> Students </a>

                <a href="{{ route('courses.index') }}"
                    class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-blue-600' : '' }}"> Courses </a>

                <span class="max-w-full px-2 text-sm wrap-anywhere text-gray-300">Welcome {{ auth()->user()->name }}</span>

                <form action="{{ route('users.logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="cursor-pointer block rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700">Logout</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-blue-600' : '' }}">Login</a>

                <a href="{{ route('users.register') }}" class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('users.register') ? 'bg-blue-600' : '' }}">Register</a>
            @endguest

        </div>
    </div>
</nav>
