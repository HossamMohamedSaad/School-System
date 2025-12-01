<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();


        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call( [userSeeder::class]);
        $this->call( [type_blood_seeder::class]);
        $this->call( [NationalitySeeder::class]);
        $this->call( [ReligionSeeder::class]);
        $this->call( [specializayionseeder::class]);
        $this->call( [Genderseeder::class]);
        $this->call( [gradeSeeder::class]);
        $this->call( [ClassroomSeeder::class]);
        $this->call( [sectionSeeder::class]);
        $this->call( [TeacherSeeder::class]);
        $this->call( [StudentSeeder::class]);
        $this->call( [settingSeeder::class]);
    }
}
