<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'attorney']);
        Role::create(['name' => 'client']);

        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@lexcase.com',
            'password' => Hash::make('password'),
            'role_id'  => 1,
        ]);

        User::create([
            'name'     => 'Attorney User',
            'email'    => 'attorney@lexcase.com',
            'password' => Hash::make('password'),
            'role_id'  => 2,
        ]);

        User::create([
            'name'     => 'Client User',
            'email'    => 'client@lexcase.com',
            'password' => Hash::make('password'),
            'role_id'  => 3,
        ]);
    }
}