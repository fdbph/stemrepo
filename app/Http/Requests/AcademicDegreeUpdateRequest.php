<?php

    namespace App\Http\Requests;

    use Illuminate\Foundation\Http\FormRequest;

    class AcademicDegreeUpdateRequest extends FormRequest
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
                'date_of_offering'       => 'required',
                'degree'                 => 'required|string',
                'abbrevs'                => 'required|string',
                'program'                => 'required|string',
                'field_of_study'         => 'required|string',
                'level_of_accreditation' => 'required',
                'program_chair'          => 'nullable|string',
            ];
        }
    }
