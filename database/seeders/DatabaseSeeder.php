<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ProjectUser;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ProjectSeeder::class);

        $user1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
        ]);

        $user2 = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('password123'),
        ]);

        ProjectUser::create([
            'id_project' => 'PJ001',
            'id_user'    => $user1->id,
        ]);

        ProjectUser::create([
            'id_project' => 'PJ002',
            'id_user'    => $user2->id,
        ]);
    }
}
