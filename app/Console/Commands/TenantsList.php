<?php

namespace App\Console\Commands;

use App\Models\Central\Tenant;
use Illuminate\Console\Command;

/** Every company: its short name, address, status and database (no secrets). */
class TenantsList extends Command
{
    protected $signature = 'tenants:list';

    protected $description = 'List the companies with their address, status and database';

    public function handle(): int
    {
        $this->table(['Slug', 'Address', 'Status', 'Database', 'Licence until'], Tenant::orderBy('id')->get()->map(fn (Tenant $t) => [
            $t->slug, $t->domain, $t->status, $t->database, $t->licence_expires_on?->toDateString(),
        ])->all());

        return self::SUCCESS;
    }
}
