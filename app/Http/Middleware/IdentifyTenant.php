<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\UnitKerja;

class IdentifyTenant
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->unit_kerja_id) {
                $unit = UnitKerja::find($user->unit_kerja_id);
                if ($unit && $unit->is_active) {
                    $schema = 'unit_' . $unit->kode;
                    config(['database.connections.tenant.search_path' => $schema . ', public']);
                    DB::purge('tenant');
                    DB::reconnect('tenant');
                    DB::statement("SET LOCAL app.current_user_id = '{$user->id}'");
                }
            }
        }
        return $next($request);
    }
}
