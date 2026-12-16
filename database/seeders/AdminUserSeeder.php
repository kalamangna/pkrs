<?php

namespace Database\Seeders;

use App\Models\Innovation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['username' => 'kalamangna'],
            [
                'name' => 'Admin PKRS RSUD Sinjai',
                'password' => Hash::make('Syazani'),
                'role' => 'super_admin',
                'innovation_id' => null,
            ]
        );

        $innovationAccounts = [
            ['slug' => 'ikan-lele', 'username' => 'admin_ikanlele', 'name' => 'Admin IKAN LELE', 'password' => 'ikanlele123'],
            ['slug' => 'sapa-lansia', 'username' => 'admin_sapalansia', 'name' => 'Admin SAPA LANSIA', 'password' => 'sapalansia123'],
            ['slug' => 'kopi-panas', 'username' => 'admin_kopipanas', 'name' => 'Admin KOPI PANAS', 'password' => 'kopipanas123'],
            ['slug' => 'hai-sinta-and-syifa-on-care', 'username' => 'admin_sintasyifa', 'name' => 'Admin SINTA AND SYIFA', 'password' => 'sintasyifa123'],
            ['slug' => 'bintang-ke-sinjai', 'username' => 'admin_bintang', 'name' => 'Admin BINTANG KE SINJAI', 'password' => 'bintang123'],
        ];

        foreach ($innovationAccounts as $account) {
            $innovation = Innovation::query()->where('slug', $account['slug'])->first();
            if (! $innovation) {
                continue;
            }

            User::query()->updateOrCreate(
                ['username' => $account['username']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'role' => 'innovation_admin',
                    'innovation_id' => $innovation->id,
                ]
            );
        }
    }
}
