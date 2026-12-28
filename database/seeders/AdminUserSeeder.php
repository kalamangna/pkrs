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
