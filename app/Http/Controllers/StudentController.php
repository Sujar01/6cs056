<?php

namespace App\Http\Controllers;

use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return view('student.list');
    }

    public function data(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'page' => 'nullable|integer|min:1',
        ]);
        $search = trim($validated['search'] ?? '');
        $query = Student::query();
        if ($search !== '') {
            $query->where(function (Builder $query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        $perPage = 10;
        $lastPage = max(1, (int) ceil($query->count() / $perPage));
        $page = min((int) ($validated['page'] ?? 1), $lastPage);
        $students = $query->orderBy('id')->forPage($page, $perPage)
            ->get(['id', 'name', 'email', 'phone']);

        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    public function create()
    {
        return view('student.create', ['courses' => Course::orderBy('name')->get()]);
    }

    public function store(StoreStudentRequest $request)
    {
        $data = $request->validated();
        $courseIds = $data['course_ids'] ?? [];
        unset($data['course_ids']);
        $student = Student::create($data);
        $student->courses()->sync($courseIds);

        return redirect()->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        return view('student.detail', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student,
            'courses' => Course::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $data = $request->validated();
        $courseIds = $data['course_ids'] ?? [];
        $syncCourses = array_key_exists('course_ids', $data);
        unset($data['course_ids']);
        $student->update($data);
        if ($syncCourses) {
            $student->courses()->sync($courseIds);
        }

        return redirect()->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
