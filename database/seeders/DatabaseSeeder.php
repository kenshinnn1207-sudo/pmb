<?php

namespace Database\Seeders;

use App\Models\Gelombang;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Gelombang 1', '2027-01-14', '2027-02-28', 0, 2605000],
            ['Gelombang 2', '2027-03-01', '2027-04-30', null, 2960000],
            ['Gelombang 3', '2027-05-01', '2027-07-18', null, null],
        ];

        foreach ($data as [$nama, $mulai, $selesai, $formulir, $masuk]) {
            // firstOrCreate: seed ulang tidak menimpa perubahan dari panel admin
            Gelombang::firstOrCreate(['nama' => $nama], [
                'mulai' => $mulai, 'selesai' => $selesai,
                'biaya_formulir' => $formulir, 'biaya_masuk' => $masuk,
            ]);
        }

        $email = config('pmb.admin_email');
        $password = config('pmb.admin_password');

        if (! $email || strlen((string) $password) < 10) {
            $this->command?->warn('Admin TIDAK dibuat: isi ADMIN_EMAIL dan ADMIN_PASSWORD (min. 10 karakter) di .env, lalu jalankan db:seed lagi.');

            return;
        }

        $admin = User::firstOrNew(['email' => strtolower($email)]);
        $admin->name = 'Panitia PMB';
        $admin->password = Hash::make($password);
        $admin->is_admin = true;
        $admin->save();
    }
}
