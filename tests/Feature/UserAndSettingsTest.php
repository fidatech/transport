<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_company_has_the_usual_roles(): void
    {
        $this->sarafi();

        $roles = Role::orderBy('name')->pluck('name')->all();
        $this->assertSame(['Accountant', 'Administrator', 'Branch Manager', 'Cashier', 'HR Officer', 'Loading Clerk', 'Owner (view only)', 'Warehouse Manager'], $roles);
    }

    public function test_the_owner_adds_a_user_with_a_branch_and_a_limit(): void
    {
        $this->sarafi();
        $this->owner();
        $main = Branch::where('type', Branch::MAIN)->firstOrFail();

        $this->get('/users')->assertOk();
        $this->get('/users/create')->assertOk();
        $this->post('/users', [
            'name' => 'Cashier One', 'email' => 'cashier@acme.test', 'password' => 'secret-pass-1', 'role' => 'Cashier',
            'branch_id' => $main->id, 'transaction_limit' => '1000000', 'calendar' => 'shamsi', 'is_active' => '1',
        ])->assertRedirect(route('users.index'));

        $user = User::where('email', 'cashier@acme.test')->firstOrFail();
        $this->assertSame($main->id, $user->branch_id);
        $this->assertSame('1000000.00', $user->transaction_limit);
        $this->assertTrue($user->hasRole('Cashier'));
        $this->assertFalse($user->can('branches.manage'));
        $this->assertTrue($user->can('branches.view'));
    }

    public function test_a_user_cannot_be_put_in_a_contracted_branch(): void
    {
        $this->sarafi();
        $this->owner();
        $partner = Branch::create(['name' => 'Dubai partner', 'code' => 'DXB', 'type' => Branch::CONTRACTED]);

        $this->post('/users', [
            'name' => 'Cashier One', 'email' => 'cashier@acme.test', 'password' => 'secret-pass-1', 'role' => 'Cashier',
            'branch_id' => $partner->id, 'transaction_limit' => '0', 'calendar' => 'shamsi',
        ])->assertSessionHasErrors('branch_id');
    }

    public function test_role_permission_and_audit_pages_open(): void
    {
        $this->sarafi();
        $this->owner();

        $this->get('/roles')->assertOk()->assertSee('Warehouse Manager');
        $this->get('/roles/create')->assertOk();
        $this->get('/permissions')->assertOk();
        $this->get('/audit')->assertOk();

        $this->post('/roles', ['name' => 'Auditor', 'permissions' => ['audit.view', 'branches.view']])->assertRedirect(route('roles.index'));
        $this->assertTrue(Role::findByName('Auditor', 'web')->hasPermissionTo('audit.view'));
    }

    public function test_settings_are_saved_and_logged(): void
    {
        $this->sarafi();
        $this->owner();

        $this->get('/settings')->assertOk()->assertSee('Acme Cargo');
        $this->put('/settings', [
            'company_name' => 'Acme Transit', 'company_phone' => '0700 000 000',
            'default_cbm_rate' => '110', 'default_kg_rate' => '0.8', 'default_free_days' => '10', 'eta_warning_days' => '3',
        ])->assertRedirect(route('settings.index'));

        $this->assertSame('Acme Transit', setting('company_name'));
        $this->assertSame('110', setting('default_cbm_rate'));
        $this->assertSame('10', setting('default_free_days'));
        $this->assertTrue(AuditLog::where('description', 'Settings')->exists());
    }

    public function test_settings_need_the_permission(): void
    {
        $this->sarafi();

        $this->userWith(['settings.view']);
        $this->get('/settings')->assertOk();
        $this->put('/settings', ['company_name' => 'X', 'lct_threshold' => '1', 'successive_window_days' => '2', 'amanat_due_months' => '2', 'permanent_after_transactions' => '4'])->assertForbidden();
    }

    public function test_the_logo_and_the_fonts_of_dari_and_pashto_are_set_in_settings(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        // nothing chosen yet: Noto Kufi Arabic, for Dari and for Pashto
        $this->assertSame('noto-kufi-arabic', \App\Support\Fonts::chosen());
        $this->sarafi();
        $this->owner();
        $data = ['company_name' => 'Acme Cargo', 'lct_threshold' => '500000', 'successive_window_days' => '2', 'amanat_due_months' => '2', 'permanent_after_transactions' => '4'];

        $this->get('/company-logo')->assertNotFound();
        $this->put('/settings', $data + ['font_fa' => 'sahel'])->assertSessionHasErrors('font_fa');
        $this->put('/settings', $data + ['font_fa' => 'vazirmatn', 'font_ps' => 'noto-naskh-arabic', 'logo' => \Illuminate\Http\UploadedFile::fake()->create('logo.png', 40, 'image/png')])->assertSessionHasNoErrors();
        $this->assertSame('vazirmatn', setting('font_fa'));
        $this->get('/company-logo')->assertOk();
        // the logo is the icon of the browser tab too, on every page of the company
        $this->get('/settings')->assertOk()->assertSee('rel="icon" href="http://acme.fida-transport.test/company-logo?v=', false)->assertDontSee('img/favicon.svg', false);
        $this->get('/settings')->assertOk()->assertSee('Remove the logo')->assertSee('Noto Kufi Arabic');

        app()->setLocale('ps');
        $this->assertSame('noto-naskh-arabic', \App\Support\Fonts::chosen());
        app()->setLocale('fa');
        $this->assertSame('vazirmatn', \App\Support\Fonts::chosen());
        app()->setLocale('en');

        // the business licence
        $this->get('/company-licence')->assertNotFound();
        $this->put('/settings', $data + ['dab_licence' => \Illuminate\Http\UploadedFile::fake()->create('licence.pdf', 60, 'application/pdf')])->assertSessionHasNoErrors();
        $this->get('/company-licence')->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->get('/settings')->assertOk()->assertSee('licence.pdf');
        $this->put('/settings', $data + ['remove_dab_licence' => '1'])->assertSessionHasNoErrors();
        $this->get('/company-licence')->assertNotFound();

        $this->put('/settings', $data + ['remove_logo' => '1'])->assertSessionHasNoErrors();
        $this->get('/company-logo')->assertNotFound();
    }

    public function test_a_user_keeps_his_own_profile_password_and_notifications(): void
    {
        $this->sarafi();
        $owner = $this->owner();

        $this->get('/')->assertOk()->assertDontSee('DAB Links');
        $this->get('/')->assertOk()->assertSee('My Profile')->assertSee('Change Password')->assertSee('Refresh the System')->assertDontSee('Switch to Gregorian');
        $this->get('/profile')->assertOk()->assertSee($owner->email);
        $this->put('/profile', ['name' => 'Haji Owner', 'email' => 'not-an-email'])->assertSessionHasErrors('email');
        $this->put('/profile', ['name' => 'Haji Owner', 'email' => 'Haji@Acme.test'])->assertSessionHasNoErrors();
        $this->assertSame(['Haji Owner', 'haji@acme.test'], [$owner->fresh()->name, $owner->fresh()->email]);

        $this->get('/password')->assertOk();
        $this->put('/password', ['current_password' => 'wrong', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1'])->assertSessionHasErrors('current_password');
        $this->put('/password', ['current_password' => 'password123', 'password' => 'new-password-1', 'password_confirmation' => 'different'])->assertSessionHasErrors('password');
        $this->put('/password', ['current_password' => 'password123', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1'])->assertSessionHasNoErrors();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('new-password-1', $owner->fresh()->password));

        // notifications: counted on the bell, opened by a click, read one by one or all at once
        \App\Models\Notice::send($owner->id, 'EX-000009 was rejected.', 'The rate is wrong', route('settings.index'));
        \App\Models\Notice::send($owner->id, 'A second message');
        $first = \App\Models\Notice::orderBy('id')->firstOrFail();
        $this->get('/')->assertOk()->assertSee('EX-000009 was rejected.')->assertSee('All notifications');
        $this->get('/messages')->assertOk()->assertSee('A second message');
        $this->assertSame(2, \App\Models\Notice::whereNull('read_at')->count());
        $this->get('/messages/'.$first->id)->assertRedirect(route('settings.index'));
        $this->assertSame(1, \App\Models\Notice::whereNull('read_at')->count());
        $this->post('/messages/read')->assertRedirect();
        $this->assertSame(0, \App\Models\Notice::whereNull('read_at')->count());

        // the calendar is a setting of the company now
        $data = ['company_name' => 'Acme Cargo', 'lct_threshold' => '500000', 'successive_window_days' => '2', 'amanat_due_months' => '2', 'permanent_after_transactions' => '4'];
        $this->put('/settings', $data + ['calendar' => 'gregorian'])->assertSessionHasNoErrors();
        $this->assertSame('gregorian', calendar());
        $this->put('/settings', $data + ['calendar' => 'shamsi'])->assertSessionHasNoErrors();
        $this->assertSame('shamsi', calendar());

        $this->post('/refresh')->assertRedirect()->assertSessionHas('success');
        $this->userWith(['customers.view']);
        $this->post('/refresh')->assertForbidden();
        $this->get('/')->assertOk()->assertDontSee('Refresh the System');
    }
}
