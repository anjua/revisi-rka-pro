<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class TenantService
{
    public function createSchema(string $kode): void
    {
        $schema = 'unit_' . $kode;
        DB::statement("CREATE SCHEMA IF NOT EXISTS {$schema}");
    }

    public function runMigrations(string $kode): void
    {
        $schema = 'unit_' . $kode;
        config(['database.connections.tenant.search_path' => $schema]);
        DB::purge('tenant');
        DB::reconnect('tenant');

        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations/tenant',
            '--force' => true,
        ]);
    }

    public function createSequence(string $kode): void
    {
        $schema = 'unit_' . $kode;
        DB::statement("CREATE SEQUENCE IF NOT EXISTS {$schema}.nomor_usulan_seq START 1");
    }
}