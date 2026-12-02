<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\AssessmentType;
use App\Models\Classes;
use App\Models\ClassSubject;
use App\Models\ClassTeacher;
use App\Models\Exam;
use App\Models\ExamClass;
use App\Models\ExamMarkSheet;
use App\Models\ExamResult;
use App\Models\ExamSubject;
use App\Models\GradingScheme;
use App\Models\Schools;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSubjectAssignment;
use App\Models\Term;
use App\Models\User;
use App\Services\GradingService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class Stage5GradingAnalysisTest extends TestCase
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
            'school_name' => 'Stage5 School '.uniqid(),
            'email' => 'stage5-'.uniqid().'@example.com',
            'phone' => '0700777888',
            'address' => 'Nairobi',
            'subscription_status' => 'active',
        ]);

        $this->admin = $this->makeUser('admin', false);
        $this->authority = $this->makeUser('admin', true);

        $this->year = AcademicYear::create([
            'school_id' => $this->school->id,
            'name' => '2026-S5-'.uniqid(),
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
            'order' => random_int(1000, 9000),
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
            'weight' => 70,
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

        $this->enrollment = $this->enroll('Amina Wanjiku');

        Carbon::setTestNow('2026-06-05 10:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_scheme_grades_an_approved_register_and_shows_the_mean(): void
    {
        $this->makeScheme(GradingScheme::KIND_MARKS, true);

        $sheet = $this->approveRegister($this->exam, $this->maths, $this->teacherUser, [
            $this->enrollment->id => ['entry' => 'mark', 'score' => 86],
        ]);

        $this->assertDatabaseHas('exam_results', [
            'exam_mark_sheet_id' => $sheet->id,
            'student_id' => $this->enrollment->student_id,
            'class_id' => $this->class->id,
            'percentage' => '86.00',
            'grade_label' => 'Distinction',
            'grade_points' => '12.00',
        ]);

        $this->act($this->authority);
        $this->get(route('exams.marks.show', [$this->exam, $sheet]))
            ->assertOk()
            ->assertSee('Distinction')
            ->assertSee('Subject mean')
            ->assertSee('86%');

        $this->get(route('results.class', [
            'class' => $this->class,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
        ]))->assertOk()->assertSee('86%')->assertSee($this->maths->name);
    }

    public function test_rankings_follow_the_tick_for_marks_and_cbc(): void
    {
        $second = $this->enroll('Brian Otieno');
        $third = $this->enroll('Cynthia Achieng');
        $this->makeScheme(GradingScheme::KIND_MARKS, true, true);

        $this->approveRegister($this->exam, $this->maths, $this->teacherUser, [
            $this->enrollment->id => ['entry' => 'mark', 'score' => 90],
            $second->id => ['entry' => 'mark', 'score' => 90],
            $third->id => ['entry' => 'mark', 'score' => 50],
        ]);

        $byStudent = ExamResult::all()->keyBy('student_id');
        $this->assertSame(1, $byStudent[$this->enrollment->student_id]->position);
        $this->assertSame(1, $byStudent[$second->student_id]->position);
        $this->assertSame(3, $byStudent[$third->student_id]->position);

        $cbc = $this->makeScheme(GradingScheme::KIND_CBC, true);
        $this->exam->update(['grading_scheme_id' => $cbc->id]);
        app(GradingService::class)->syncExam($this->exam->fresh());

        $graded = ExamResult::where('entry', 'mark')->get();
        $this->assertTrue($graded->every(fn (ExamResult $row) => $row->position === null));
        $this->assertTrue($graded->contains(fn (ExamResult $row) => $row->grade_label === 'EE'));
        $this->assertTrue($graded->contains(fn (ExamResult $row) => $row->grade_label === 'AE'));

        $this->act($this->admin);
        $this->put(route('grading-schemes.update', $cbc), [
            'name' => $cbc->name,
            'kind' => 'cbc',
            'status' => 'active',
            'rankings_enabled' => '1',
            'is_default' => '1',
            'bands' => [
                ['label' => 'EE', 'min_percent' => 80, 'max_percent' => 100, 'points' => 4],
                ['label' => 'ME', 'min_percent' => 60, 'max_percent' => 79.99, 'points' => 3],
                ['label' => 'AE', 'min_percent' => 40, 'max_percent' => 59.99, 'points' => 2],
                ['label' => 'BE', 'min_percent' => 0, 'max_percent' => 39.99, 'points' => 1],
            ],
        ])->assertRedirect();

        $this->assertTrue($cbc->fresh()->allowsRankings());
        $byStudent = ExamResult::all()->keyBy('student_id');
        $this->assertSame(1, $byStudent[$this->enrollment->student_id]->position);
        $this->assertSame(1, $byStudent[$second->student_id]->position);
        $this->assertSame(3, $byStudent[$third->student_id]->position);

        $this->get(route('results.class', [
            'class' => $this->class,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
        ]))->assertOk()->assertSee('Position');
    }

    public function test_weighted_totals_combine_exam_weights(): void
    {
        $this->makeScheme(GradingScheme::KIND_MARKS, true);
        $opener = $this->secondExam('Opener', 30);

        $this->approveRegister($opener, $this->maths, $this->teacherUser, [
            $this->enrollment->id => ['entry' => 'mark', 'score' => 80],
        ]);
        $this->approveRegister($this->exam, $this->maths, $this->teacherUser, [
            $this->enrollment->id => ['entry' => 'mark', 'score' => 70],
        ]);

        $this->act($this->admin);
        $this->get(route('results.learner', $this->enrollment->student_id))
            ->assertOk()
            ->assertSee('Weighted term total')
            ->assertSee('73%');

        $this->get(route('results.class', [
            'class' => $this->class,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
        ]))->assertOk()->assertSee('73% combined');
    }

    public function test_subject_and_class_means_ignore_absent_learners(): void
    {
        $second = $this->enroll('Brian Otieno');
        $absent = $this->enroll('Absent Learner');
        $this->makeScheme(GradingScheme::KIND_MARKS, true);

        $this->approveRegister($this->exam, $this->maths, $this->teacherUser, [
            $this->enrollment->id => ['entry' => 'mark', 'score' => 80],
            $second->id => ['entry' => 'mark', 'score' => 60],
            $absent->id => ['entry' => 'absent'],
        ]);

        $this->act($this->admin);
        $this->get(route('results.class', [
            'class' => $this->class,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
        ]))->assertOk()->assertSee('70%');
    }

    public function test_missing_report_skips_absent_and_lists_unapproved_subjects(): void
    {
        $this->makeScheme(GradingScheme::KIND_MARKS, true);
        $english = $this->addSubject('English');

        $this->approveRegister($this->exam, $this->maths, $this->teacherUser, [
            $this->enrollment->id => ['entry' => 'absent'],
        ]);

        $this->act($this->admin);
        $this->get(route('results.missing', [
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
        ]))
            ->assertOk()
            ->assertSee($english->name)
            ->assertSee('Not approved')
            ->assertDontSee($this->maths->name);
    }

    public function test_teacher_sees_only_assigned_learning_areas(): void
    {
        $this->makeScheme(GradingScheme::KIND_MARKS, true);
        $english = $this->addSubject('English');
        [$englishUser, $englishTeacher] = $this->makeTeacher('English Teacher');
        TeacherSubjectAssignment::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'teacher_id' => $englishTeacher->id,
            'subject_id' => $english->id,
            'class_id' => $this->class->id,
        ]);

        $this->approveRegister($this->exam, $this->maths, $this->teacherUser, [
            $this->enrollment->id => ['entry' => 'mark', 'score' => 77],
        ]);
        $this->approveRegister($this->exam, $english, $englishUser, [
            $this->enrollment->id => ['entry' => 'mark', 'score' => 66],
        ]);

        $this->act($this->teacherUser);
        $this->get(route('teacher.results.class', [
            'class' => $this->class,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
        ]))->assertOk()->assertSee($this->maths->name)->assertDontSee($english->name);

        $this->get(route('teacher.results.subject', [
            'subject' => $english,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
        ]))->assertForbidden();

        [$other] = $this->makeTeacher('Unassigned');
        $this->act($other);
        $this->get(route('teacher.results.class', [
            'class' => $this->class,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
        ]))->assertForbidden();

        $this->act($this->classTeacherUser);
        $this->get(route('teacher.results.class', [
            'class' => $this->class,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
        ]))->assertOk()->assertSee($english->name)->assertSee($this->maths->name);
    }

    public function test_stored_result_keeps_the_class_after_the_enrollment_moves(): void
    {
        $this->makeScheme(GradingScheme::KIND_MARKS, true);
        $this->approveRegister($this->exam, $this->maths, $this->teacherUser, [
            $this->enrollment->id => ['entry' => 'mark', 'score' => 86],
        ]);

        $next = Classes::create([
            'school_id' => $this->school->id,
            'name' => 'Grade 8',
            'order' => random_int(1000, 9000),
        ]);
        $this->enrollment->update(['class_id' => $next->id]);

        $result = ExamResult::first();
        $this->assertSame($this->class->id, (int) $result->class_id);

        $this->act($this->admin);
        $this->get(route('results.learner', $this->enrollment->student_id))
            ->assertOk()
            ->assertSee('Grade 7')
            ->assertSee('Distinction')
            ->assertDontSee('Grade 8');
    }

    public function test_reopening_a_register_removes_stored_grades(): void
    {
        $this->makeScheme(GradingScheme::KIND_MARKS, true);
        $sheet = $this->approveRegister($this->exam, $this->maths, $this->teacherUser, [
            $this->enrollment->id => ['entry' => 'mark', 'score' => 86],
        ]);
        $this->assertSame(1, ExamResult::count());

        $this->act($this->authority);
        $this->post(route('exams.marks.reopen', [$this->exam, $sheet]), [
            'reason' => 'Score was entered in the wrong column',
        ])->assertRedirect();

        $this->assertSame(0, ExamResult::count());
        $this->get(route('exams.marks.show', [$this->exam, $sheet]))
            ->assertOk()
            ->assertDontSee('Distinction');
    }

    public function test_cbc_scheme_saves_the_ranking_tick_and_rejects_overlapping_bands(): void
    {
        $this->act($this->admin);
        $this->post(route('grading-schemes.store'), [
            'name' => 'CBC levels '.uniqid(),
            'kind' => 'cbc',
            'status' => 'active',
            'rankings_enabled' => '1',
            'is_default' => '1',
            'bands' => [
                ['label' => 'EE', 'min_percent' => 80, 'max_percent' => 100, 'points' => 4],
                ['label' => 'BE', 'min_percent' => 0, 'max_percent' => 79.99, 'points' => 1],
            ],
        ])->assertRedirect();

        $scheme = GradingScheme::where('kind', 'cbc')->first();
        $this->assertTrue($scheme->rankings_enabled);
        $this->assertTrue($scheme->allowsRankings());

        $this->from(route('grading-schemes.edit', $scheme))
            ->put(route('grading-schemes.update', $scheme), [
                'name' => $scheme->name,
                'kind' => 'cbc',
                'status' => 'active',
                'bands' => [
                    ['label' => 'EE', 'min_percent' => 50, 'max_percent' => 100],
                    ['label' => 'BE', 'min_percent' => 0, 'max_percent' => 60],
                ],
            ])->assertSessionHasErrors('bands');

        $this->assertTrue($scheme->fresh()->allowsRankings());
    }

    public function test_accountant_cannot_open_analysis_and_other_schools_cannot_see_schemes(): void
    {
        $scheme = $this->makeScheme(GradingScheme::KIND_MARKS, true);
        $accountant = $this->makeUser('accountant', false);

        $this->act($accountant);
        $this->get(route('results.index'))->assertForbidden();
        $this->get(route('teacher.results.index'))->assertForbidden();

        $other = Schools::create([
            'school_name' => 'Other School '.uniqid(),
            'email' => 'other-'.uniqid().'@example.com',
            'phone' => '0700111222',
            'address' => 'Kisumu',
            'subscription_status' => 'active',
        ]);
        $outsider = User::create([
            'admin_name' => 'Outsider',
            'email' => 'out-'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => 'admin',
            'school_id' => $other->id,
        ]);
        $outsider->forceFill(['two_factor_enabled' => true])->save();

        $this->act($outsider->fresh());
        $this->get(route('grading-schemes.edit', $scheme))->assertNotFound();
        $this->get(route('grading-schemes.index'))->assertOk()->assertDontSee($scheme->name);
    }

    private function makeScheme(string $kind, bool $default, bool $rank = false): GradingScheme
    {
        $this->act($this->admin);
        $name = ($kind === GradingScheme::KIND_CBC ? 'CBC ' : 'Marks ').uniqid();
        $bands = $kind === GradingScheme::KIND_CBC
            ? [
                ['label' => 'EE', 'min_percent' => 80, 'max_percent' => 100, 'points' => 4, 'remark' => 'Exceeding expectations'],
                ['label' => 'ME', 'min_percent' => 60, 'max_percent' => 79.99, 'points' => 3],
                ['label' => 'AE', 'min_percent' => 40, 'max_percent' => 59.99, 'points' => 2],
                ['label' => 'BE', 'min_percent' => 0, 'max_percent' => 39.99, 'points' => 1, 'remark' => 'Below expectations'],
            ]
            : [
                ['label' => 'Distinction', 'min_percent' => 80, 'max_percent' => 100, 'points' => 12, 'remark' => 'Excellent'],
                ['label' => 'Credit', 'min_percent' => 60, 'max_percent' => 79.99, 'points' => 8],
                ['label' => 'Pass', 'min_percent' => 40, 'max_percent' => 59.99, 'points' => 4],
                ['label' => 'Fail', 'min_percent' => 0, 'max_percent' => 39.99, 'points' => 1],
            ];

        $this->post(route('grading-schemes.store'), [
            'name' => $name,
            'kind' => $kind,
            'status' => 'active',
            'rankings_enabled' => $rank ? '1' : '0',
            'is_default' => $default ? '1' : '0',
            'bands' => $bands,
        ])->assertRedirect();

        return GradingScheme::where('name', $name)->firstOrFail();
    }

    private function secondExam(string $name, int $weight): Exam
    {
        $exam = Exam::create([
            'school_id' => $this->school->id,
            'assessment_type_id' => $this->exam->assessment_type_id,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
            'name' => $name.' '.uniqid(),
            'status' => Exam::STATUS_OPEN,
            'marks_open_date' => '2026-06-01',
            'marks_close_date' => '2026-06-10',
            'weight' => $weight,
        ]);
        ExamClass::create(['school_id' => $this->school->id, 'exam_id' => $exam->id, 'class_id' => $this->class->id]);
        ExamSubject::create([
            'school_id' => $this->school->id,
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->maths->id,
            'max_marks' => 100,
        ]);

        return $exam;
    }

    private function addSubject(string $name): Subject
    {
        $subject = Subject::create([
            'school_id' => $this->school->id,
            'name' => $name.' '.uniqid(),
            'is_compulsory' => true,
            'max_marks' => 100,
            'status' => 'active',
        ]);
        ClassSubject::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'class_id' => $this->class->id,
            'subject_id' => $subject->id,
            'is_compulsory' => true,
        ]);
        ExamSubject::create([
            'school_id' => $this->school->id,
            'exam_id' => $this->exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $subject->id,
            'max_marks' => 100,
        ]);

        return $subject;
    }

    private function approveRegister(Exam $exam, Subject $subject, User $teacher, array $entries): ExamMarkSheet
    {
        $this->act($teacher);
        $this->get(route('teacher.marks.show', [
            'exam' => $exam,
            'class' => $this->class,
            'subject' => $subject,
        ]))->assertOk();

        $sheet = ExamMarkSheet::where('exam_id', $exam->id)->where('subject_id', $subject->id)->firstOrFail();
        $this->post(route('teacher.marks.submit', $sheet), ['entries' => $entries])->assertRedirect();

        $this->act($this->classTeacherUser);
        $this->post(route('teacher.marks.review', $sheet))->assertRedirect();

        $this->act($this->authority);
        $this->post(route('exams.marks.approve', [$exam, $sheet]))->assertRedirect();

        return $sheet->fresh();
    }

    private function enroll(string $name): StudentEnrollment
    {
        $student = Student::create([
            'school_id' => $this->school->id,
            'full_name' => $name,
            'phone' => '0711'.random_int(100000, 999999),
            'admission' => 'ADM-'.uniqid(),
            'gender' => 'female',
        ]);

        return StudentEnrollment::create([
            'school_id' => $this->school->id,
            'student_id' => $student->id,
            'class_id' => $this->class->id,
            'term_id' => $this->term->id,
            'status' => StudentEnrollment::STATUS_ACTIVE,
        ]);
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
