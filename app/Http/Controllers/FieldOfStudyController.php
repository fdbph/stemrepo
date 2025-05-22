<?php

    namespace App\Http\Controllers;

    use App\Models\FieldOfStudy;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Facades\Validator;

    class FieldOfStudyController extends Controller
    {
        public function index()
        {


            $fields = FieldOfStudy::orderBy('created_at','DESC')->paginate(7);


            return view('field-of-study.index')->with([
                'fields'   => $fields->items(),
                'paginate' => $fields->links()
            ]);
        }

        public function create()
        {
            return view('field-of-study.create');
        }

        public function store(Request $request)
        {
            $val = Validator::make($request->all(), [
                'field' => 'required'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            FieldOfStudy::create([
                'field' => $request->input('field')
            ]);

            return redirect("/field-of-study")->with('alert-success', 'Record has been added successfully');



        }


        public function show(string $id)
        {
            $field = FieldOfStudy::find($id);

            return view('field-of-study.edit')->with([
                'field' => $field
            ]);
        }

        public function update(Request $request, string $id)
        {

            $val = Validator::make($request->all(), [
                'field' => 'required'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            FieldOfStudy::where(['id' => $id])->update([
                'field' => $request->input('field')
            ]);


            return redirect("/field-of-study")
                ->with('alert-info', 'Record has been updated successfully');



        }

        public function destroy($id)
        {
            FieldOfStudy::destroy($id);

            Session::flash('alert-danger', 'Record has been has been deleted successfully.');

            return response()->json([
                'success' => true
            ]);

        }


    }
