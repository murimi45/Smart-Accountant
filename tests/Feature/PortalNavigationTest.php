<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\Support\TenantFixtureBuilder;
use Tests\TestCase;

class PortalNavigationTest extends TestCase
{
    use DatabaseTransactions;

    private array $fixtures;

    protected function setUp(): void
    {
        parent::setUp();

        $this->fixtures = TenantFixtureBuilder::createPair();

        foreach (['adminA', 'adminB', 'accountantA', 'accountantB'] as $key) {
            $this->fixtures[$key]->forceFill(['two_factor_enabled' => true])->save();
        }

        $this->withSession(['two_factor_passed' => true]);
    }

    public function test_admin_opens_users_academics_and_settings_from_the_short_menu(): void
    {
        $this->actingAs($this->fixtures['adminA'])
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Users')
            ->assertSee('Academics')
            ->assertSee('Settings')
            ->assertSee('Sign out')
            ->assertDontSee('Logout &amp; Login', false)
            ->assertDontSee('Transaction History');

        $this->get(route('academic.hub'))
            ->assertOk()
            ->assertSee('Report cards')
            ->assertSee('Attendance');

        $this->get(route('listStudents'))
            ->assertOk()
            ->assertSee('Teachers')
            ->assertSee('Accountants')
            ->assertSee('Enrolment &amp; promotion', false);

        $this->get(route('settings.index'))
            ->assertOk()
            ->assertSee('School')
            ->assertSee('Structure')
            ->assertDontSee('Change password');

        $this->get(route('account.edit'))
            ->assertOk()
            ->assertSee('Change password');
    }

    public function test_accountant_settings_are_the_books_setup_only(): void
    {
        $this->actingAs($this->fixtures['accountantA'])
            ->get(route('settings.index'))
            ->assertOk()
            ->assertSee('Chart of accounts')
            ->assertSee('Fee reminders')
            ->assertDontSee('Payment channels');

        $this->get(route('academic.hub'))->assertForbidden();
        $this->get(route('settings.school'))->assertForbidden();
    }

    public function test_teacher_menu_is_the_class_in_front_of_them(): void
    {
        $teacher = User::unguarded(fn () => User::create([
            'school_id' => $this->fixtures['schoolA']->id,
            'admin_name' => 'Class Teacher',
            'email' => 'class-teacher@probe.test',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'two_factor_enabled' => false,
        ]));

        $this->actingAs($teacher)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('My classes')
            ->assertSee('Sign out')
            ->assertDontSee('Finance')
            ->assertDontSee('Settings');

        $this->get(route('account.edit'))->assertOk()->assertSee('Change password');
        $this->get(route('settings.index'))->assertForbidden();
    }

    public function test_school_logo_is_saved_and_shown_on_the_sample_report(): void
    {
        Storage::fake('public');

        $this->actingAs($this->fixtures['adminA'])
            ->put(route('settings.school.update'), [
                'school_name' => 'Hilltop Primary',
                'email' => $this->fixtures['schoolA']->email,
                'phone' => '0712345678',
                'address' => 'Kiambu Road',
                'motto' => 'Strive to excel',
                'logo' => UploadedFile::fake()->image('crest.png', 80, 80),
            ])
            ->assertRedirect(route('settings.school'));

        $school = $this->fixtures['schoolA']->fresh();
        $this->assertSame('Hilltop Primary', $school->school_name);
        $this->assertNotNull($school->logo_path);
        Storage::disk('public')->assertExists($school->logo_path);

        $this->get(route('report-settings.preview'))
            ->assertOk()
            ->assertSee('Hilltop Primary')
            ->assertSee('Strive to excel')
            ->assertSee('Amina Wanjiku')
            ->assertSee('data:image/png;base64', false);
    }

    public function test_account_password_can_be_changed(): void
    {
        $admin = $this->fixtures['adminA'];

        $this->actingAs($admin)
            ->from(route('account.edit'))
            ->put(route('account.password'), [
                'current_password' => 'wrong-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHasErrorsIn('updatePassword', ['current_password']);

        $this->actingAs($admin)
            ->put(route('account.password'), [
                'current_password' => 'password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('new-password', $admin->fresh()->password));
    }
}
