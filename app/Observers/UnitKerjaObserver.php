<?php

namespace App\Observers;

use App\Models\UnitKerja;
use App\Services\TenantService;

class UnitKerjaObserver
{
    protected $tenantService;

    public function __construct(TenantService $tenantService)
    {
        $this->tenantService = $tenantService;
    }

    public function created(UnitKerja $unit): void
    {
        $this->tenantService->createSchema($unit->kode);
        $this->tenantService->runMigrations($unit->kode);
        $this->tenantService->createSequence($unit->kode);
    }
}
