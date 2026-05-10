<?php

namespace App\Traits;

trait HasTenantConnection
{
    public function getConnectionName(): string
    {
        return 'tenant';
    }
}