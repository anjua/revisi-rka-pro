<?php

namespace App\Models;

use App\Traits\HasUlid;
use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    use HasUlid;

    protected $table = 'unit_kerja';
    protected $fillable = ['kode', 'nama', 'jenis', 'kepala_unit_id', 'is_active'];
}
