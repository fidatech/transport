<?php

namespace App\Tenancy;

use App\Models\Branch;
use App\Models\Central\Tenant;
use App\Models\Setting;
use App\Models\User;
use App\Services\Accounts;
use App\Services\Chart;
use App\Support\Permissions;
use App\Support\Roles;

/** The first records of a new company: roles, the main branch, the owner and the settings. */
class TenantSetup
{
    /** Records every company needs and that a new version may add to: permissions, chart of accounts, currencies. */
    public function baseData(): void
    {
        Permissions::sync();
        Chart::seed();
        \App\Services\Payroll::seed();
    }

    /** The usual ports and border crossings on the way to Afghanistan; a company adds its own. */
    public static function ports(): void
    {
        if (\App\Models\Port::exists()) {
            return;
        }
        foreach ([
            ['Shanghai', 'China', 'sea'], ['Ningbo', 'China', 'sea'], ['Nansha (Guangzhou)', 'China', 'sea'], ['Qingdao', 'China', 'sea'], ['Urumqi', 'China', 'dry'],
            ['Jebel Ali (Dubai)', 'United Arab Emirates', 'sea'], ['Mersin', 'Turkey', 'sea'], ['Istanbul', 'Turkey', 'sea'],
            ['Bandar Abbas', 'Iran', 'sea'], ['Chabahar', 'Iran', 'sea'], ['Karachi', 'Pakistan', 'sea'], ['Port Qasim', 'Pakistan', 'sea'],
            ['Torkham', 'Afghanistan', 'border'], ['Spin Boldak', 'Afghanistan', 'border'], ['Islam Qala', 'Afghanistan', 'border'],
            ['Hairatan', 'Afghanistan', 'border'], ['Aqina', 'Afghanistan', 'border'], ['Torghundi', 'Afghanistan', 'border'], ['Sher Khan Bandar', 'Afghanistan', 'border'],
            ['Kabul dry port', 'Afghanistan', 'dry'], ['Kandahar dry port', 'Afghanistan', 'dry'], ['Herat dry port', 'Afghanistan', 'dry'],
        ] as [$name, $country, $kind]) {
            \App\Models\Port::create(['name' => $name, 'country' => $country, 'kind' => $kind]);
        }
    }

    public function run(Tenant $tenant, array $data): void
    {
        $this->baseData();
        Roles::createDefaults();

        $main = Branch::create([
            'name' => $data['main_branch_name'] ?? 'Main branch',
            'code' => 'MAIN',
            'type' => Branch::MAIN,
            'location_class' => $data['main_branch_location'] ?? Branch::KABUL,
            'city' => $data['main_branch_city'] ?? null,
        ]);

        $owner = User::create([
            'name' => $data['owner_name'],
            'email' => strtolower($data['owner_email']),
            'password' => $data['owner_password'],
            'branch_id' => $main->id,
            'calendar' => 'shamsi',
        ]);
        $owner->assignRole(User::ADMIN_ROLE);

        Accounts::ensureCash($main);
        self::ports();

        foreach (Setting::DEFAULTS + ['company_name' => $tenant->name, 'company_name_local' => $tenant->name_local, 'licence_no' => $tenant->licence_no] as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
