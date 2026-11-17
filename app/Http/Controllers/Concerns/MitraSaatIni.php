<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Mitra;
use Illuminate\Http\Request;

trait MitraSaatIni
{
    protected function mitra(Request $request): Mitra
    {
        $mitra = $request->user()->mitra;
        abort_if(! $mitra, 403, 'Profil mitra tidak ditemukan.');

        return $mitra;
    }
}
