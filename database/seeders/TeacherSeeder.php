<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\teacher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       
        // teacher::delete();


         teacher::create([
             "Email" =>'teacher@te.com',
             "Password" =>Hash::make('112233'),
            'Name' =>[
                'en'=> 'Hossam',
                'ar'=> ' حسام'
            ]  ,
             "Specialization_id" =>'1',
             "Gender_id" =>'1',
             "Joining_Date" =>'2025-08-06',
             "Address" =>'NONE',
            ]);
         teacher::create([
             "Email" =>'teacher1@te.com',
             "Password" =>Hash::make('112233'),
            'Name' =>[
                'en'=> 'Mohamed',
                'ar'=> ' محمد'
            ]  ,
             "Specialization_id" =>'2',
             "Gender_id" =>'1',
             "Joining_Date" =>'2025-08-06',
             "Address" =>'NONE',
            ]);
         teacher::create([
             "Email" =>'teacher2@te.com',
             "Password" =>Hash::make('112233'),
            'Name' =>[
                'en'=> 'Saad',
                'ar'=> ' سعد'
            ]  ,
             "Specialization_id" =>'3',
             "Gender_id" =>'1',
             "Joining_Date" =>'2025-08-06',
             "Address" =>'NONE',
            ]);
         teacher::create([
             "Email" =>'teacher3@te.com',
             "Password" =>Hash::make('112233'),
            'Name' =>[
                'en'=> 'Ibrahim',
                'ar'=> ' إبراهيم'
            ]  ,
             "Specialization_id" =>'4',
             "Gender_id" =>'1',
             "Joining_Date" =>'2025-08-06',
             "Address" =>'NONE',
            ]);
         teacher::create([
             "Email" =>'teacher4@te.com',
             "Password" =>Hash::make('112233'),
            'Name' =>[
                'en'=> 'Mahmoud',
                'ar'=> ' محمود'
            ]  ,
             "Specialization_id" =>'1',
             "Gender_id" =>'1',
             "Joining_Date" =>'2025-08-06',
             "Address" =>'NONE',
            ]);
         teacher::create([
             "Email" =>'teacher5@te.com',
             "Password" =>Hash::make('112233'),
            'Name' =>[
                'en'=> 'Haidy',
                'ar'=> ' هايدي'
            ]  ,
             "Specialization_id" =>'1',
             "Gender_id" =>'2',
             "Joining_Date" =>'2025-08-06',
             "Address" =>'NONE',
            ]);
         teacher::create([
             "Email" =>'teacher6@te.com',
             "Password" =>Hash::make('112233'),
            'Name' =>[
                'en'=> 'nona',
                'ar'=> ' نونا'
            ]  ,
             "Specialization_id" =>'2',
             "Gender_id" =>'2',
             "Joining_Date" =>'2025-08-06',
             "Address" =>'NONE',
            ]);
         teacher::create([
             "Email" =>'teacher7@te.com',
             "Password" =>Hash::make('112233'),
            'Name' =>[
                'en'=> 'salma',
                'ar'=> ' سلمي'
            ]  ,
             "Specialization_id" =>'3',
             "Gender_id" =>'2',
             "Joining_Date" =>'2025-08-06',
             "Address" =>'NONE',
            ]);
         teacher::create([
             "Email" =>'teacher8@te.com',
             "Password" =>Hash::make('112233'),
            'Name' =>[
                'en'=> 'Osman',
                'ar'=> ' عثمان'
            ]  ,
             "Specialization_id" =>'1',
             "Gender_id" =>'1',
             "Joining_Date" =>'2025-08-06',
             "Address" =>'NONE',
            ]);
         teacher::create([
             "Email" =>'teacher9@te.com',
             "Password" =>Hash::make('112233'),
            'Name' =>[
                'en'=> 'Ahmed',
                'ar'=> ' أحمد'
            ]  ,
             "Specialization_id" =>'2',
             "Gender_id" =>'1',
             "Joining_Date" =>'2025-08-06',
             "Address" =>'NONE',
            ]);
         teacher::create([
             "Email" =>'teacher10@te.com',
             "Password" =>Hash::make('112233'),
            'Name' =>[
                'en'=> 'samy',
                'ar'=> ' سامي'
            ]  ,
             "Specialization_id" =>'3',
             "Gender_id" =>'1',
             "Joining_Date" =>'2025-08-06',
             "Address" =>'NONE',
            ]);
    }
}
