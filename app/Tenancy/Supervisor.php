<?php

namespace App\Tenancy;

use App\Models\Branch;
use App\Models\Central\Tenant;
use App\Models\User;
use App\Support\Permissions;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * The view-only user the inspectors of Da Afghanistan Bank work as inside a company. They come in
 * from the inspection portal with a ticket for one minute; nobody can sign in to this user with
 * a password. It looks at everything and changes nothing, and every page it opens is written in
 * the audit log of the company. The same class makes the user of the support staff of Fida.
 */
class Supervisor
{
    public const ROLE = 'DAB Supervisor';

    /** Modules the account may look at. It never gets a "manage" permission. */
    public const SEES = ['containers', 'container_costs', 'customers', 'agents', 'vouchers', 'grn', 'warehouse', 'journal', 'accounts', 'expenses', 'liabilities', 'assets', 'capital', 'reports', 'currencies', 'oversight', 'branches'];

    public const EMAIL = 'inspection@dab.gov.af';

    /**
     * The owner (or a partner) who checks the company: he inspects every branch the way the bank does,
     * page by page in a frame, and can change nothing. Given to a user on the Users page.
     */
    public const OWNER_ROLE = 'Owner (view only)';

    /** Make sure the role of the owner who only looks exists: he may open every page and change nothing. */
    public static function ownerRole(): Role
    {
        $role = Role::findOrCreate(self::OWNER_ROLE, 'web');
        $role->syncPermissions(array_values(array_filter(\App\Support\Permissions::all(), fn (string $p) => str_ends_with($p, '.view'))));
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return $role;
    }

    /**
     * The view-only user of the bank in the company that is open. It is made when it is first
     * needed. An older account of the bank that had a password of its own is switched off.
     */
    public static function user(): User
    {
        Permissions::sync();
        $role = Role::findOrCreate(self::ROLE, 'web');
        $role->syncPermissions(array_values(array_intersect(array_map(fn (string $m) => $m.'.view', self::SEES), Permissions::all())));
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        User::role(self::ROLE)->where('email', '!=', self::EMAIL)->update(['is_active' => false]);
        $user = User::firstOrNew(['email' => self::EMAIL]);
        if (! $user->exists) {
            $user->password = \Illuminate\Support\Str::random(48);
        }
        $user->forceFill(['name' => 'Da Afghanistan Bank', 'is_active' => true, 'branch_id' => Branch::main()->id, 'transaction_limit' => 0])->save();
        $user->syncRoles([self::ROLE]);

        return $user;
    }

    /** @param  string  $what  what the ticket is for: the inspector of the bank, or the support staff with their reason */
    public static function seal(int $tenantId, int $personId, int $expires, string $what = 'dab-enter'): string
    {
        return hash_hmac('sha256', $what.'|'.$tenantId.'|'.$personId.'|'.$expires, (string) config('app.key'));
    }

    /**
     * The account the support staff of Fida Technologies work as inside the company that is open,
     * when its owner asked for help. It has the rights of an administrator of the company, nobody
     * can sign in to it with a password, and every entry is written in the audit log.
     */
    public static function supportUser(): User
    {
        $user = User::firstOrNew(['email' => 'support@fida.af']);
        if (! $user->exists) {
            $user->password = \Illuminate\Support\Str::random(48);
        }
        $user->forceFill(['name' => 'Fida Support', 'is_active' => true, 'branch_id' => Branch::main()->id])->save();
        $user->syncRoles([User::ADMIN_ROLE]);

        return $user;
    }
}
