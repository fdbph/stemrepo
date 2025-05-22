<?php

    namespace App\Http\Controllers;

    use App\Models\FacultyProfessionalMembership;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Redirect;

    class FacultyProfessionalMembershipController extends Controller
    {


        public function update(Request $request, $id)
        {

            $faculty_id = request()->input('faculty_id');

            FacultyProfessionalMembership::where(['id' => $id])->update([
                'faculty_id' => $faculty_id,
                'title'      => $request->input('title'),
                'organizer'  => $request->input('organizer'),
                'venue'      => $request->input('venue'),
                'year_start' => $request->input('from'),
                'year_end'   => $request->input('to')
            ]);

            return Redirect::to('faculty-info?id=' . $faculty_id)
                ->with('alert-info', 'Professional membership has updated successfully.');

        }

        public function show($id)
        {
            $fpm = FacultyProfessionalMembership::find($id);

            $faculty_id = $fpm->faculty_id;

            return view('faculty-professional-membership.edit')->with([
                'faculty_id' => $faculty_id,
                'id'         => $id,
                'fpm'        => $fpm
            ]);


        }

        public function store(Request $request)
        {

            $faculty_id = request()->input('faculty_id');

            FacultyProfessionalMembership::create([
                'faculty_id' => $faculty_id,
                'title'      => $request->input('title'),
                'organizer'  => $request->input('organizer'),
                'venue'      => $request->input('venue'),
                'year_start' => $request->input('from'),
                'year_end'   => $request->input('to')
            ]);

            return Redirect::to('faculty-info?id=' . $faculty_id)
                ->with('alert-success', 'Professional membership added successfully.');
        }

        public function create()
        {
            $id = request()->input('faculty-id');

            return view('faculty-professional-membership.create')->with([
                'id' => $id
            ]);
        }


    }


