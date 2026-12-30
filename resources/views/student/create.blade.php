<x-layouts.app title="Create Student">
    <div class="mx-auto w-full max-w-2xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold">Create Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <x-students.form :courses="$courses" :student="new \App\Models\Student()" />

        <button type="submit" class="inline-flex cursor-pointer items-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Create Student</button>
        <a href="{{ route('students.index') }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
    </form>
    </div>
</x-layouts.app>