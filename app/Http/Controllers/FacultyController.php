<?php

    namespace App\Http\Controllers;

    use App\Events\LogActionEvent;
    use App\Models\Faculty as FacultyModel;
    use App\Models\FacultyDegree;
    use App\Models\User;
    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Domain\Repository\IDepartmentRepository;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\View\View;

    class FacultyController extends Controller
    {

        protected IDepartmentRepository $departmentRepository;
        protected IFacultyRepository $facultyRepository;


        public function __construct(IDepartmentRepository $departmentRepository, IFacultyRepository $facultyRepository)
        {
            $this->departmentRepository = $departmentRepository;
            $this->facultyRepository    = $facultyRepository;
        }


        public function index(): View
        {

            $search_text = request()->input('search');
            $search_type = request()->input('type');


            if ($search_text && $search_type) {
                $faculties = $this->facultyRepository->search($search_text, $search_type);
            } else {
                $faculties = $this->facultyRepository->all();
            }


            return view('faculty.index')->with([
                'faculties' => $faculties
            ]);
        }

        public function show($id)
        {

            $faculty = $this->facultyRepository->Find($id);

            $departments = $this->departmentRepository->all()->mapWithKeys(function ($i) {
                return [$i->id => $i->code];
            });

            $degrees = $this->facultyRepository->getAllAcademicDegrees()->mapWithKeys(function ($i) {
                return [$i->id => $i->getDegree()];
            });


            return view('faculty.edit')->with([
                'departments' => $departments,
                'degrees'     => $degrees,
                'faculty'     => $faculty
            ]);
        }

        public function store(Request $r)
        {

            $val = Validator::make($r->all(), [
                'firstname'       => 'required',
                'lastname'        => 'required',
                'department'      => 'required',
                'degree'          => 'required',
                'middlename'      => 'required',
                'suffix'          => 'sometimes',
                'date_of_birth'   => 'required',
                'gender'          => 'required',
                'employment_date' => 'required',
                'contact_number'  => 'required',
                'email_address'   => 'required',
                'civil_status'    => 'required'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }


            User::create([
                'username' => request()->input('firstname'),
                'password' => Hash::make('faculty'),
                'role'     => 'faculty'
            ])->Faculty()->create([
                'department_id'   => request()->input('department'),
                'id_number'       => request()->input('id_number'),
                'email_address'   => request()->input('email_address'),
                'firstname'       => request()->input('firstname'),
                'middlename'      => request()->input('middlename'),
                'lastname'        => request()->input('lastname'),
                'suffix'          => request()->input('suffix'),
                'date_of_birth'   => request()->input('date_of_birth'),
                'gender'          => request()->input('gender'),
                'employment_date' => request()->input('employment_date'),
                'contact_number'  => request()->input('contact_number'),
                'civil_status'    => request()->input('civil_status'),
                'degree'          => request()->input('degree'),
            ]);
//            ->FacultyDegree()->create([
//                'academic_degree_id' => request()->input('degree'),
//            ]);

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Added new faculty information.'
            ]));


            return redirect('faculty')->with('alert-success', 'New record has been created successfully.');


        }


        public function update(Request $r, $id)
        {


            $val = Validator::make($r->all(), [
                'firstname'       => 'required',
                'lastname'        => 'required',
                'suffix'          => 'sometimes',
                'department'      => 'required',
                'degree'          => 'required',
                'middlename'      => 'required',
                'date_of_birth'   => 'required',
                'gender'          => 'required',
                'employment_date' => 'required',
                'contact_number'  => 'required',
                'email_address'   => 'required',
                'civil_status'    => 'required'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            FacultyModel::find($id)->update([
                'department_id'   => request()->input('department'),
                'id_number'       => request()->input('id_number'),
                'email_address'   => request()->input('email_address'),
                'firstname'       => request()->input('firstname'),
                'middlename'      => request()->input('middlename'),
                'lastname'        => request()->input('lastname'),
                'suffix'          => request()->input('suffix'),
                'date_of_birth'   => request()->input('date_of_birth'),
                'gender'          => request()->input('gender'),
                'employment_date' => request()->input('employment_date'),
                'contact_number'  => request()->input('contact_number'),
                'civil_status'    => request()->input('civil_status'),
                'degree'          => request()->input('degree'),
            ]);

//            FacultyDegree::where(['faculty_id' => $id])->update([
//                'academic_degree_id' => request()->input('degree'),
//            ]);
//

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Updated faculty information.'
            ]));


            return redirect('faculty-info?id=' . $id)->with('alert-info', 'The record has been updated successfully.');

        }


        public function create(): View
        {

            $departments = $this->departmentRepository->all()->mapWithKeys(function ($i) {
                return [$i->id => $i->code];
            });

            $degrees = $this->facultyRepository->getAllAcademicDegrees()->mapWithKeys(function ($i) {
                return [$i->id => $i->getDegree()];
            });


            return view('faculty.create')->with([
                'departments' => $departments,
                'degrees'     => $degrees
            ]);
        }


        public function destroy($id)
        {

            $this->facultyRepository->Delete($id);

            Session::flash('alert-danger', 'Record has been has been deleted successfully.');


            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Deleted faculty data.'
            ]));

            return response()->json([
                'success' => true
            ]);

        }


    }
