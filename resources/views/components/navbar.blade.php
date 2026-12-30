<nav class="bg-gray-900 text-white">
    <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-lg font-semibold">Training Institute</a>
        <div class="flex flex-wrap gap-2">
            @foreach (['students' => 'Students', 'courses' => 'Courses'] as $route => $label)
                <a href="{{ route($route.'.index') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700',
                        'bg-gray-700' => request()->routeIs($route.'.*'),
                    ])>{{ $label }}</a>
            @endforeach
        </div>
    </div>
</nav>
