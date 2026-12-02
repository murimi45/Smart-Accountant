<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\ClassSubject;
use App\Models\ClassTeacher;
use App\Models\Schools;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSubjectAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Stage2SubjectAllocationTest extends TestCase
{
    use DatabaseTransactions;

    private Schools $school;
    private User $admin;
    private AcademicYear $year;

    protected function setUp(): void
    {
        parent::setUp();

        $this->school = Schools::create([
            'school_name' => 'Stage2 School '.uniqid(),
            'email' => 'stage2-'.uniqid().'@example.com',
            'phone' => '0700333444',
            'address' => 'Nairobi',
            'subscription_status' => 'active',
        ]);

        $this->admin = User::create([
            'admin_name' => 'Admin',
            'email' => 'admin-'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => 'admin',
            'school_id' => $this->school->id,
        ]);
        $this->admin->forceFill(['two_factor_enabled' => true])->save();

        $this->year = AcademicYear::create([
            'school_id' => $this->school->id,
            'name' => '2026-S2-'.uniqid(),
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'is_current' => true,
            'status' => AcademicYear::STATUS_ACTIVE,
        ]);

        $this->actingAs($this->admin->fresh());
        $this->withSession(['two_factor_passed' => true]);
    }

    public function test_admin_can_create_learning_area(): void
    {
        $this->post(route('subjects.store'), [
            'name' => 'Mathematics',
            'code' => 'MATH',
            'is_compulsory' => 1,
            'max_marks' => 100,
            'status' => 'active',
            'sort_order' => 1,
        ])->assertRedirect(route('subjects.index'));

        $this->assertDatabaseHas('subjects', [
            'school_id' => $this->school->id,
            'name' => 'Mathematics',
            'code' => 'MATH',
        ]);
    }

    public function test_admin_can_allocate_subject_to_class(): void
    {
        $subject = Subject::create([
            'school_id' => $this->school->id,
            'name' => 'Kiswahili',
            'is_compulsory' => true,
            'max_marks' => 100,
            'status' => 'active',
        ]);

        $class = Classes::create([
            'school_id' => $this->school->id,
            'name' => 'Grade 4',
            'order' => 4,
        ]);

        $this->post(route('class-subjects.store'), [
            'academic_year_id' => $this->year->id,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'is_compulsory' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('class_subjects', [
            'academic_year_id' => $this->year->id,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
        ]);
    }

    public function test_teacher_assignment_requires_class_allocation_first(): void
    {
        $subject = Subject::create([
            'school_id' => $this->school->id,
            'name' => 'Science',
            'is_compulsory' => true,
            'max_marks' => 100,
            'status' => 'active',
        ]);
        $class = Classes::create([
            'school_id' => $this->school->id,
            'name' => 'Grade 5',
            'order' => 5,
        ]);
        $teacher = Teacher::create([
            'school_id' => $this->school->id,
            'full_name' => 'Jane Teacher',
            'status' => 'active',
        ]);

        $this->from(route('teacher-assignments.index'))
            ->post(route('teacher-assignments.store'), [
                'academic_year_id' => $this->year->id,
                'teacher_id' => $teacher->id,
                'subject_id' => $subject->id,
                'class_id' => $class->id,
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('subject_id');
    }

    public function test_admin_can_assign_teacher_after_allocation(): void
    {
        $subject = Subject::create([
            'school_id' => $this->school->id,
            'name' => 'Creative Arts',
            'is_compulsory' => true,
            'max_marks' => 100,
            'status' => 'active',
        ]);
        $class = Classes::create([
            'school_id' => $this->school->id,
            'name' => 'Grade 6',
            'order' => 6,
        ]);
        $teacher = Teacher::create([
            'school_id' => $this->school->id,
            'full_name' => 'John Teacher',
            'status' => 'active',
        ]);

        ClassSubject::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'is_compulsory' => true,
        ]);

        $this->post(route('teacher-assignments.store'), [
            'academic_year_id' => $this->year->id,
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('teacher_subject_assignments', [
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
        ]);
    }

    public function test_teacher_portal_shows_assignments(): void
    {
        $teacherUser = User::create([
            'admin_name' => 'Portal Teacher',
            'email' => 'teacher-'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => 'teacher',
            'school_id' => $this->school->id,
        ]);

        $teacher = Teacher::create([
            'school_id' => $this->school->id,
            'user_id' => $teacherUser->id,
            'full_name' => 'Portal Teacher',
            'status' => 'active',
        ]);

        $subject = Subject::create([
            'school_id' => $this->school->id,
            'name' => 'English',
            'is_compulsory' => true,
            'max_marks' => 100,
            'status' => 'active',
        ]);
        $class = Classes::create([
            'school_id' => $this->school->id,
            'name' => 'Grade 7',
            'order' => 7,
        ]);

        TeacherSubjectAssignment::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
        ]);

        ClassTeacher::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'class_id' => $class->id,
            'teacher_id' => $teacher->id,
        ]);

        $this->actingAs($teacherUser)
            ->get(route('teacher.my-classes'))
            ->assertOk()
            ->assertSee('English')
            ->assertSee('Grade 7');
    }

    public function test_subjects_hub_loads(): void
    {
        $this->get(route('subjects.hub'))
            ->assertOk()
            ->assertSee('Learning Areas')
            ->assertSee('Class Allocation');
    }

    public function test_admin_can_edit_class_allocation(): void
    {
        $subject = Subject::create([
            'school_id' => $this->school->id,
            'name' => 'Music',
            'is_compulsory' => true,
            'max_marks' => 100,
            'status' => 'active',
        ]);
        $class = Classes::create([
            'school_id' => $this->school->id,
            'name' => 'Grade 3',
            'order' => 3,
        ]);
        $allocation = ClassSubject::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'is_compulsory' => true,
            'max_marks' => 100,
        ]);

        $this->get(route('class-subjects.edit', $allocation))
            ->assertOk()
            ->assertSee('Edit Class Allocation');

        $this->put(route('class-subjects.update', $allocation), [
            'academic_year_id' => $this->year->id,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'is_compulsory' => 0,
            'max_marks' => 50,
        ])->assertRedirect();

        $allocation->refresh();
        $this->assertFalse((bool) $allocation->is_compulsory);
        $this->assertEquals(50, (float) $allocation->max_marks);
    }
}
