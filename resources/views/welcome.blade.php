<x-layouts.app title="Home">
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-3xl font-bold">Training Institute</h1>
        <p class="mt-2 text-gray-600">Manage students, courses and enrollments.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('students.index') }}" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Students</a>
            <a href="{{ route('courses.index') }}" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Courses</a>
        </div>
    </div>
</x-layouts.app>
