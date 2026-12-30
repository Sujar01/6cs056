<x-layouts.app title="Student Details">
    <div class="mx-auto max-w-4xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold">Student Details</h1>
        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $student->id }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $student->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $student->email }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $student->phone }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Address</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $student->address ?? 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Date of birth</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Age</dt>
                <dd class="mt-1 break-words text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
        </dl>
        <h2 class="mt-6 text-lg font-semibold">Enrolled courses</h2>
        <ul class="mt-2 list-inside list-disc text-gray-700">
            @forelse ($student->courses as $course)
                <li>{{ $course->name }}</li>
            @empty
                <li>No courses enrolled.</li>
            @endforelse
        </ul>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('students.edit', $student) }}" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Edit Student</a>
            <a href="{{ route('students.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 font-medium text-gray-700 hover:bg-gray-50">Back to Students</a>
        </div>
    </div>
</x-layouts.app>
