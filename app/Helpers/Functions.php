<?php

    use Illuminate\Support\Str;

    function getAcademicYearStart(string $year): int
    {
        $acad_year = explode('-', $year);
        return $acad_year[0];
    }

    function getAcademicYearEnd(string $year): int
    {
        $acad_year = explode('-', $year);
        return $acad_year[1];
    }

    function degree_types(): array
    {
        return [
            'masters_degree'   => "Master's Degree",
            'doctorate_degree' => "Doctorate Degree"
        ];
    }

    function uuid(): string
    {
        return Str::uuid();
    }

    function genders(): array
    {
        return [
            null     => '-- Select --',
            'male'   => 'Male',
            'female' => 'Female'
        ];
    }

    function civil_status(): array
    {
        return [
            null        => '-- Select --',
            'single'    => 'Single',
            'married'   => 'Married',
            'widowed'   => 'Widowed',
            'separated' => 'Separated',
            'divorced'  => 'Divorced',

        ];
    }

    function semesters(): array
    {
        return [
            '1st' => 'First Semester',
            '2nd' => 'Second Semester'
        ];
    }

    function academic_years(): array
    {
        $result = [];

        for ($i = 2030; $i >= 2015; $i--) {
            $data          = "" . $i . "-" . $i + 1;
            $result[$data] = $data;
        }

        return $result;

    }


    function getYears(): array
    {

        $arr = [];
        for ($x = 1990; $x <= 2030; $x++) {
            $arr[$x] = $x;
        }
        return $arr;

    }


    function uploadTypes(): array
    {
        return [
            "leave_of_absence_application" => "Leave of Absence Application",
            "enrollment_form"              => "Student Enrollment Loading Form",
            "maf"                          => "Mutual Agreement Form",
            "removal_form"                 => "Application for Removal Form",
            "course_equivalency_form"      => "Course Equivalency Form",
            "compre_form"                  => "Comprehensive Examination Application Form",
            "transfer_student_form"        => "Application Form for Transfer Students",
            "acad_consultationa_form"      => "Academic Consultation Slip",

        ];
    }


    function getDocumentType(string $type): string
    {
        foreach (uploadTypes() as $key => $value) {
            if ($key == $type) {
                return $value;
            }
        }
        return "";

    }

    function make_slug(string $text): string
    {
        return Str::slug($text);
    }

    function academic_degrees(): array
    {
        return [
            'associate_degree'      => "Associate's Degree",
            'masters_degree'        => "Master's Degree ",
            'doctors_degree'        => "Doctorate Degree ",
            'prof_degree'           => "Professional Degrees",
            'certification_program' => "Certificate Programs",
            'diploma_program'       => "Diploma Programs ",
            'honorary_degree'       => "Honorary Degrees ",
        ];
    }

    function displayUsername(string $username): string
    {
        return ucfirst($username);

    }

    function displayRole(string $role): string
    {
        return match ($role) {
            'librarian' => 'Administrator',
            default => '',
        };
    }

    function isAdmin($role): bool
    {
        return $role == 'librarian' || $role == 'admin';
    }

    function listOfRoles(): array
    {
        return [
            'admin' => 'Administrator',
            'staff' => 'Staff',
        ];
    }

    function encrypt_filename(string $filename): string
    {
        // First, hash the password using bcrypt
        $bcryptHash = password_hash($filename, PASSWORD_BCRYPT);

        // Then, hash the bcrypt hash using Argon2
        $result = password_hash($bcryptHash, PASSWORD_ARGON2I);
        return md5($result);

    }

    function clean($string)
    {
        $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.

        return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
    }
