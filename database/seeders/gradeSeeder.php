<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Grade;
use Illuminate\Support\Facades\DB;



class gradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //  Grade::delete();

        

       $Grade = [

            [
                'ar'=> ' المرحلة الابتدائية',
                'en'=> 'primary stage'
            ],
            [
                'ar'=> 'المرحلة الاعدادية',
                'en'=> 'secoundery stage'
            ],
            [
                'ar'=> 'المرحلةالثانوية',
                'en'=> 'high scool	'
            ],
            [
                'ar'=> 'حضانة',
                'en'=> 'KG'
            ],

        ];

        foreach ($Grade as $R) {
            Grade::create(['Name' => $R]);
        }
    }
    
}
