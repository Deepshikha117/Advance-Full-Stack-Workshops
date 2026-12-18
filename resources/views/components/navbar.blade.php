<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-5xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight hover:text-gray-300">Training Institute</a>

        <div class="flex flex-wrap items-center gap-1">
            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">Register</a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">Login</a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">Students</a>
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">Courses</a>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white">
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>