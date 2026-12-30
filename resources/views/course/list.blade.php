<x-layouts.app title="Courses">
    <h1 class="text-3xl font-bold">Courses</h1>
    <p class="mt-1 mb-4 text-gray-600">View and manage training courses.</p>
    <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer items-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Create Course</a>

    <section data-search-list="courses"
        data-url="{{ route('courses.search') }}"
        data-show="{{ route('courses.show', '__id__') }}"
        data-edit="{{ route('courses.edit', '__id__') }}"
        data-delete="{{ route('courses.destroy', '__id__') }}">
        <div class="mt-5 mb-4">
            <label class="mb-1 block text-sm font-medium text-gray-700" for="course-search">Search Courses</label>
            <input class="block w-full max-w-lg rounded-md border border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-blue-200" type="search" id="course-search" placeholder="Search by course name..." maxlength="255">
        </div>
        <p class="mb-2 text-xs text-gray-500 sm:hidden">Scroll horizontally to see all columns.</p>
        <div tabindex="0" class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
            <table class="w-full min-w-[600px] text-left text-sm [&_th]:bg-gray-100 [&_th]:px-4 [&_th]:py-3 [&_th]:font-semibold [&_td]:border-t [&_td]:border-gray-200 [&_td]:px-4 [&_td]:py-3 [&_td]:whitespace-nowrap [&_th]:whitespace-nowrap [&_tbody_tr:hover]:bg-gray-50">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Active</th><th>Actions</th></tr>
                </thead>
                <tbody id="course-results" data-results>
                    @forelse ($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td><td>{{ $course->name }}</td>
                            <td>{{ $course->duration }} weeks</td><td>{{ number_format($course->fee, 2) }}</td>
                            <td>{{ $course->difficulty }}</td><td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="space-x-2 whitespace-nowrap">
                                <a class="font-medium text-blue-700 hover:underline" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="font-medium text-blue-700 hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">No courses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <template data-row>
            <tr>
                <td data-field="id"></td><td data-field="name"></td>
                <td data-field="duration" data-format="weeks"></td>
                <td data-field="fee" data-format="fee"></td>
                <td data-field="difficulty"></td><td data-field="is_active" data-format="boolean"></td>
                <td class="space-x-2 whitespace-nowrap">
                    <a class="font-medium text-blue-700 hover:underline" data-link="show">View</a>
                    <a class="font-medium text-blue-700 hover:underline" data-link="edit">Edit</a>
                    <x-delete-form :action="route('courses.destroy', '__id__')" />
                </td>
            </tr>
        </template>
    </section>
</x-layouts.app>
