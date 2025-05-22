<?php

    namespace App\Http\Controllers;

    use App\Models\FacultyTrainingSeminar;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Redirect;
    use Illuminate\Support\Facades\Validator;

    class FacultyTrainingSeminarController extends Controller
    {


        public function update(Request $request, $id)
        {
            $val = Validator::make($request->all(), [
                'from'      => 'required|string',
                'to'        => 'required|string',
                'type'      => 'required|string',
                'theme'     => 'required|string',
                'organizer' => 'required|string',
                "venue"     => "required|string"
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }
            $faculty_id = request()->input('faculty_id');

            FacultyTrainingSeminar::find($id)->update([
                'type'      => request()->input('type'),
                'theme'     => request()->input('theme'),
                'organizer' => request()->input('organizer'),
                'venue'     => request()->input('venue'),
                'from'      => request()->input('from'),
                'to'        => request()->input('to'),
            ]);


            return Redirect::to('faculty-info?id=' . $faculty_id)
                ->with('alert-info', 'Faculty Training/Seminar has updated successfully.');
        }

        public function show($id)
        {

            $faculty_id = request()->input('faculty_id');

            $training_seminar = FacultyTrainingSeminar::find($id);


            return view('faculty-training-seminar.edit')->with([
                'id'               => $faculty_id,
                'training_seminar' => $training_seminar
            ]);
        }

        public function store(Request $request)
        {

            $val = Validator::make($request->all(), [
                'from'      => 'required|string',
                'to'        => 'required|string',
                'type'      => 'required|string',
                'theme'     => 'required|string',
                'organizer' => 'required|string',
                "venue"     => "required|string"
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }
            $faculty_id = request()->input('faculty_id');

            FacultyTrainingSeminar::create([
                'faculty_id' => $faculty_id,
                'type'       => request()->input('type'),
                'theme'      => request()->input('theme'),
                'organizer'  => request()->input('organizer'),
                'venue'      => request()->input('venue'),
                'from'       => request()->input('from'),
                'to'         => request()->input('to'),
            ]);


            return Redirect::to('faculty-info?id=' . $faculty_id)
                ->with('alert-success', 'Faculty Training/Seminar has added successfully.');

        }

        public function create()
        {

            $id = request()->input('faculty-id');


            $training_seminars = [];

            return view('faculty-training-seminar.create')->with([
                'id'                => $id,
                'training_seminars' => $training_seminars
            ]);
        }


    }
