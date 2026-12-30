<x-layouts.app title="Course Details">
    <div class="mx-auto max-w-4xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold">Course Details</h1>
        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $course->id }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $course->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $course->description ?? 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $course->duration.' weeks' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 break-words text-gray-900">{{ number_format($course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Active</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
        </dl>
        <h2 class="mt-6 text-lg font-semibold">Enrolled students</h2>
        <ul class="mt-2 list-inside list-disc text-gray-700">
            @forelse ($course->students as $student)
                <li>{{ $student->name }}</li>
            @empty
                <li>No students enrolled.</li>
            @endforelse
        </ul>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('courses.edit', $course) }}" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Edit Course</a>
            <a href="{{ route('courses.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 font-medium text-gray-700 hover:bg-gray-50">Back to Courses</a>
        </div>
    </div>
</x-layouts.app>
