<?php

namespace Tests\Feature;

use App\Models\Schools;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Stage0AcademicPortalsTest extends TestCase
{
    use DatabaseTransactions;

    private function makeSchool(): Schools
    {
        return Schools::create([
            'school_name' => 'Stage0 Test School '.uniqid(),
            'email' => 'stage0-'.uniqid().'@example.com',
            'phone' => '0700000000',
            'address' => 'Nairobi',
            'subscription_status' => 'active',
        ]);
    }

    private function makeUser(Schools $school, string $role, array $extra = []): User
    {
        $user = User::create([
            'admin_name' => ucfirst($role).' User',
            'email' => $role.'-'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => $role,
            'school_id' => $school->id,
        ]);

        if (! empty($extra)) {
            $user->forceFill($extra)->save();
        }

        return $user->fresh();
    }

    public function test_teacher_can_access_teachers_portal_dashboard(): void
    {
        $school = $this->makeSchool();
        $user = $this->makeUser($school, 'teacher');

        Teacher::withoutGlobalScopes()->create([
            'school_id' => $school->id,
            'user_id' => $user->id,
            'full_name' => 'Jane Teacher',
            'email' => $user->email,
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('Teachers Portal', false);
    }

    public function test_teacher_cannot_access_finance_dashboard(): void
    {
        $school = $this->makeSchool();
        $user = $this->makeUser($school, 'teacher');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_access_teacher_management(): void
    {
        $school = $this->makeSchool();
        $admin = $this->makeUser($school, 'admin', [
            'two_factor_enabled' => true,
        ]);

        $this->actingAs($admin)
            ->withSession(['two_factor_passed' => true])
            ->get(route('teachers.index'))
            ->assertOk()
            ->assertSee('Teacher Management');
    }

    public function test_accountant_cannot_access_teacher_management(): void
    {
        $school = $this->makeSchool();
        $accountant = $this->makeUser($school, 'accountant', [
            'two_factor_enabled' => true,
        ]);

        $this->actingAs($accountant)
            ->withSession(['two_factor_passed' => true])
            ->get(route('teachers.index'))
            ->assertForbidden();
    }

    public function test_admin_can_open_academic_setup_hub(): void
    {
        $school = $this->makeSchool();
        $admin = $this->makeUser($school, 'admin', [
            'two_factor_enabled' => true,
        ]);

        $this->actingAs($admin)
            ->withSession(['two_factor_passed' => true])
            ->get(route('academic.setup'))
            ->assertOk()
            ->assertSee('Academic Setup');
    }
}
