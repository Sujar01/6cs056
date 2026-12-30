@props(['student', 'courses'])

<x-form-input name="name" label="Name" :value="$student->name" />
<x-form-input name="email" label="Email" type="email" :value="$student->email" />
<x-form-input name="phone" label="Phone" :value="$student->phone" />
<x-form-textarea name="address" label="Address" :value="$student->address" />
<x-form-input
    name="date_of_birth"
    label="Date of Birth"
    type="date"
    :value="$student->date_of_birth?->format('Y-m-d')"
/>
@php
    $selectedCourses = (array) old('course_ids', $student->exists ? $student->courses()->pluck('courses.id')->all() : []);
@endphp
<div class="mb-4">
    <label class="mb-1 block text-sm font-medium text-gray-700" for="course_ids">Courses</label>
    <input type="hidden" name="course_ids" value="">
    <select class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2" size="5" id="course_ids" name="course_ids[]" multiple>
        @foreach ($courses as $course)
            <option value="{{ $course->id }}" @selected(in_array($course->id, $selectedCourses))>{{ $course->name }}</option>
        @endforeach
    </select>
    @error('course_ids')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
    @error('course_ids.*')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
