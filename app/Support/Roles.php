<?php

namespace App\Support;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/** The usual jobs in a transport company. A company may change them or add its own. */
class Roles
{
    /** role => modules it may change; the modules after "view" it may only look at */
    public const DEFAULTS = [
        'Branch Manager' => ['manage' => ['containers', 'container_costs', 'customers', 'agents', 'vouchers', 'grn', 'expenses'], 'view' => ['warehouse', 'journal', 'accounts', 'reports', 'currencies', 'setup', 'branches', 'users', 'audit', 'hr']],
        'Accountant' => ['manage' => ['vouchers', 'container_costs', 'journal', 'accounts', 'expenses', 'liabilities', 'assets', 'currencies'], 'view' => ['containers', 'customers', 'agents', 'grn', 'capital', 'hr', 'reports', 'branches']],
        'Cashier' => ['manage' => ['vouchers'], 'view' => ['customers', 'agents', 'containers', 'accounts', 'currencies', 'branches']],
        'Loading Clerk' => ['manage' => ['containers', 'customers', 'setup'], 'view' => ['agents', 'container_costs', 'currencies']],
        // the manager of a warehouse sees the GRNs of his own warehouses and hands the goods over
        'Warehouse Manager' => ['manage' => ['warehouse'], 'view' => ['grn', 'customers']],
        'HR Officer' => ['manage' => ['hr'], 'view' => ['branches', 'users']],
    ];


    /** A role that already exists keeps the permissions it has now. */
    public static function createDefaults(): void
    {
        Permissions::sync();
        $known = Permissions::all();

        Role::findOrCreate(User::ADMIN_ROLE, 'web');

        foreach (self::DEFAULTS as $name => $modules) {
            if (Role::where('name', $name)->where('guard_name', 'web')->exists()) {
                continue;
            }
            $permissions = [];
            foreach ($modules['manage'] as $module) {
                $permissions[] = $module.'.view';
                $permissions[] = $module.'.manage';
            }
            foreach ($modules['view'] as $module) {
                $permissions[] = $module.'.view';
            }
            Role::create(['name' => $name, 'guard_name' => 'web'])->syncPermissions(array_values(array_intersect($permissions, $known)));
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
