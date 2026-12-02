<?php

namespace Tests\Feature;

use App\Models\AcademicCalendar;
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
use App\Models\Invoice;
use App\Models\ReportCard;
use App\Models\ReportCardVersion;
use App\Models\Schools;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSubjectAssignment;
use App\Models\Term;
use App\Models\User;
use App\Services\ReportCardService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class Stage6ReportCardTest extends TestCase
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
            'school_name' => 'Stage6 School '.uniqid(),
            'email' => 'stage6-'.uniqid().'@example.com',
            'phone' => '0700666777',
            'address' => 'Nairobi',
            'subscription_status' => 'active',
        ]);

        $this->admin = $this->makeUser('admin', false);
        $this->authority = $this->makeUser('admin', true);

        $this->year = AcademicYear::create([
            'school_id' => $this->school->id,
            'name' => '2026-S6-'.uniqid(),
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
            'name' => 'Blue Class',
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

        AcademicCalendar::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
            'next_term_opening_date' => '2027-01-05',
        ]);

        Carbon::setTestNow('2026-06-05 10:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_preview_uses_cbc_levels_marks_attendance_and_the_next_term_date(): void
    {
        $this->makeScheme(GradingScheme::KIND_MARKS, true);
        $this->approveRegister([
            $this->enrollment->id => ['entry' => 'mark', 'score' => 86],
        ]);

        $show = $this->showUrl();
        $this->act($this->admin);
        $this->get(route('reports.index', ['term_id' => $this->term->id]))
            ->assertOk()
            ->assertSee('Amina Wanjiku')
            ->assertSee('Report cards');

        $this->get($show)
            ->assertOk()
            ->assertSee('>Level</th>', false)
            ->assertDontSee('>Grade</th>', false)
            ->assertSee('Distinction')
            ->assertSee('86 / 100')
            ->assertSee('Not yet recorded')
            ->assertSee('05 Jan 2027')
            ->assertDontSee('Outstanding fee balance')
            ->assertDontSee('Fee balance');

        $this->saveSettings(['presentation' => 'marks']);
        $this->get($show)->assertOk()->assertSee('>Grade</th>', false)->assertDontSee('>Level</th>', false);

        $pdf = $this->get(route('reports.pdf', ['student' => $this->enrollment->student_id, 'term_id' => $this->term->id]));
        $pdf->assertOk();
        $this->assertStringContainsString('pdf', (string) $pdf->headers->get('content-type'));
    }

    public function test_comments_follow_the_teacher_assignment(): void
    {
        $this->makeScheme(GradingScheme::KIND_MARKS, true);
        $this->approveRegister([
            $this->enrollment->id => ['entry' => 'mark', 'score' => 86],
        ]);

        $this->act($this->teacherUser);
        $this->put(route('teacher.reports.update', $this->enrollment->student_id), [
            'term_id' => $this->term->id,
            'subjects' => [$this->maths->id => 'Excellent effort'],
            'class_teacher_comment' => 'Should be ignored',
        ])->assertRedirect();

        $card = ReportCard::where('student_id', $this->enrollment->student_id)->firstOrFail();
        $this->assertNull($card->class_teacher_comment);
        $this->assertSame('Excellent effort', $card->comments()->first()->comment);

        $this->get(route('teacher.reports.show', ['student' => $this->enrollment->student_id, 'term_id' => $this->term->id]))
            ->assertOk()
            ->assertSee('Excellent effort')
            ->assertDontSee('name="class_teacher_comment"', false);

        $this->act($this->classTeacherUser);
        $this->put(route('teacher.reports.update', $this->enrollment->student_id), [
            'term_id' => $this->term->id,
            'class_teacher_comment' => 'A pleasant term',
        ])->assertRedirect();

        $this->act($this->admin);
        $this->get($this->showUrl())
            ->assertOk()
            ->assertSee('Excellent effort')
            ->assertSee('A pleasant term');

        [$outsider] = $this->makeTeacher('Unassigned Teacher');
        $this->act($outsider);
        $this->get(route('teacher.reports.show', ['student' => $this->enrollment->student_id, 'term_id' => $this->term->id]))
            ->assertForbidden();
    }

    public function test_publish_keeps_a_reprint_of_that_version(): void
    {
        $this->makeScheme(GradingScheme::KIND_MARKS, true);
        $this->approveRegister([
            $this->enrollment->id => ['entry' => 'mark', 'score' => 86],
        ]);

        $this->act($this->teacherUser);
        $this->put(route('teacher.reports.update', $this->enrollment->student_id), [
            'term_id' => $this->term->id,
            'subjects' => [$this->maths->id => 'Kept remark'],
        ])->assertRedirect();

        $this->act($this->admin);
        $this->from($this->showUrl())
            ->post(route('reports.publish', $this->enrollment->student_id), ['term_id' => $this->term->id])
            ->assertRedirect($this->showUrl())
            ->assertSessionHas('success');

        $version = ReportCardVersion::firstOrFail();
        $this->assertSame(1, $version->version);
        $this->assertSame('Kept remark', $version->snapshot['subjects'][0]['comment']);
        $this->assertSame('Published', $version->snapshot['status']);

        $this->put(route('reports.update', $this->enrollment->student_id), [
            'term_id' => $this->term->id,
            'subjects' => [$this->maths->id => 'Changed remark'],
        ])->assertRedirect();

        $version->refresh();
        $this->assertSame('Kept remark', $version->snapshot['subjects'][0]['comment']);

        $html = view('academic.reports.pdf', ['documents' => [$version->snapshot]])->render();
        $this->assertStringContainsString('Kept remark', $html);
        $this->assertStringNotContainsString('Changed remark', $html);

        $reprint = $this->get(route('reports.version', [
            'student' => $this->enrollment->student_id,
            'version' => 1,
            'term_id' => $this->term->id,
        ]));
        $reprint->assertOk();
        $this->assertStringContainsString('pdf', (string) $reprint->headers->get('content-type'));

        $this->get($this->showUrl())->assertOk()->assertSee('Changed remark');
    }

    public function test_fee_policy_can_warn_or_block_publish_and_download(): void
    {
        $this->makeScheme(GradingScheme::KIND_MARKS, true);
        $this->approveRegister([
            $this->enrollment->id => ['entry' => 'mark', 'score' => 86],
        ]);
        $this->invoice(1500);

        $this->act($this->admin);
        $this->saveSettings(['fee_policy' => 'block_publish']);
        $this->from($this->showUrl())
            ->post(route('reports.publish', $this->enrollment->student_id), ['term_id' => $this->term->id])
            ->assertRedirect($this->showUrl())
            ->assertSessionHasErrors('publish');
        $this->assertStringContainsString('Amina Wanjiku', session('errors')->first('publish'));
        $this->assertStringContainsString('1,500.00', session('errors')->first('publish'));
        $this->assertDatabaseMissing('report_cards', [
            'student_id' => $this->enrollment->student_id,
            'status' => ReportCard::STATUS_PUBLISHED,
        ]);

        $this->saveSettings(['fee_policy' => 'block_download']);
        $this->from($this->showUrl())
            ->get(route('reports.pdf', ['student' => $this->enrollment->student_id, 'term_id' => $this->term->id]))
            ->assertRedirect()
            ->assertSessionHasErrors('download');

        $this->saveSettings(['fee_policy' => 'warn']);
        $this->get($this->showUrl())
            ->assertOk()
            ->assertSee('Outstanding fee balance of KSh 1,500.00');
        $this->from($this->showUrl())
            ->post(route('reports.publish', $this->enrollment->student_id), ['term_id' => $this->term->id])
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->get(route('reports.pdf', ['student' => $this->enrollment->student_id, 'term_id' => $this->term->id]))
            ->assertOk();
    }

    public function test_publish_requires_approved_marks(): void
    {
        $this->act($this->admin);
        $this->from($this->showUrl())
            ->post(route('reports.publish', $this->enrollment->student_id), ['term_id' => $this->term->id])
            ->assertRedirect()
            ->assertSessionHasErrors('publish');
        $this->assertStringContainsString('Approve marks before publishing', session('errors')->first('publish'));
    }

    public function test_accountant_and_another_school_cannot_open_the_report(): void
    {
        $accountant = $this->makeUser('accountant', false);
        $this->act($accountant);
        $this->get(route('reports.index'))->assertForbidden();
        $this->get(route('report-settings.edit'))->assertForbidden();

        $other = Schools::create([
            'school_name' => 'Other School '.uniqid(),
            'email' => 'other-'.uniqid().'@example.com',
            'phone' => '0700111222',
            'address' => 'Mombasa',
            'subscription_status' => 'active',
        ]);
        $student = Student::create([
            'school_id' => $other->id,
            'full_name' => 'Other Learner',
            'phone' => '0711'.random_int(100000, 999999),
            'admission' => 'OTH-'.uniqid(),
            'gender' => 'male',
        ]);

        $this->act($this->admin);
        $this->get(route('reports.show', ['student' => $student->id, 'term_id' => $this->term->id]))
            ->assertNotFound();
    }

    public function test_position_column_follows_the_ranking_tick(): void
    {
        $scheme = $this->makeScheme(GradingScheme::KIND_CBC, true, false);
        $this->exam->update(['grading_scheme_id' => $scheme->id]);
        $this->approveRegister([
            $this->enrollment->id => ['entry' => 'mark', 'score' => 86],
        ]);

        $this->act($this->admin);
        $hidden = app(ReportCardService::class)->document($this->enrollment->student, $this->term);
        $this->assertFalse($hidden['show_positions']);
        $this->assertNull($hidden['subjects'][0]['position']);
        $this->assertSame('Level', $hidden['grade_heading']);
        $this->get($this->showUrl())->assertOk()->assertDontSee('Position');

        $this->put(route('grading-schemes.update', $scheme), [
            'name' => $scheme->name,
            'kind' => GradingScheme::KIND_CBC,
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

        $shown = app(ReportCardService::class)->document($this->enrollment->student, $this->term->fresh());
        $this->assertTrue($shown['show_positions']);
        $this->assertSame(1, $shown['subjects'][0]['position']);
        $this->assertSame('EE', $shown['subjects'][0]['grade']);
    }

    public function test_class_publish_names_learners_blocked_by_fees(): void
    {
        $second = $this->enroll('Brian Otieno');
        $this->makeScheme(GradingScheme::KIND_MARKS, true);
        $this->approveRegister([
            $this->enrollment->id => ['entry' => 'mark', 'score' => 86],
            $second->id => ['entry' => 'mark', 'score' => 70],
        ]);
        $this->invoice(800);

        $this->act($this->admin);
        $this->saveSettings(['fee_policy' => 'block_publish']);
        $this->from(route('reports.index', ['term_id' => $this->term->id, 'class_id' => $this->class->id]))
            ->post(route('reports.class-publish', ['class' => $this->class->id, 'term_id' => $this->term->id]), [
                'term_id' => $this->term->id,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertStringContainsString('Amina Wanjiku', session('error'));
        $this->assertSame(ReportCard::STATUS_PUBLISHED, ReportCard::where('student_id', $second->student_id)->value('status'));
        $this->assertSame(ReportCard::STATUS_DRAFT, ReportCard::where('student_id', $this->enrollment->student_id)->value('status'));

        $this->saveSettings(['fee_policy' => 'block_download']);
        $this->from(route('reports.index', ['term_id' => $this->term->id, 'class_id' => $this->class->id]))
            ->get(route('reports.class-pdf', ['class' => $this->class->id, 'term_id' => $this->term->id]))
            ->assertRedirect()
            ->assertSessionHasErrors('download');
        $this->assertStringContainsString('Amina Wanjiku', session('errors')->first('download'));
    }

    private function showUrl(): string
    {
        return route('reports.show', ['student' => $this->enrollment->student_id, 'term_id' => $this->term->id]);
    }

    private function saveSettings(array $overrides = []): void
    {
        $this->put(route('report-settings.update'), array_merge([
            'presentation' => 'cbc',
            'fee_policy' => 'off',
            'class_teacher_label' => 'Class teacher',
            'headteacher_label' => 'Headteacher',
            'show_scores' => '1',
            'show_grades' => '1',
            'show_positions' => '1',
            'show_comments' => '1',
            'show_attendance' => '1',
        ], $overrides))->assertRedirect(route('report-settings.edit'));
    }

    private function invoice(float $balance): void
    {
        $invoice = Invoice::where('enrollment_id', $this->enrollment->id)->firstOrFail();
        $invoice->update([
            'total_amount' => $balance,
            'amount_paid' => 0,
            'balance' => $balance,
            'status' => Invoice::STATUS_UNPAID,
        ]);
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

    private function approveRegister(array $entries): ExamMarkSheet
    {
        $this->act($this->teacherUser);
        $this->get(route('teacher.marks.show', [
            'exam' => $this->exam,
            'class' => $this->class,
            'subject' => $this->maths,
        ]))->assertOk();

        $sheet = ExamMarkSheet::where('exam_id', $this->exam->id)->where('subject_id', $this->maths->id)->firstOrFail();
        $this->post(route('teacher.marks.submit', $sheet), ['entries' => $entries])->assertRedirect();

        $this->act($this->classTeacherUser);
        $this->post(route('teacher.marks.review', $sheet))->assertRedirect();

        $this->act($this->authority);
        $this->post(route('exams.marks.approve', [$this->exam, $sheet]))->assertRedirect();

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
