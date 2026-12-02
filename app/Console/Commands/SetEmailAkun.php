<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetEmailAkun extends Command
{
    protected $signature = 'mooya:set-email {lama : email akun contoh, mis. admin@4sekawan.test} {baru : email asli untuk menerima OTP}';
    protected $description = 'Ganti email akun contoh (seeder) ke email asli supaya kode OTP bisa diterima';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('lama'))->first();

        if (! $user) {
            $this->error('Akun dengan email lama tidak ditemukan.');
            return self::FAILURE;
        }
        if (User::where('email', $this->argument('baru'))->where('id', '!=', $user->id)->exists()) {
            $this->error('Email baru sudah dipakai akun lain.');
            return self::FAILURE;
        }

        $user->forceFill(['email' => $this->argument('baru'), 'email_verified_at' => now()])->save();
        $this->info("Email {$user->name} sekarang {$user->email}");

        return self::SUCCESS;
    }
}
