<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /** Login: username "admin" / password "admin12345" (password disimpan sebagai hash bcrypt). */
    public function run(): void
    {
        User::updateOrCreate(['username' => 'admin'], ['name' => 'Administrator', 'password' => 'admin12345']);
    }
}
