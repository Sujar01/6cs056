<x-layouts.app title="Students">
    <h1 class="text-3xl font-bold">Students</h1>
    <p class="mt-1 mb-4 text-gray-600">View and manage institute students.</p>
    <a href="{{ route('students.create') }}" class="inline-flex cursor-pointer items-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Create Student</a>

    <section data-search-list="students"
        data-url="{{ route('students.data') }}"
        data-show="{{ route('students.show', '__id__') }}"
        data-edit="{{ route('students.edit', '__id__') }}"
        data-delete="{{ route('students.destroy', '__id__') }}">
        <div class="mt-5 mb-4">
            <label class="mb-1 block text-sm font-medium text-gray-700" for="student-search">Search Students</label>
            <input class="block w-full max-w-lg rounded-md border border-gray-300 bg-white px-3 py-2 focus:ring-2 focus:ring-blue-200" type="search" id="student-search" placeholder="Search students..." maxlength="255">
        </div>
        <p class="mb-2 text-xs text-gray-500 sm:hidden">Scroll horizontally to see all columns.</p>
        <div tabindex="0" class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
            <table class="w-full min-w-[600px] text-left text-sm [&_th]:bg-gray-100 [&_th]:px-4 [&_th]:py-3 [&_th]:font-semibold [&_td]:border-t [&_td]:border-gray-200 [&_td]:px-4 [&_td]:py-3 [&_td]:whitespace-nowrap [&_th]:whitespace-nowrap [&_tbody_tr:hover]:bg-gray-50">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
                </thead>
                <tbody id="student-table-body" data-results></tbody>
            </table>
        </div>
        <template data-row>
            <tr>
                <td data-field="id"></td><td data-field="name"></td>
                <td data-field="email"></td><td data-field="phone"></td>
                <td class="space-x-2 whitespace-nowrap">
                    <a class="font-medium text-blue-700 hover:underline" data-link="show">View</a>
                    <a class="font-medium text-blue-700 hover:underline" data-link="edit">Edit</a>
                    <x-delete-form :action="route('students.destroy', '__id__')" />
                </td>
            </tr>
        </template>
        <div class="mt-4 flex flex-wrap items-center gap-3" id="student-pagination">
            <button type="button" id="student-previous" class="inline-flex cursor-pointer items-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300 disabled:text-gray-600" disabled>Previous</button>
            <span id="student-page" aria-live="polite">Page 1</span>
            <button type="button" id="student-next" class="inline-flex cursor-pointer items-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300 disabled:text-gray-600" disabled>Next</button>
        </div>
    </section>
</x-layouts.app>
