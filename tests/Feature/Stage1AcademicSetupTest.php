<?php

namespace Tests\Feature;

use App\Models\AcademicCalendar;
use App\Models\AcademicYear;
use App\Models\Schools;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Stage1AcademicSetupTest extends TestCase
{
    use DatabaseTransactions;

    private function makeSchool(): Schools
    {
        return Schools::create([
            'school_name' => 'Stage1 School '.uniqid(),
            'email' => 'stage1-'.uniqid().'@example.com',
            'phone' => '0700111222',
            'address' => 'Nairobi',
            'subscription_status' => 'active',
        ]);
    }

    private function actingAdmin(Schools $school): User
    {
        $admin = User::create([
            'admin_name' => 'Admin',
            'email' => 'admin-'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => 'admin',
            'school_id' => $school->id,
        ]);
        $admin->forceFill(['two_factor_enabled' => true])->save();

        $this->actingAs($admin->fresh());
        $this->withSession(['two_factor_passed' => true]);

        return $admin->fresh();
    }

    public function test_admin_can_activate_and_close_academic_year(): void
    {
        $school = $this->makeSchool();
        $this->actingAdmin($school);

        $year = AcademicYear::create([
            'school_id' => $school->id,
            'name' => '2026',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'is_current' => false,
            'status' => AcademicYear::STATUS_PLANNED,
        ]);

        $this->post(route('academic-years.activate', $year))
            ->assertRedirect(route('academic-years.index'));

        $year->refresh();
        $this->assertTrue($year->is_current);
        $this->assertSame(AcademicYear::STATUS_ACTIVE, $year->status);

        $this->post(route('academic-years.close', $year))
            ->assertRedirect(route('academic-years.index'));

        $year->refresh();
        $this->assertFalse($year->is_current);
        $this->assertSame(AcademicYear::STATUS_CLOSED, $year->status);
    }

    public function test_term_dates_must_fall_within_academic_year(): void
    {
        $school = $this->makeSchool();
        $this->actingAdmin($school);

        $year = AcademicYear::create([
            'school_id' => $school->id,
            'name' => '2026-Y',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'is_current' => true,
            'status' => AcademicYear::STATUS_ACTIVE,
        ]);

        $this->post(route('insertterm'), [
            'name' => 'Term 1',
            'academic_year_id' => $year->id,
            'term_number' => 1,
            'start_date' => '2025-12-01',
            'end_date' => '2026-03-31',
        ])->assertSessionHasErrors('start_date');
    }

    public function test_activating_term_makes_it_the_only_active_term(): void
    {
        $school = $this->makeSchool();
        $this->actingAdmin($school);

        $year = AcademicYear::create([
            'school_id' => $school->id,
            'name' => '2027',
            'start_date' => '2027-01-01',
            'end_date' => '2027-12-31',
            'is_current' => true,
            'status' => AcademicYear::STATUS_ACTIVE,
        ]);

        $term1 = Term::create([
            'school_id' => $school->id,
            'name' => 'Term 1',
            'academic_year_id' => $year->id,
            'term_number' => 1,
            'start_date' => '2027-01-01',
            'end_date' => '2027-04-30',
            'active' => true,
        ]);

        $term2 = Term::create([
            'school_id' => $school->id,
            'name' => 'Term 2',
            'academic_year_id' => $year->id,
            'term_number' => 2,
            'start_date' => '2027-05-01',
            'end_date' => '2027-08-31',
            'active' => false,
        ]);

        $this->post(route('terms.activate', $term2->id))
            ->assertRedirect(route('termlist'));

        $this->assertFalse((bool) $term1->fresh()->active);
        $this->assertTrue((bool) $term2->fresh()->active);
    }

    public function test_admin_can_save_term_academic_calendar(): void
    {
        $school = $this->makeSchool();
        $this->actingAdmin($school);

        $year = AcademicYear::create([
            'school_id' => $school->id,
            'name' => '2028',
            'start_date' => '2028-01-01',
            'end_date' => '2028-12-31',
            'is_current' => true,
            'status' => AcademicYear::STATUS_ACTIVE,
        ]);

        $term = Term::create([
            'school_id' => $school->id,
            'name' => 'Term 1',
            'academic_year_id' => $year->id,
            'term_number' => 1,
            'start_date' => '2028-01-10',
            'end_date' => '2028-04-10',
            'active' => true,
        ]);

        $this->put(route('academic.calendar.update', $term), [
            'opening_date' => '2028-01-10',
            'closing_date' => '2028-04-10',
            'report_card_deadline' => '2028-04-05',
            'next_term_opening_date' => '2028-05-05',
            'notes' => 'CBC term calendar',
        ])->assertRedirect();

        $this->assertDatabaseHas('academic_calendars', [
            'term_id' => $term->id,
            'school_id' => $school->id,
            'notes' => 'CBC term calendar',
        ]);

        $this->assertNotNull(AcademicCalendar::where('term_id', $term->id)->first());
    }

    public function test_academic_setup_hub_loads_for_admin(): void
    {
        $school = $this->makeSchool();
        $this->actingAdmin($school);

        $this->get(route('academic.setup'))
            ->assertOk()
            ->assertSee('Academic Calendar');
    }
}
