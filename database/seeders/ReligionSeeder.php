<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\religion;
use Illuminate\Support\Facades\DB;

class ReligionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // religion::delete();
        
       $religions = [

            [
                'en'=> 'Muslim',
                'ar'=> 'مسلم'
            ],
            [
                'en'=> 'Christian',
                'ar'=> 'مسيحي'
            ],
            [
                'en'=> 'Judaism',
                'ar'=> 'اليهودية'
            ],
            [
                'en'=> 'Buddhism',
                'ar'=> 'البوذية'
            ],
            [
                'en'=> 'Hinduism',
                'ar'=> 'الهندوسية'
            ],
            [
                'en'=> 'Sikhism',
                'ar'=> 'السيخية'
            ],
            [
                'en'=> 'Jainism',
                'ar'=> 'الجينية'
            ],
            [
                'en'=> "Baha'i Faith",
                'ar'=> 'البهائية'
            ],
            [
                'en'=> 'Taoism',
                'ar'=> 'الطاوية'
            ],
            [
                'en'=> 'Confucianism',
                'ar'=> 'الكونفوشية'
            ],
            [
                'en'=> 'Shinto',
                'ar'=> 'الشنتوية'
            ],
            [
                'en'=> 'Other',
                'ar'=> 'غيرذلك'
            ],

        ];

        foreach ($religions as $R) {
            religion::create(['name' => $R]);
        }
    }
}