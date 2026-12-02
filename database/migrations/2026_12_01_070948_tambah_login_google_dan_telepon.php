<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('google_id')->nullable()->unique()->after('email');
            $t->index('telepon');
        });

        // Bakukan no. HP lama ke format 08xxxxxxxxxx supaya bisa dipakai untuk login.
        // Nomor yang tidak valid dibiarkan apa adanya.
        DB::table('users')->whereNotNull('telepon')->orderBy('id')->each(function ($u) {
            $d = preg_replace('/\D+/', '', (string) $u->telepon);
            if ($d === '') {
                return;
            }
            if (str_starts_with($d, '62')) {
                $d = '0' . substr($d, 2);
            } elseif (str_starts_with($d, '8')) {
                $d = '0' . $d;
            }
            if (preg_match('/^08\d{8,12}$/', $d) && $d !== $u->telepon) {
                DB::table('users')->where('id', $u->id)->update(['telepon' => $d]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropIndex(['telepon']);
            $t->dropUnique(['google_id']);
            $t->dropColumn('google_id');
        });
    }
};