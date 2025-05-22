<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'student_id'        => 'required',
            'firstname'         => 'required',
            'middlename'        => 'required',
            'lastname'          => 'required',
            'gender'            => 'required',
            'birthdate'         => 'required',
            'contact_number'    => 'required',
            'religion'          => 'required',
            'address'           => 'required',
            'fathers_name'      => 'required',
            'father_occupation' => 'required',
            'mothers_name'      => 'required',
            'mother_occupation' => 'required',
            'course'            => 'required',
            'academic_year'     => 'required',
            'semester'          => 'required',
            'email_address'     => 'required|email',
            'civil_status'      => 'required'
        ];
    }
}
