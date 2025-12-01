<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\student;
use Illuminate\Support\Facades\Hash;



class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // student::delete();


         student::create([
            'name' =>[
                'en'=> 'Hossam',
                'ar'=> ' حسام'
            ]  ,
             "email" =>'st0@st.com',
             "password" => Hash::make('112233'),
             "gender_id" =>'1',
             "nationalitie_id" =>'1',
             "blood_id" =>'1',
             "Date_Birth" =>'2025-08-06',
             "Grade_id" =>'1',
             "Classroom_id" =>'1',
             "section_id" =>'1',
             "parent_id" => null,
             "academic_year" =>'2025',
            ]);
         student::create([
            'name' =>[
                'en'=> 'noh',
                'ar'=> ' نوح'
            ]  ,
             "email" =>'st1@st.com',
             "password" => Hash::make('112233'),
             "gender_id" =>'1',
             "nationalitie_id" =>'1',
             "blood_id" =>'1',
             "Date_Birth" =>'2025-08-06',
             "Grade_id" =>'1',
             "Classroom_id" =>'2',
             "section_id" =>'2',
             "parent_id" => null,
             "academic_year" =>'2025',
            ]);
         student::create([
            'name' =>[
                'en'=> 'saad',
                'ar'=> ' سعد'
            ] ,
             "email" =>'st2@st.com',
             "password" => Hash::make('112233'),
             "gender_id" =>'1',
             "nationalitie_id" =>'1',
             "blood_id" =>'1',
             "Date_Birth" =>'2025-08-06',
             "Grade_id" =>'1',
             "Classroom_id" =>'3',
             "section_id" =>'3',
             "parent_id" => null,
             "academic_year" =>'2025',
            ]);
         student::create([
            'name' =>[
                'en'=> 'mohii',
                'ar'=> ' محي'
            ]  ,
             "email" =>'st3@st.com',
             "password" => Hash::make('112233'),
             "gender_id" =>'1',
             "nationalitie_id" =>'1',
             "blood_id" =>'1',
             "Date_Birth" =>'2025-08-06',
             "Grade_id" =>'1',
             "Classroom_id" =>'4',
             "section_id" =>'4',
             "parent_id" => null,
             "academic_year" =>'2025',
            ]);
         student::create([
            'name' =>[
                'en'=> 'nour',
                'ar'=> ' نور'
            ] ,
             "email" =>'st4@st.com',
             "password" => Hash::make('112233'),
             "gender_id" =>'2',
             "nationalitie_id" =>'1',
             "blood_id" =>'1',
             "Date_Birth" =>'2025-08-06',
             "Grade_id" =>'1',
             "Classroom_id" =>'5',
             "section_id" =>'5',
             "parent_id" => null,
             "academic_year" =>'2025',
            ]);
         student::create([
            'name' =>[
                'en'=> 'nada',
                'ar'=> ' ندي'
            ]  ,
             "email" =>'st5@st.com',
             "password" => Hash::make('112233'),
             "gender_id" =>'2',
             "nationalitie_id" =>'1',
             "blood_id" =>'1',
             "Date_Birth" =>'2025-08-06',
             "Grade_id" =>'1',
             "Classroom_id" =>'6',
             "section_id" =>'6',
             "parent_id" => null,
             "academic_year" =>'2025',
            ]);
         student::create([
            'name' =>[
                'en'=> 'fawzia',
                'ar'=> ' فوزية'
            ]  ,
             "email" =>'st6@st.com',
             "password" => Hash::make('112233'),
             "gender_id" =>'2',
             "nationalitie_id" =>'1',
             "blood_id" =>'1',
             "Date_Birth" =>'2025-08-06',
             "Grade_id" =>'2',
             "Classroom_id" =>'7',
             "section_id" =>'7',
             "parent_id" => null,
             "academic_year" =>'2025',
            ]);
         student::create([
            'name' =>[
                'en'=> 'osos',
                'ar'=> ' اوس اوس'
            ]  ,
             "email" =>'st7@st.com',
             "password" => Hash::make('112233'),
             "gender_id" =>'1',
             "nationalitie_id" =>'1',
             "blood_id" =>'1',
             "Date_Birth" =>'2025-08-06',
             "Grade_id" =>'2',
             "Classroom_id" =>'8',
             "section_id" =>'8',
             "parent_id" => null,
             "academic_year" =>'2025',
            ]);
         student::create([
            'name' => [
                'en'=> 'bimbo',
                'ar'=> ' بيمبو'
            ]  ,
             "email" =>'st8@st.com',
             "password" => Hash::make('112233'),
             "gender_id" =>'1',
             "nationalitie_id" =>'1',
             "blood_id" =>'1',
             "Date_Birth" =>'2025-08-06',
             "Grade_id" =>'2',
             "Classroom_id" =>'9',
             "section_id" =>'9',
             "parent_id" => null,
             "academic_year" =>'2025',
            ]);
         student::create([
            'name' =>[
                'en'=> 'laila',
                'ar'=> ' ليلي'
            ]  ,
             "email" =>'st9@st.com',
             "password" => Hash::make('112233'),
             "gender_id" =>'2',
             "nationalitie_id" =>'1',
             "blood_id" =>'1',
             "Date_Birth" =>'2025-08-06',
             "Grade_id" =>'1',
             "Classroom_id" =>'1',
             "section_id" =>'1',
             "parent_id" => null,
             "academic_year" =>'2025',
            ]);
    }
}
