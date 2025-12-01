<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gender;
use Illuminate\Support\Facades\DB;

class Genderseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        
        // DB::table("genders")->delete();
       $Genders = [

            [
                'en'=> 'Male',
                'ar'=> 'ذكر'
            ],
            [
                'en'=> 'Female',
                'ar'=> 'أنثى'
            ],
            [
                'en'=> 'Other',
                'ar'=> 'غيرذلك'
            ],

        ];

        foreach ($Genders as $R) {
            Gender::create(['Name' => $R]);
        }
    }
}
