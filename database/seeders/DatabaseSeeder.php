<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Course::create([
            'title' => 'повышения квалификации',
        ]);
        Course::create([
            'title' => 'курс переподготовки',
        ]);
        Course::create([
            'title' => ' курс по охране труда',
        ]);
        User::create([
            'FIO' => 'qweqweqwe',
            'email' => 'qweqweqwe@qweqweqwe',
            'password' => Hash::make('Demo20'),
            'login' => 'Admin26',
            'phone' => '123123123123',
            'is_admin' => 1,
        ]);
    }
}
