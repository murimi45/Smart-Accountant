<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\AssessmentType;
use App\Models\Classes;
use App\Models\ClassSubject;
use App\Models\Exam;
use App\Models\ExamClass;
use App\Models\ExamSubject;
use App\Models\Schools;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSubjectAssignment;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class Stage3ExaminationConfigTest extends TestCase
{
    use DatabaseTransactions;

    private Schools $school;
    private User $admin;          // plain admin: no academic authority
    private User $authority;      // admin flagged with can_publish_reports
    private AcademicYear $year;
    private Term $term;
    private Classes $class;
    private Subject $maths;
    private Subject $science;
    private AssessmentType $type;

    protected function setUp(): void
    {
        parent::setUp();

        $this->school = Schools::create([
            'school_name' => 'Stage3 School '.uniqid(),
            'email' => 'stage3-'.uniqid().'@example.com',
            'phone' => '0700555666',
            'address' => 'Nairobi',
            'subscription_status' => 'active',
        ]);

        $this->admin = $this->makeAdmin(false);
        $this->authority = $this->makeAdmin(true);

        $this->actingAs($this->admin);
        $this->withSession(['two_factor_passed' => true]);

        $this->year = AcademicYear::create([
            'school_id' => $this->school->id,
            'name' => '2026-S3-'.uniqid(),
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
            'name' => 'Grade 6',
            'order' => 6,
        ]);

        $this->maths = $this->makeSubject('Mathematics', 100);
        $this->science = $this->makeSubject('Science', 50);

        // Only Mathematics is allocated to Grade 6.
        ClassSubject::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->maths->id,
            'is_compulsory' => true,
        ]);

        $this->type = AssessmentType::create([
            'school_id' => $this->school->id,
            'name' => 'End Term',
            'category' => 'exam',
            'status' => 'active',
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    // ── Helpers ─────────────────────────────────────────────────

    private function makeAdmin(bool $authority): User
    {
        $user = User::create([
            'admin_name' => $authority ? 'Head Admin' : 'Plain Admin',
            'email' => 'admin-'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => 'admin',
            'school_id' => $this->school->id,
            'can_publish_reports' => $authority,
        ]);
        $user->forceFill(['two_factor_enabled' => true])->save();

        return $user->fresh();
    }

    private function makeSubject(string $name, int $max): Subject
    {
        return Subject::create([
            'school_id' => $this->school->id,
            'name' => $name,
            'is_compulsory' => true,
            'max_marks' => $max,
            'status' => 'active',
        ]);
    }

    private function actAs(User $user): void
    {
        $this->actingAs($user);
        $this->withSession(['two_factor_passed' => true]);
    }

    private function makeExam(array $overrides = []): Exam
    {
        return Exam::create($overrides + [
            'school_id' => $this->school->id,
            'assessment_type_id' => $this->type->id,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
            'name' => 'Exam '.uniqid(),
            'status' => Exam::STATUS_DRAFT,
            'marks_open_date' => '2026-06-01',
            'marks_close_date' => '2026-06-10',
        ]);
    }

    private function configure(Exam $exam, ?int $override = null): void
    {
        ExamClass::create(['school_id' => $this->school->id, 'exam_id' => $exam->id, 'class_id' => $this->class->id]);
        ExamSubject::create([
            'school_id' => $this->school->id,
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->maths->id,
            'max_marks' => $override,
        ]);
    }

    // ── Assessment types ────────────────────────────────────────

    public function test_admin_can_create_assessment_type_and_seed_suggestions(): void
    {
        $this->post(route('assessment-types.store'), [
            'name' => 'Practical Skills',
            'category' => 'practical',
            'status' => 'active',
        ])->assertRedirect(route('assessment-types.index'));

        $this->assertDatabaseHas('assessment_types', [
            'school_id' => $this->school->id,
            'name' => 'Practical Skills',
            'category' => 'practical',
        ]);

        $this->post(route('assessment-types.defaults'))->assertRedirect();
        $this->assertDatabaseHas('assessment_types', ['school_id' => $this->school->id, 'name' => 'CBC Assessment']);
        // Existing "End Term" is not duplicated.
        $this->assertSame(1, AssessmentType::where('name', 'End Term')->count());
    }

    public function test_assessment_type_in_use_cannot_be_deleted(): void
    {
        $this->makeExam();

        $this->from(route('assessment-types.index'))
            ->delete(route('assessment-types.destroy', $this->type))
            ->assertSessionHasErrors('assessment_type');

        $this->assertNotNull(AssessmentType::find($this->type->id));
    }

    // ── Exam creation ───────────────────────────────────────────

    public function test_admin_can_create_draft_exam_with_optional_weight(): void
    {
        $this->post(route('exams.store'), [
            'name' => 'Opener 2026',
            'assessment_type_id' => $this->type->id,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
            'marks_open_date' => '2026-05-10',
            'marks_close_date' => '2026-05-17',
            'weight' => '30',
        ])->assertRedirect();

        $this->post(route('exams.store'), [
            'name' => 'Midterm 2026',
            'assessment_type_id' => $this->type->id,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
            'weight' => '20',
        ])->assertRedirect();

        // No weight at all is fine too: CBC-style, reported separately.
        $this->post(route('exams.store'), [
            'name' => 'CBC Check 2026',
            'assessment_type_id' => $this->type->id,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('exams', ['name' => 'Opener 2026', 'status' => 'draft', 'weight' => '30.00']);
        $this->assertDatabaseHas('exams', ['name' => 'Midterm 2026', 'weight' => '20.00']);
        $this->assertDatabaseHas('exams', ['name' => 'CBC Check 2026', 'weight' => null]);
        // 30 + 20 = 50 and nothing complained: totals are never forced to 100.
    }

    public function test_exam_term_must_belong_to_chosen_year(): void
    {
        $otherYear = AcademicYear::create([
            'school_id' => $this->school->id,
            'name' => '2027-S3-'.uniqid(),
            'start_date' => '2027-01-01',
            'end_date' => '2027-12-31',
            'is_current' => false,
            'status' => AcademicYear::STATUS_PLANNED,
        ]);

        $this->from(route('exams.create'))
            ->post(route('exams.store'), [
                'name' => 'Mismatch',
                'assessment_type_id' => $this->type->id,
                'academic_year_id' => $otherYear->id,
                'term_id' => $this->term->id,
            ])
            ->assertSessionHasErrors('term_id');
    }

    public function test_cannot_create_exam_in_closed_academic_year(): void
    {
        $closed = AcademicYear::create([
            'school_id' => $this->school->id,
            'name' => '2025-S3-'.uniqid(),
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_current' => false,
            'status' => AcademicYear::STATUS_CLOSED,
        ]);
        $closedTerm = Term::create([
            'school_id' => $this->school->id,
            'name' => 'Term 1',
            'academic_year_id' => $closed->id,
            'term_number' => 1,
            'start_date' => '2025-01-10',
            'end_date' => '2025-04-01',
        ]);

        $this->from(route('exams.create'))
            ->post(route('exams.store'), [
                'name' => 'Too late',
                'assessment_type_id' => $this->type->id,
                'academic_year_id' => $closed->id,
                'term_id' => $closedTerm->id,
            ])
            ->assertSessionHasErrors('academic_year_id');

        $this->assertDatabaseMissing('exams', ['name' => 'Too late']);
    }

    // ── Configuration (classes + learning areas) ────────────────

    public function test_configuration_saves_classes_and_allocated_subjects(): void
    {
        $exam = $this->makeExam();

        $this->put(route('exams.configuration.update', $exam), [
            'classes' => [$this->class->id],
            'subjects' => [$this->class->id => [$this->maths->id]],
            'max_marks' => [$this->class->id => [$this->maths->id => 80]],
        ])->assertRedirect(route('exams.show', $exam));

        $this->assertDatabaseHas('exam_classes', ['exam_id' => $exam->id, 'class_id' => $this->class->id, 'stream_id' => null]);
        $this->assertDatabaseHas('exam_subjects', [
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->maths->id,
            'max_marks' => '80.00',
        ]);
    }

    public function test_configuration_rejects_unallocated_learning_area(): void
    {
        $exam = $this->makeExam();

        $this->from(route('exams.show', $exam))
            ->put(route('exams.configuration.update', $exam), [
                'classes' => [$this->class->id],
                // Science is NOT allocated to Grade 6
                'subjects' => [$this->class->id => [$this->maths->id, $this->science->id]],
            ])
            ->assertSessionHasErrors('subjects');

        $this->assertDatabaseMissing('exam_subjects', ['exam_id' => $exam->id]);
    }

    public function test_configuration_rejects_class_without_allocations(): void
    {
        $exam = $this->makeExam();
        $empty = Classes::create(['school_id' => $this->school->id, 'name' => 'Grade 9', 'order' => 9]);

        $this->from(route('exams.show', $exam))
            ->put(route('exams.configuration.update', $exam), [
                'classes' => [$empty->id],
                'subjects' => [$empty->id => [$this->maths->id]],
            ])
            ->assertSessionHasErrors('classes');
    }

    public function test_configuration_is_locked_once_exam_is_closed(): void
    {
        $exam = $this->makeExam(['status' => Exam::STATUS_CLOSED]);

        $this->from(route('exams.show', $exam))
            ->put(route('exams.configuration.update', $exam), [
                'classes' => [$this->class->id],
                'subjects' => [$this->class->id => [$this->maths->id]],
            ])
            ->assertSessionHasErrors('workflow');
    }

    // ── Workflow: open / close / publish ────────────────────────

    public function test_exam_cannot_open_without_classes_subjects_and_dates(): void
    {
        $empty = $this->makeExam();
        $this->from(route('exams.show', $empty))
            ->post(route('exams.open', $empty))
            ->assertSessionHasErrors('workflow');
        $this->assertSame('draft', $empty->fresh()->status);

        $noDates = $this->makeExam(['marks_open_date' => null, 'marks_close_date' => null]);
        $this->configure($noDates);
        $this->from(route('exams.show', $noDates))
            ->post(route('exams.open', $noDates))
            ->assertSessionHasErrors('workflow');
    }

    public function test_opening_freezes_max_marks_and_records_audit(): void
    {
        $exam = $this->makeExam();
        $this->configure($exam, null); // no override: should freeze the allocation default (100)

        $this->post(route('exams.open', $exam))->assertRedirect(route('exams.show', $exam));

        $exam->refresh();
        $this->assertSame('open', $exam->status);
        $this->assertEquals(100, (float) $exam->subjects()->first()->max_marks);

        // Later allocation changes do not move the goalposts.
        ClassSubject::where('class_id', $this->class->id)->update(['max_marks' => 40]);
        $this->assertEquals(100, $exam->subjects()->first()->effectiveMaxMarks());

        $this->assertDatabaseHas('exam_status_changes', [
            'exam_id' => $exam->id,
            'action' => 'opened',
            'user_id' => $this->admin->id,
        ]);
    }

    public function test_marks_window_is_strict(): void
    {
        $exam = $this->makeExam([
            'status' => Exam::STATUS_OPEN,
            'marks_open_date' => '2026-06-01',
            'marks_close_date' => '2026-06-10',
        ]);

        Carbon::setTestNow('2026-05-31 12:00:00');
        $this->assertFalse($exam->acceptsMarks(), 'Before the window opens');

        Carbon::setTestNow('2026-06-01 00:30:00');
        $this->assertTrue($exam->acceptsMarks(), 'Open date is inclusive');

        Carbon::setTestNow('2026-06-10 23:30:00');
        $this->assertTrue($exam->acceptsMarks(), 'Close date is inclusive');

        Carbon::setTestNow('2026-06-11 00:30:00');
        $this->assertFalse($exam->acceptsMarks(), 'After the window closes');
        $this->assertStringContainsString('window ended', $exam->effectiveState());
    }

    public function test_only_open_exam_inside_window_accepts_marks(): void
    {
        Carbon::setTestNow('2026-06-05 10:00:00');

        foreach ([Exam::STATUS_DRAFT, Exam::STATUS_CLOSED, Exam::STATUS_PUBLISHED] as $status) {
            $exam = $this->makeExam(['status' => $status]);
            $this->assertFalse($exam->acceptsMarks(), "{$status} must not accept marks");
        }

        $this->assertTrue($this->makeExam(['status' => Exam::STATUS_OPEN])->acceptsMarks());
    }

    public function test_exam_in_closed_year_never_accepts_marks(): void
    {
        Carbon::setTestNow('2026-06-05 10:00:00');
        $exam = $this->makeExam(['status' => Exam::STATUS_OPEN]);
        $this->assertTrue($exam->acceptsMarks());

        $this->year->close();

        $this->assertFalse($exam->fresh()->acceptsMarks());
    }

    public function test_plain_admin_can_open_and_close_but_not_publish(): void
    {
        $exam = $this->makeExam();
        $this->configure($exam);

        $this->post(route('exams.open', $exam))->assertRedirect();
        $this->post(route('exams.close', $exam))->assertRedirect();
        $this->assertSame('closed', $exam->fresh()->status);

        $this->from(route('exams.show', $exam))
            ->post(route('exams.publish', $exam))
            ->assertSessionHasErrors('authority');

        $this->assertSame('closed', $exam->fresh()->status);
    }

    public function test_authorised_user_can_publish_a_closed_exam(): void
    {
        $exam = $this->makeExam(['status' => Exam::STATUS_CLOSED]);

        $this->actAs($this->authority);
        $this->post(route('exams.publish', $exam))->assertRedirect(route('exams.show', $exam));

        $exam->refresh();
        $this->assertSame('published', $exam->status);
        $this->assertNotNull($exam->published_at);
        $this->assertDatabaseHas('exam_status_changes', [
            'exam_id' => $exam->id,
            'action' => 'published',
            'user_id' => $this->authority->id,
        ]);
    }

    public function test_exam_must_be_closed_before_publishing(): void
    {
        $exam = $this->makeExam(['status' => Exam::STATUS_OPEN]);

        $this->actAs($this->authority);
        $this->from(route('exams.show', $exam))
            ->post(route('exams.publish', $exam))
            ->assertSessionHasErrors('workflow');
    }

    public function test_headteacher_flag_also_grants_authority(): void
    {
        $head = $this->makeAdmin(false);
        $head->forceFill(['is_headteacher' => true])->save();

        $exam = $this->makeExam(['status' => Exam::STATUS_CLOSED]);

        $this->actAs($head->fresh());
        $this->post(route('exams.publish', $exam))->assertRedirect();
        $this->assertSame('published', $exam->fresh()->status);
    }

    // ── Reopen / unpublish / window override ────────────────────

    public function test_plain_admin_cannot_reopen_unpublish_or_change_window(): void
    {
        $closed = $this->makeExam(['status' => Exam::STATUS_CLOSED]);
        $published = $this->makeExam(['status' => Exam::STATUS_PUBLISHED]);
        $open = $this->makeExam(['status' => Exam::STATUS_OPEN]);

        $payload = ['reason' => 'Because', 'marks_close_date' => now()->addDays(5)->toDateString()];

        $this->from(route('exams.show', $closed))
            ->post(route('exams.reopen', $closed), $payload)
            ->assertSessionHasErrors('authority');

        $this->from(route('exams.show', $published))
            ->post(route('exams.unpublish', $published), ['reason' => 'Because'])
            ->assertSessionHasErrors('authority');

        $this->from(route('exams.show', $open))
            ->post(route('exams.window', $open), $payload)
            ->assertSessionHasErrors('authority');

        $this->assertSame('closed', $closed->fresh()->status);
        $this->assertSame('published', $published->fresh()->status);
        $this->assertSame('2026-06-10', $open->fresh()->marks_close_date->toDateString());
    }

    public function test_reopen_needs_a_reason_and_is_audited(): void
    {
        $exam = $this->makeExam(['status' => Exam::STATUS_CLOSED]);
        $newClose = now()->addDays(5)->toDateString();

        $this->actAs($this->authority);

        $this->from(route('exams.show', $exam))
            ->post(route('exams.reopen', $exam), ['marks_close_date' => $newClose])
            ->assertSessionHasErrors('reason');
        $this->assertSame('closed', $exam->fresh()->status);

        $this->post(route('exams.reopen', $exam), [
            'reason' => 'Mathematics teacher was away',
            'marks_open_date' => now()->toDateString(),
            'marks_close_date' => $newClose,
        ])->assertRedirect(route('exams.show', $exam));

        $exam->refresh();
        $this->assertSame('open', $exam->status);
        $this->assertSame($newClose, $exam->marks_close_date->toDateString());

        $this->assertDatabaseHas('exam_status_changes', [
            'exam_id' => $exam->id,
            'action' => 'reopened',
            'from_status' => 'closed',
            'to_status' => 'open',
            'reason' => 'Mathematics teacher was away',
            'user_id' => $this->authority->id,
        ]);
    }

    public function test_reopen_with_a_past_close_date_is_rejected(): void
    {
        $exam = $this->makeExam(['status' => Exam::STATUS_CLOSED]);

        $this->actAs($this->authority);
        $this->from(route('exams.show', $exam))
            ->post(route('exams.reopen', $exam), [
                'reason' => 'Late marks',
                'marks_open_date' => '2020-01-01',
                'marks_close_date' => '2020-01-05',
            ])
            ->assertSessionHasErrors('marks_close_date');

        $this->assertSame('closed', $exam->fresh()->status);
    }

    public function test_authorised_user_can_extend_window_with_audit_record(): void
    {
        $exam = $this->makeExam([
            'status' => Exam::STATUS_OPEN,
            'marks_open_date' => '2026-01-15',
            'marks_close_date' => '2026-01-22',
        ]);

        $this->actAs($this->authority);

        $this->from(route('exams.show', $exam))
            ->post(route('exams.window', $exam), ['marks_close_date' => '2026-01-29'])
            ->assertSessionHasErrors('reason');

        $this->post(route('exams.window', $exam), [
            'marks_close_date' => '2026-01-29',
            'reason' => 'Teacher was away and did not submit Mathematics marks',
        ])->assertRedirect();

        $this->assertSame('2026-01-29', $exam->fresh()->marks_close_date->toDateString());
        $this->assertSame('open', $exam->fresh()->status);

        $this->assertDatabaseHas('exam_status_changes', [
            'exam_id' => $exam->id,
            'action' => 'window_changed',
            'old_close_date' => '2026-01-22',
            'new_close_date' => '2026-01-29',
            'reason' => 'Teacher was away and did not submit Mathematics marks',
        ]);
    }

    public function test_unpublish_returns_exam_to_closed_with_reason(): void
    {
        $exam = $this->makeExam(['status' => Exam::STATUS_PUBLISHED, 'published_at' => now()]);

        $this->actAs($this->authority);

        $this->from(route('exams.show', $exam))
            ->post(route('exams.unpublish', $exam), [])
            ->assertSessionHasErrors('reason');

        $this->post(route('exams.unpublish', $exam), ['reason' => 'Wrong marks released'])->assertRedirect();

        $exam->refresh();
        $this->assertSame('closed', $exam->status);
        $this->assertNull($exam->published_at);
        $this->assertDatabaseHas('exam_status_changes', [
            'exam_id' => $exam->id,
            'action' => 'unpublished',
            'reason' => 'Wrong marks released',
        ]);
    }

    public function test_published_exam_cannot_be_edited_or_deleted(): void
    {
        $exam = $this->makeExam(['status' => Exam::STATUS_PUBLISHED]);

        $this->put(route('exams.update', $exam), ['name' => 'Renamed'])
            ->assertSessionHasErrors('workflow');
        $this->assertNotSame('Renamed', $exam->fresh()->name);

        $this->delete(route('exams.destroy', $exam))->assertSessionHasErrors('workflow');
        $this->assertNotNull(Exam::find($exam->id));
    }

    public function test_only_draft_exam_can_be_deleted(): void
    {
        $draft = $this->makeExam();
        $this->delete(route('exams.destroy', $draft))->assertRedirect();
        $this->assertNull(Exam::find($draft->id));
    }

    public function test_open_exam_edit_cannot_change_window_dates(): void
    {
        $exam = $this->makeExam(['status' => Exam::STATUS_OPEN]);

        $this->put(route('exams.update', $exam), [
            'name' => 'Renamed open exam',
            'marks_close_date' => '2030-01-01',
            'weight' => '15',
        ])->assertRedirect();

        $exam->refresh();
        $this->assertSame('Renamed open exam', $exam->name);
        $this->assertSame('2026-06-10', $exam->marks_close_date->toDateString());
        $this->assertEquals(15, (float) $exam->weight);
    }

    // ── Pages & isolation ───────────────────────────────────────

    public function test_admin_pages_load(): void
    {
        $exam = $this->makeExam();
        $this->configure($exam);

        $this->get(route('exams.index'))->assertOk()->assertSee($exam->name);
        $this->get(route('exams.create'))->assertOk()->assertSee('Create Exam');
        $this->get(route('exams.show', $exam))->assertOk()->assertSee('Classes &amp; Learning Areas', false)->assertSee('Mathematics');
        $this->get(route('exams.edit', $exam))->assertOk()->assertSee('Edit Exam');
        $this->get(route('assessment-types.index'))->assertOk()->assertSee('End Term');
        $this->get(route('assessment-types.edit', $this->type))->assertOk()->assertSee('Edit Assessment Type');
    }

    public function test_exam_from_another_school_is_not_accessible(): void
    {
        $other = Schools::create([
            'school_name' => 'Other School '.uniqid(),
            'email' => 'other-'.uniqid().'@example.com',
            'phone' => '0700999000',
            'address' => 'Mombasa',
            'subscription_status' => 'active',
        ]);
        $foreign = Exam::withoutGlobalScopes()->create([
            'school_id' => $other->id,
            'assessment_type_id' => $this->type->id,
            'academic_year_id' => $this->year->id,
            'term_id' => $this->term->id,
            'name' => 'Foreign exam',
            'status' => 'open',
        ]);

        $this->get(route('exams.show', $foreign->id))->assertNotFound();
        $this->post(route('exams.close', $foreign->id))->assertNotFound();
    }

    public function test_teacher_cannot_reach_admin_exam_screens(): void
    {
        $teacherUser = User::create([
            'admin_name' => 'Teacher',
            'email' => 'teacher-'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => 'teacher',
            'school_id' => $this->school->id,
        ]);

        $this->actingAs($teacherUser)
            ->get(route('exams.index'))
            ->assertForbidden();
    }

    // ── Teacher portal ──────────────────────────────────────────

    public function test_teacher_sees_only_open_exams_for_own_assignments(): void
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

        TeacherSubjectAssignment::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'teacher_id' => $teacher->id,
            'subject_id' => $this->maths->id,
            'class_id' => $this->class->id,
        ]);

        // Applies to this teacher
        $visible = $this->makeExam(['name' => 'Visible Opener', 'status' => Exam::STATUS_OPEN]);
        $this->configure($visible, 90);

        // Draft: hidden from teachers
        $draft = $this->makeExam(['name' => 'Hidden Draft', 'status' => Exam::STATUS_DRAFT]);
        $this->configure($draft);

        // Open but for a class this teacher does not teach
        $otherClass = Classes::create(['school_id' => $this->school->id, 'name' => 'Grade 8', 'order' => 8]);
        ClassSubject::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'class_id' => $otherClass->id,
            'subject_id' => $this->maths->id,
        ]);
        $elsewhere = $this->makeExam(['name' => 'Elsewhere Exam', 'status' => Exam::STATUS_OPEN]);
        ExamClass::create(['school_id' => $this->school->id, 'exam_id' => $elsewhere->id, 'class_id' => $otherClass->id]);
        ExamSubject::create([
            'school_id' => $this->school->id,
            'exam_id' => $elsewhere->id,
            'class_id' => $otherClass->id,
            'subject_id' => $this->maths->id,
        ]);

        $this->actAs($teacherUser);
        $this->get(route('teacher.exams'))
            ->assertOk()
            ->assertSee('Visible Opener')
            ->assertSee('Grade 6')
            ->assertSee('Mathematics')
            ->assertSee('90')
            ->assertDontSee('Hidden Draft')
            ->assertDontSee('Elsewhere Exam');
    }
}
