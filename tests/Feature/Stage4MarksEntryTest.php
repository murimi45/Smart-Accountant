<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\AssessmentType;
use App\Models\Classes;
use App\Models\ClassSubject;
use App\Models\ClassTeacher;
use App\Models\Exam;
use App\Models\ExamClass;
use App\Models\ExamMark;
use App\Models\ExamMarkSheet;
use App\Models\ExamSubject;
use App\Models\Schools;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSubjectAssignment;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class Stage4MarksEntryTest extends TestCase
{
    use DatabaseTransactions;

    private Schools $school;
    private User $admin;
    private User $authority;
    private User $teacherUser;
    private Teacher $teacher;
    private User $classTeacherUser;
    private AcademicYear $year;
    private Term $term;
    private Classes $class;
    private Subject $maths;
    private Exam $exam;
    private StudentEnrollment $enrollment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->school = Schools::create([
            'school_name' => 'Stage4 School '.uniqid(),
            'email' => 'stage4-'.uniqid().'@example.com',
            'phone' => '0700777888',
            'address' => 'Nairobi',
            'subscription_status' => 'active',
        ]);

        $this->admin = $this->makeUser('admin', false);
        $this->authority = $this->makeUser('admin', true);

        $this->year = AcademicYear::create([
            'school_id' => $this->school->id,
            'name' => '2026-S4-'.uniqid(),
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'is_current' => true,
            'status' => AcademicYear::STATUS_ACTIVE,
        ]);

        $this->term = Term::create([
            'school_id' => $this->school->id,
            'name' => 'Term 2',
            'academic_year_id' => $this->year->id,
            'term_number' => 2,
            'start_date' => '2026-05-01',
            'end_date' => '2026-08-01',
            'active' => true,
        ]);

        $this->class = Classes::create([
            'school_id' => $this->school->id,
            'name' => 'Grade 7',
            'order' => 7,
        ]);

        $this->maths = Subject::create([
            'school_id' => $this->school->id,
            'name' => 'Mathematics '.uniqid(),
            'is_compulsory' => true,
            'max_marks' => 100,
            'status' => 'active',
        ]);

        ClassSubject::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->maths->id,
            'is_compulsory' => true,
        ]);

        $type = AssessmentType::create([
            'school_id' => $this->school->id,
            'name' => 'End Term '.uniqid(),
            'category' => 'exam',
            'status' => 'active',
        ]);

        $this->exam = Exam::create([
            'school_id' => $this->school->id,
            'assessment_type_id' => $type->id,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
            'name' => 'End Term '.uniqid(),
            'status' => Exam::STATUS_OPEN,
            'marks_open_date' => '2026-06-01',
            'marks_close_date' => '2026-06-10',
        ]);
        ExamClass::create(['school_id' => $this->school->id, 'exam_id' => $this->exam->id, 'class_id' => $this->class->id]);
        ExamSubject::create([
            'school_id' => $this->school->id,
            'exam_id' => $this->exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->maths->id,
            'max_marks' => 100,
        ]);

        [$this->teacherUser, $this->teacher] = $this->makeTeacher('Subject Teacher');
        TeacherSubjectAssignment::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'teacher_id' => $this->teacher->id,
            'subject_id' => $this->maths->id,
            'class_id' => $this->class->id,
        ]);

        [$this->classTeacherUser] = $this->makeTeacher('Class Teacher');
        ClassTeacher::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'class_id' => $this->class->id,
            'teacher_id' => Teacher::where('user_id', $this->classTeacherUser->id)->first()->id,
        ]);

        $student = Student::create([
            'school_id' => $this->school->id,
            'full_name' => 'Amina Wanjiku',
            'phone' => '0711222333',
            'admission' => 'ADM-'.uniqid(),
            'gender' => 'female',
        ]);
        $this->enrollment = StudentEnrollment::create([
            'school_id' => $this->school->id,
            'student_id' => $student->id,
            'class_id' => $this->class->id,
            'term_id' => $this->term->id,
            'status' => StudentEnrollment::STATUS_ACTIVE,
        ]);

        Carbon::setTestNow('2026-06-05 10:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_assigned_teacher_can_save_and_must_finish_before_submit(): void
    {
        $this->act($this->teacherUser);

        $this->get(route('teacher.marks.show', [
            'exam' => $this->exam,
            'class' => $this->class,
            'subject' => $this->maths,
        ]))->assertOk()->assertSee('Amina Wanjiku');

        $sheet = ExamMarkSheet::first();
        $this->assertNotNull($sheet);
        $this->assertSame('draft', $sheet->status);

        $this->post(route('teacher.marks.submit', $sheet), [
            'entries' => [$this->enrollment->id => ['entry' => 'missing']],
        ])->assertSessionHasErrors('entries');
        $this->assertSame('draft', $sheet->fresh()->status);

        $this->post(route('teacher.marks.update', $sheet), [
            'entries' => [$this->enrollment->id => ['entry' => 'mark', 'score' => 150]],
        ])->assertSessionHasErrors('entries');

        $this->post(route('teacher.marks.submit', $sheet), [
            'entries' => [$this->enrollment->id => ['entry' => 'mark', 'score' => 78]],
        ])->assertRedirect();

        $this->assertSame('submitted', $sheet->fresh()->status);
        $this->assertDatabaseHas('exam_marks', [
            'exam_mark_sheet_id' => $sheet->id,
            'student_id' => $this->enrollment->student_id,
            'entry' => 'mark',
            'score' => '78.00',
        ]);
        $this->assertTrue($this->exam->fresh()->hasMarks());

        $this->from(route('teacher.marks.show', [
            'exam' => $this->exam, 'class' => $this->class, 'subject' => $this->maths,
        ]))->post(route('teacher.marks.submit', $sheet), [
            'entries' => [$this->enrollment->id => ['entry' => 'mark', 'score' => 80]],
        ])->assertSessionHasErrors('workflow');
    }

    public function test_unassigned_teacher_cannot_enter_marks(): void
    {
        [$other] = $this->makeTeacher('Other Teacher');
        $this->act($other);

        $this->get(route('teacher.marks.show', [
            'exam' => $this->exam,
            'class' => $this->class,
            'subject' => $this->maths,
        ]))->assertForbidden();
    }

    public function test_marks_are_refused_outside_the_window(): void
    {
        $this->act($this->teacherUser);
        $this->get(route('teacher.marks.show', [
            'exam' => $this->exam, 'class' => $this->class, 'subject' => $this->maths,
        ]));
        $sheet = ExamMarkSheet::first();

        Carbon::setTestNow('2026-06-11 10:00:00');

        $this->post(route('teacher.marks.update', $sheet), [
            'entries' => [$this->enrollment->id => ['entry' => 'absent']],
        ])->assertSessionHasErrors('workflow');
    }

    public function test_class_teacher_reviews_and_authority_publishes(): void
    {
        $this->act($this->teacherUser);
        $this->get(route('teacher.marks.show', [
            'exam' => $this->exam, 'class' => $this->class, 'subject' => $this->maths,
        ]));
        $sheet = ExamMarkSheet::first();
        $this->post(route('teacher.marks.submit', $sheet), [
            'entries' => [$this->enrollment->id => ['entry' => 'absent']],
        ])->assertRedirect();

        $this->act($this->teacherUser);
        $this->post(route('teacher.marks.review', $sheet))->assertSessionHasErrors('workflow');

        $this->act($this->classTeacherUser);
        $this->post(route('teacher.marks.review', $sheet))->assertRedirect();
        $this->assertSame(ExamMarkSheet::STATUS_UNDER_REVIEW, $sheet->fresh()->status);

        $this->post(route('teacher.marks.return', $sheet), ['reason' => 'Confirm the absence'])
            ->assertRedirect();
        $this->assertSame(ExamMarkSheet::STATUS_RETURNED, $sheet->fresh()->status);

        $this->act($this->teacherUser);
        $this->post(route('teacher.marks.submit', $sheet), [
            'entries' => [$this->enrollment->id => ['entry' => 'mark', 'score' => 64]],
        ])->assertRedirect();

        $this->act($this->classTeacherUser);
        $this->post(route('teacher.marks.review', $sheet))->assertRedirect();

        $this->act($this->admin);
        $this->post(route('exams.marks.approve', [$this->exam, $sheet]))->assertSessionHasErrors('workflow');

        $this->act($this->authority);
        $this->post(route('exams.marks.approve', [$this->exam, $sheet]))->assertRedirect();
        $this->post(route('exams.marks.lock', [$this->exam, $sheet]))->assertRedirect();
        $this->post(route('exams.marks.publish', [$this->exam, $sheet]))->assertRedirect();

        $this->assertSame(ExamMarkSheet::STATUS_PUBLISHED, $sheet->fresh()->status);
        $this->assertSame(ExamMark::ENTRY_MARK, $sheet->marks()->first()->entry);
    }

    public function test_existing_marks_lock_the_exam_structure(): void
    {
        $this->act($this->teacherUser);
        $this->get(route('teacher.marks.show', [
            'exam' => $this->exam, 'class' => $this->class, 'subject' => $this->maths,
        ]));
        $sheet = ExamMarkSheet::first();
        $this->post(route('teacher.marks.update', $sheet), [
            'entries' => [$this->enrollment->id => ['entry' => 'exempt']],
        ]);

        $this->act($this->admin);
        $this->from(route('exams.show', $this->exam))
            ->put(route('exams.configuration.update', $this->exam), [
                'classes' => [$this->class->id],
                'subjects' => [$this->class->id => [$this->maths->id]],
            ])
            ->assertSessionHasErrors('workflow');
    }

    private function act(User $user): void
    {
        $this->actingAs($user);
        $this->withSession(['two_factor_passed' => true]);
    }

    private function makeUser(string $role, bool $authority): User
    {
        $user = User::create([
            'admin_name' => $authority ? 'Head' : 'Plain',
            'email' => $role.'-'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => $role,
            'school_id' => $this->school->id,
            'can_publish_reports' => $authority,
        ]);
        $user->forceFill(['two_factor_enabled' => true])->save();

        return $user->fresh();
    }

    /** @return array{0: User, 1: Teacher} */
    private function makeTeacher(string $name): array
    {
        $user = User::create([
            'admin_name' => $name,
            'email' => 'teacher-'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => 'teacher',
            'school_id' => $this->school->id,
        ]);
        $teacher = Teacher::create([
            'school_id' => $this->school->id,
            'user_id' => $user->id,
            'full_name' => $name,
            'status' => 'active',
        ]);

        return [$user->fresh(), $teacher];
    }
}
