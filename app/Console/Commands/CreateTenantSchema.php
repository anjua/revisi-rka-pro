<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TenantService;

class CreateTenantSchema extends Command
{
    protected $signature = 'tenant:create {kode}';
    protected $description = 'Create tenant schema, run migrations, and create sequence';

    public function handle(TenantService $service)
    {
        $kode = $this->argument('kode');
        $service->createSchema($kode);
        $this->info("Schema unit_{$kode} created.");
        $service->runMigrations($kode);
        $this->info("Tenant migrations run for unit_{$kode}.");
        $service->createSequence($kode);
        $this->info("Sequence nomor_usulan_seq created.");
    }
}