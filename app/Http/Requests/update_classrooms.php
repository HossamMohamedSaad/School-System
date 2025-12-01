<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class update_classrooms extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'Name' => 'required|string',
        'Name_en' => 'required|string',
        'Grade_id' => 'required|exists:grades,id',
        ];
    }

    public function messages(): array
    {
        return [
            'Name.required' =>trans("grades.name_required"),
            'Name_en.required' =>trans("grades.name_required"),
            'Grade_id.required' =>trans("grades.name_required"),
            
        ];
    }
}
