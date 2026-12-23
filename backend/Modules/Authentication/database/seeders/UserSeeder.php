<?php

namespace Modules\Authentication\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // আগের ডেটা থাকলে তা ক্লিয়ার করার জন্য (ঐচ্ছিক)
        User::truncate(); 

        User::create([
            'userId'    => 'admin',
            'name'       => 'Administrator',
            'email'      => 'admin@gmail.com',
            'password'   => Hash::make('admin1234'),
        ]);

        $this->command->info('User table seeded successfully!');
    }
}
