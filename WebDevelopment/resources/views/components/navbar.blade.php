<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-3 px-4 py-4 sm:px-6 md:flex-row lg:px-8">
        <a href="/" class="whitespace-nowrap text-lg font-bold text-white">
            Training Institute
        </a>

        <div class="flex w-full flex-wrap items-center justify-center gap-1 md:w-auto md:justify-end">
            @guest
                <a
                    href="{{ url('/register') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition-colors hover:bg-gray-800 hover:text-white',
                        'bg-gray-800 text-white' => request()->is('register'),
                    ])
                >
                    Register
                </a>

                <a
                    href="{{ route('login') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition-colors hover:bg-gray-800 hover:text-white',
                        'bg-gray-800 text-white' => request()->routeIs('login'),
                    ])
                >
                    Login
                </a>
            @endguest

            @auth
                <a
                    href="{{ route('courses.index') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition-colors hover:bg-gray-800 hover:text-white',
                        'bg-gray-800 text-white' => request()->routeIs('courses.*'),
                    ])
                >
                    Courses
                </a>

                <a
                    href="{{ route('students.index') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition-colors hover:bg-gray-800 hover:text-white',
                        'bg-gray-800 text-white' => request()->routeIs('students.*'),
                    ])
                >
                    Students
                </a>

                <form action="{{ url('/logout') }}" method="POST" class="flex">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition-colors hover:bg-gray-800 hover:text-white"
                    >
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
