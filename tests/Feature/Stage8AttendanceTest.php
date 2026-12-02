<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\AttendanceRegister;
use App\Models\Classes;
use App\Models\ClassTeacher;
use App\Models\Schools;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Teacher;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class Stage8AttendanceTest extends TestCase
{
    use DatabaseTransactions;

    private Schools $school;
    private User $admin;
    private User $classTeacherUser;
    private AcademicYear $year;
    private Term $term;
    private Classes $class;
    private StudentEnrollment $enrollment;
    private StudentEnrollment $second;

    protected function setUp(): void
    {
        parent::setUp();

        $this->school = Schools::create([
            'school_name' => 'Stage8 School '.uniqid(),
            'email' => 'stage8-'.uniqid().'@example.com',
            'phone' => '0700555666',
            'address' => 'Nairobi',
            'subscription_status' => 'active',
        ]);

        $this->admin = $this->makeUser('admin');

        $this->year = AcademicYear::create([
            'school_id' => $this->school->id,
            'name' => '2026-S8-'.uniqid(),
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

        [$this->classTeacherUser] = $this->makeTeacher('Class Teacher');
        ClassTeacher::create([
            'school_id' => $this->school->id,
            'academic_year_id' => $this->year->id,
            'class_id' => $this->class->id,
            'teacher_id' => Teacher::where('user_id', $this->classTeacherUser->id)->first()->id,
        ]);

        $this->enrollment = $this->enroll('Amina Wanjiku');
        $this->second = $this->enroll('Brian Otieno');
    }

    public function test_class_teacher_register_appears_on_the_report_card(): void
    {
        $days = $this->schoolDays(4);

        $this->act($this->classTeacherUser);
        $this->get(route('teacher.attendance.index', [
            'term_id' => $this->term->id,
            'class_id' => $this->class->id,
            'date' => $days[0],
        ]))->assertOk()->assertSee('Amina Wanjiku')->assertSee('Attendance');

        $this->mark($days[0], [
            $this->enrollment->student_id => 'present',
            $this->second->student_id => 'present',
        ]);
        $this->mark($days[1], [
            $this->enrollment->student_id => 'absent',
            $this->second->student_id => 'present',
        ]);
        $this->mark($days[2], [
            $this->enrollment->student_id => 'late',
            $this->second->student_id => 'present',
        ]);
        $this->mark($days[3], [
            $this->enrollment->student_id => 'excused',
            $this->second->student_id => 'absent',
        ]);

        $this->assertSame(4, AttendanceRegister::where('class_id', $this->class->id)->count());

        $this->mark($days[1], [
            $this->enrollment->student_id => 'absent',
            $this->second->student_id => 'present',
        ]);
        $this->assertSame(4, AttendanceRegister::where('class_id', $this->class->id)->count());

        $this->act($this->admin);
        $this->get($this->showUrl())
            ->assertOk()
            ->assertSee('Attended 3 of 4 (75%). Absent 1, late 1, excused 1.');
    }

    public function test_required_days_and_the_late_rule_change_the_total(): void
    {
        $days = $this->schoolDays(4);
        $this->act($this->classTeacherUser);
        $this->mark($days[0], [
            $this->enrollment->student_id => 'present',
            $this->second->student_id => 'present',
        ]);
        $this->mark($days[1], [
            $this->enrollment->student_id => 'absent',
            $this->second->student_id => 'present',
        ]);
        $this->mark($days[2], [
            $this->enrollment->student_id => 'late',
            $this->second->student_id => 'present',
        ]);
        $this->mark($days[3], [
            $this->enrollment->student_id => 'excused',
            $this->second->student_id => 'present',
        ]);

        $this->act($this->admin);
        $this->put(route('attendance-settings.update'), [
            'sessions_text' => "Morning\nAfternoon",
            'school_days' => [1, 2, 3, 4, 5],
            'required_days' => 10,
            'late_counts_as' => 'absent',
        ])->assertRedirect(route('attendance-settings.edit'));

        $this->get(route('attendance-settings.edit'))
            ->assertOk()
            ->assertSee('Afternoon')
            ->assertSee('Late counts as absent');

        $this->get($this->showUrl())
            ->assertOk()
            ->assertSee('Attended 2 of 20 (10%). Absent 2, late 1, excused 1.');
    }

    public function test_register_rejects_a_closed_day_and_a_missing_learner(): void
    {
        $days = $this->schoolDays(1);
        $sunday = Carbon::parse($days[0])->next(Carbon::SUNDAY)->toDateString();

        $this->act($this->classTeacherUser);
        $this->from(route('teacher.attendance.index', ['term_id' => $this->term->id, 'class_id' => $this->class->id]))
            ->post(route('teacher.attendance.store'), [
                'term_id' => $this->term->id,
                'class_id' => $this->class->id,
                'register_date' => $sunday,
                'session' => 'Morning',
                'marks' => [
                    $this->enrollment->student_id => 'present',
                    $this->second->student_id => 'present',
                ],
            ])->assertRedirect()->assertSessionHasErrors('register_date');

        $this->post(route('teacher.attendance.store'), [
            'term_id' => $this->term->id,
            'class_id' => $this->class->id,
            'register_date' => '2026-09-01',
            'session' => 'Morning',
            'marks' => [
                $this->enrollment->student_id => 'present',
                $this->second->student_id => 'present',
            ],
        ])->assertSessionHasErrors('register_date');

        $this->post(route('teacher.attendance.store'), [
            'term_id' => $this->term->id,
            'class_id' => $this->class->id,
            'register_date' => $days[0],
            'session' => 'Night',
            'marks' => [
                $this->enrollment->student_id => 'present',
                $this->second->student_id => 'present',
            ],
        ])->assertSessionHasErrors('session');

        $this->post(route('teacher.attendance.store'), [
            'term_id' => $this->term->id,
            'class_id' => $this->class->id,
            'register_date' => $days[0],
            'session' => 'Morning',
            'marks' => [
                $this->enrollment->student_id => 'present',
            ],
        ])->assertSessionHasErrors('marks');
    }

    public function test_unassigned_teacher_accountant_and_other_school_are_blocked(): void
    {
        [$outsider] = $this->makeTeacher('Unassigned');
        $this->act($outsider);
        $this->get(route('teacher.attendance.index', [
            'term_id' => $this->term->id,
            'class_id' => $this->class->id,
        ]))->assertForbidden();

        $accountant = $this->makeUser('accountant');
        $this->act($accountant);
        $this->get(route('attendance.index'))->assertForbidden();
        $this->get(route('attendance-settings.edit'))->assertForbidden();

        $other = Schools::create([
            'school_name' => 'Other School '.uniqid(),
            'email' => 'other-'.uniqid().'@example.com',
            'phone' => '0700111222',
            'address' => 'Mombasa',
            'subscription_status' => 'active',
        ]);
        $otherClass = Classes::create([
            'school_id' => $other->id,
            'name' => 'Other Class',
            'order' => random_int(1000, 9000),
        ]);

        $this->act($this->admin);
        $this->get(route('attendance.index', [
            'term_id' => $this->term->id,
            'class_id' => $otherClass->id,
        ]))->assertForbidden();
    }

    private function showUrl(): string
    {
        return route('reports.show', ['student' => $this->enrollment->student_id, 'term_id' => $this->term->id]);
    }

    /** @param  array<int, string>  $marks */
    private function mark(string $date, array $marks): void
    {
        $this->post(route('teacher.attendance.store'), [
            'term_id' => $this->term->id,
            'class_id' => $this->class->id,
            'register_date' => $date,
            'session' => 'Morning',
            'marks' => $marks,
        ])->assertRedirect();
    }

    /** @return array<int, string> */
    private function schoolDays(int $count): array
    {
        $days = [];
        $day = Carbon::parse('2026-06-01');

        while (count($days) < $count) {
            if ($day->dayOfWeekIso <= 5 && $day->betweenIncluded(
                Carbon::parse('2026-05-01'),
                Carbon::parse('2026-08-01')
            )) {
                $days[] = $day->toDateString();
            }
            $day->addDay();
        }

        return $days;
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

    private function makeUser(string $role): User
    {
        $user = User::create([
            'admin_name' => $role,
            'email' => $role.'-'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => $role,
            'school_id' => $this->school->id,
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
