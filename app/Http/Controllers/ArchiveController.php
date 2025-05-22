<?php

    namespace App\Http\Controllers;

    use App\Events\LogActionEvent;
    use Domain\Entities\DocumentArchive;
    use Domain\Repository\IArchiveRepository;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\View\View;

    class ArchiveController extends Controller
    {

        protected IArchiveRepository $archiveRepository;

        public function __construct(IArchiveRepository $archiveRepository)
        {
            $this->archiveRepository = $archiveRepository;
        }


        public function index()
        {
            if (request()->input('doc_type')) {

                $doc_type = request()->input('doc_type');


                if (request()->input('search') && request()->input('type')) {
                    $search = request()->input('search');
                    $col    = request()->input('type');

                    $archives = $this->archiveRepository->GetAllSearchType(
                        $search, $col, $doc_type
                    );

                } else {
                    $archives = $this->archiveRepository->GetAllSearchDocType($doc_type);

                }




                $user = Auth::user();


                return view('archive.index')->with([
                    'archives' => $archives,
                    'doc_type' => $doc_type,
                    'user'     => $user
                ]);
            } else {
                return view('archive.by_category');
            }


        }

        public function show($id): View
        {

            $archive = $this->archiveRepository->Find($id);

            $owners_data = $this->archiveRepository->GetAllArchiveOwners();

            $file_owners = collect($owners_data)->mapWithKeys(function ($d) {
                return [$d->User->id => $d->completeName()];
            });

            $types = uploadTypes();

            return view('archive.edit')->with([
                'types'       => $types,
                'file_owners' => $file_owners,
                'archive'     => $archive,
                'owner_id'    => request()->input('owner_id')
            ]);
        }

        public function update(Request $req, string $id)
        {
            $val = Validator::make($req->all(), [
                'filename'    => 'required|string',
                'description' => 'required|string',
                'type'        => 'required|string',
                'file_owner'  => 'required',
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            $archives = new DocumentArchive(
                $req->input('filename'),
                $req->input('description'),
                $req->input('type'),
                $id
            );

            $this->archiveRepository->Update($archives, $req->input('file_owner'));

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Update archived data.'
            ]));


            return redirect('/archive')
                ->with('alert-info', 'Record has been updated successfully.');
        }


        public function create(): View
        {
            $owners_data = $this->archiveRepository->GetAllArchiveOwners();

            $file_owners = collect($owners_data)->mapWithKeys(function ($d) {
                return [$d->User->id => $d->completeName()];
            });

            $types = uploadTypes();

            return view('archive.create')->with([
                'types'       => $types,
                'file_owners' => $file_owners,
                'owner_id'    => request()->input('owner_id')
            ]);
        }

        public function store(Request $req)
        {

            $val = Validator::make($req->all(), [
                'filename'    => 'required|string',
                'description' => 'required|string',
                'type'        => 'required|string',
                'file_owner'  => 'required',
                "file"        => "required|mimes:pdf",
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            $owner_id = $req->input('file_owner');

            $archive = new DocumentArchive(
                $req->input('filename'),
                $req->input('description'),
                $req->input('type'),
            );

            $archive->setUploadFile($req->file('file'));

            $archive->uploadFile();

            $this->archiveRepository->Save($archive, $owner_id);

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Uploaded New Archive'
            ]));


            $redirect = $this->redirect_to_module($req->input('location'), $owner_id);

            return redirect($redirect)->with('alert-success', 'New record has been created successfully.');
        }

        public function destroy($id): JsonResponse
        {

            $this->archiveRepository->Delete($id);

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Deleted archived data.'
            ]));

            Session::flash('alert-danger', 'Record has been remove successfully.');

            return response()->json([
                'success' => true
            ]);
        }

        private function redirect_to_module($from, $ref_id): string
        {
            if ($from = 'student') {
                return '/archive-list?owner-id=' . $ref_id . '&type=student';
            }
            return '/archive';
        }


    }
