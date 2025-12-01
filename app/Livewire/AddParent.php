<?php

namespace App\Livewire;

use App\Models\nationality;
use App\Models\Religion;
use App\Models\Type_Blood;
use Livewire\Component;

use App\Models\parent_attachment;

use App\Models\Grade;
use App\Models\my_parent;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;


class AddParent extends Component
{
    public $catchError, $updateMode = false, $photos;

    public $currentStep = 1,

    // Father_INPUTS
    $Email, $Password,
    $Name_Father, $Name_Father_en,
    $National_ID_Father, $Passport_ID_Father,
    $Phone_Father, $Job_Father, $Job_Father_en,
    $Nationality_Father_id, $Blood_Type_Father_id,
    $Address_Father, $Religion_Father_id,

    // Mother_INPUTS
    $Name_Mother, $Name_Mother_en,
    $National_ID_Mother, $Passport_ID_Mother,
    $Phone_Mother, $Job_Mother, $Job_Mother_en,
    $Nationality_Mother_id, $Blood_Type_Mother_id,
    $Address_Mother, $Religion_Mother_id;

    public function render()
    {
        return view('livewire.add-parent', [
            'Nationalities' => nationality::all(),
            'Type_Bloods' => Type_Blood::all(),
            'Religions' => Religion::all(),
        ]);

    }

    //firstStepSubmit
    public function firstStepSubmit()
    {
        // return 'ddd';
        $this->currentStep = 2;
    }

    //secondStepSubmit
    public function secondStepSubmit()
    {
        $this->currentStep = 3;
    }


    //back
    public function back($step)
    {
        $this->currentStep = $step;
    }

}