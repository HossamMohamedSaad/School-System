<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Classroom;
use Illuminate\Support\Facades\DB;



class ClassroomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Classroom::delete();


         classroom::create([
            'Name_Class' =>[
                'en'=> 'first class',
                'ar'=> 'الصف الأول'
            ]  ,
             "grade_id" =>'1'
            ]);
         classroom::create([
            'Name_Class' =>[
                'en'=> 'secound class',
                'ar'=> 'الصف الثاني'
            ]  ,
             "grade_id" =>'1'
            ]);
         classroom::create([
            'Name_Class' =>[
                'en'=> 'third class',
                'ar'=> 'الصف الثالث'
            ] ,
             "grade_id" =>'1'
            ]);
         classroom::create([
            'Name_Class' =>[
                'en'=> 'fourth class',
                'ar'=> 'الصف الرايع'
            ] ,
             "grade_id" =>'1'
            ]);
         classroom::create([
            'Name_Class' =>[
                'en'=> 'fifth class',
                'ar'=> 'الصف الخامس'
            ]  ,
             "grade_id" =>'1'
            ]);
         classroom::create([
            'Name_Class' =>[
                'en'=> 'sixth class',
                'ar'=> 'الصف السادس'
            ] ,
             "grade_id" =>'1'
            ]);


            classroom::create([
            'Name_Class' =>[
                'en'=> 'first class',
                'ar'=> 'الصف الأول'
            ]  ,
             "grade_id" =>'2'
            ]);
         classroom::create([
            'Name_Class' =>[
                'en'=> 'secound class',
                'ar'=> 'الصف الثاني'
            ]  ,
             "grade_id" =>'2'
            ]);
         classroom::create([
            'Name_Class' =>[
                'en'=> 'third class',
                'ar'=> 'الصف الثالث'
            ]  ,
             "grade_id" =>'2'
            ]);


            classroom::create([
            'Name_Class' =>[
                'en'=> 'first class',
                'ar'=> 'الصف الأول'
            ]  ,
             "grade_id" =>'3'
            ]);
         classroom::create([
            'Name_Class' =>[
                'en'=> 'secound class',
                'ar'=> 'الصف الثاني'
            ] ,
             "grade_id" =>'3'
            ]);
         classroom::create([
            'Name_Class' =>[
                'en'=> 'third class',
                'ar'=> 'الصف الثالث'
            ]  ,
             "grade_id" =>'3'
            ]);


            classroom::create([
            'Name_Class' =>[
                'en'=> 'first class',
                'ar'=> 'الصف الأول'
            ]  ,
             "grade_id" =>'4'
            ]);
         classroom::create([
            'Name_Class' =>[
                'en'=> 'secound class',
                'ar'=> 'الصف الثاني'
            ]  ,
             "grade_id" =>'4'
            ]);
         
    }
}
