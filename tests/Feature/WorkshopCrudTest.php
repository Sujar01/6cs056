<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use Tests\DatabaseTestCase;

class WorkshopCrudTest extends DatabaseTestCase
{
    private function courseData(): array
    {
        return [
            'name' => 'Laravel Basics',
            'description' => null,
            'duration' => 8,
            'fee' => 99.50,
            'difficulty' => 'Easy',
            'is_active' => true,
        ];
    }

    private function studentData(): array
    {
        return [
            'name' => 'Alex Student',
            'email' => 'alex@example.test',
            'phone' => '123456789',
            'address' => 'Example address',
            'date_of_birth' => '2000-01-15',
        ];
    }

    public function test_web_student_crud_and_enrollment(): void
    {
        $course = Course::create($this->courseData());
        $this->get(route('students.create'))->assertOk()->assertSee('Courses');
        $this->post(route('students.store'), $this->studentData() + ['course_ids' => [$course->id]])
            ->assertRedirect(route('students.index'));

        $student = Student::firstOrFail();
        $this->assertTrue($student->courses->contains($course));
        $this->assertTrue($course->students->contains($student));
        $this->get(route('students.show', $student))->assertOk()->assertSee('Laravel Basics');
        $this->get(route('students.edit', $student))->assertOk()->assertSee('Alex Student');

        $this->put(route('students.update', $student), array_merge($this->studentData(), [
            'name' => 'Alex Updated', 'course_ids' => null,
        ]))->assertRedirect(route('students.show', $student));
        $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Alex Updated']);
        $this->assertDatabaseCount('course_student', 0);

        $this->delete(route('students.destroy', $student))->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->get(route('students.show', $student->id))->assertNotFound();
    }

    public function test_web_course_crud(): void
    {
        $this->get(route('courses.create'))->assertOk();
        $this->post(route('courses.store'), $this->courseData())->assertRedirect(route('courses.index'));
        $course = Course::firstOrFail();
        $this->get(route('courses.index'))->assertOk()->assertSee('Laravel Basics');
        $this->get(route('courses.show', $course))->assertOk()->assertSee('Laravel Basics');
        $this->get(route('courses.edit', $course))->assertOk();
        $this->put(route('courses.update', $course), array_merge($this->courseData(), ['name' => 'Updated Course']))
            ->assertRedirect(route('courses.show', $course));
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Updated Course']);
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_validation_preserves_existing_student_email_on_update(): void
    {
        $student = Student::create($this->studentData());
        $this->post(route('students.store'), $this->studentData())
            ->assertSessionHasErrors('email');
        $this->put(route('students.update', $student), $this->studentData())
            ->assertSessionHasNoErrors()->assertRedirect(route('students.show', $student));
        $this->post(route('courses.store'), ['name' => '', 'duration' => 0, 'difficulty' => 'Unknown'])
            ->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);
        $this->post(route('students.store'), array_merge($this->studentData(), ['email' => 'other@example.test', 'course_ids' => [999]]))
            ->assertSessionHasErrors('course_ids.0');
    }

    public function test_student_api_crud_and_validation(): void
    {
        $this->postJson('/api/students', [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'phone']);
        $response = $this->postJson('/api/students', $this->studentData())
            ->assertCreated()->assertJsonPath('data.name', 'Alex Student')->assertJsonPath('data.date_of_birth', '2000-01-15');
        $id = $response->json('data.id');
        $this->getJson('/api/students')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/students/'.$id)->assertOk()->assertJsonPath('data.id', $id);
        $this->putJson('/api/students/'.$id, array_merge($this->studentData(), ['name' => 'New Name']))
            ->assertOk()->assertJsonPath('data.name', 'New Name');
        $this->deleteJson('/api/students/'.$id)->assertNoContent();
        $this->getJson('/api/students/'.$id)->assertNotFound();
    }

    public function test_course_api_crud_and_validation(): void
    {
        $this->postJson('/api/courses', [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);
        $response = $this->postJson('/api/courses', $this->courseData())
            ->assertCreated()->assertJsonPath('data.name', 'Laravel Basics');
        $id = $response->json('data.id');
        $this->getJson('/api/courses')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/courses/'.$id)->assertOk()->assertJsonPath('data.is_active', true);
        $this->patchJson('/api/courses/'.$id, array_merge($this->courseData(), ['difficulty' => 'Hard']))
            ->assertOk()->assertJsonPath('data.difficulty', 'Hard');
        $this->deleteJson('/api/courses/'.$id)->assertNoContent();
        $this->getJson('/api/courses/'.$id)->assertNotFound();
    }

    public function test_search_and_student_pagination(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Student::create(array_merge($this->studentData(), ['name' => 'Student '.$i, 'email' => 'student'.$i.'@example.test']));
        }
        Course::create($this->courseData());
        Course::create(array_merge($this->courseData(), ['name' => 'Database Basics']));

        $this->get(route('students.index'))->assertOk()->assertSee('student-table-body');
        $this->getJson('/students/data?page=1')->assertOk()->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)->assertJsonPath('last_page', 2);
        $this->getJson('/students/data?page=2')->assertOk()->assertJsonCount(2, 'students')->assertJsonPath('current_page', 2);
        $this->getJson('/students/data?search=student12')->assertOk()->assertJsonCount(1, 'students')
            ->assertJsonPath('current_page', 1);
        $this->getJson('/students/data?search=missing')->assertOk()->assertJsonCount(0, 'students')
            ->assertJsonPath('last_page', 1);
        $this->getJson('/students/data?page=0')->assertUnprocessable();
        $this->getJson('/courses/search?search=Laravel')->assertOk()->assertJsonCount(1)
            ->assertJsonPath('0.name', 'Laravel Basics');
        $this->getJson('/courses/search?search=missing')->assertOk()->assertJsonCount(0);
        $this->getJson('/courses/search')->assertOk()->assertJsonCount(2);
    }

    public function test_deleting_a_course_removes_enrollment_links(): void
    {
        $student = Student::create($this->studentData());
        $course = Course::create($this->courseData());
        $student->courses()->attach($course);
        $course->delete();
        $this->assertDatabaseCount('course_student', 0);
        $this->assertDatabaseHas('students', ['id' => $student->id]);
    }
}
