<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\type_blood;
use Illuminate\Support\Facades\DB;


class type_blood_seeder extends Seeder
{
    
    public function run(): void
    {
        // type_blood::truncate();
        // DB::table("type_bloods")->delete();

        $bloods_type = ["O+","O-","A+","A-","B+","B-","AB+","AB-"];
        foreach ($bloods_type as $blood) {
            type_blood::create(["name" => $blood]);
        }
    }
}