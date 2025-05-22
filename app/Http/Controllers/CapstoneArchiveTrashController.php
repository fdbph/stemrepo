<?php

namespace App\Http\Controllers;

use App\Models\CapstoneArchive;
use App\Models\User;
use Domain\Repository\IArchiveRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class CapstoneArchiveTrashController extends Controller
{

    protected IArchiveRepository $archiveRepository;


    public function __construct(IArchiveRepository $archiveRepository)
    {
        $this->archiveRepository = $archiveRepository;
    }


    public function update(Request $request, $id) {

       $this->archiveRepository->restore($id);

        Session::flash('alert-success', 'Record has been has been successfully restored.');

        return response()->json([
            'success' => true
        ]);
    }



    public function index() : View {

        $archives = $this->archiveRepository->allPaginateWithTrashedOnly(5);

        return view('capstone-trash.index')->with([
            'archives' => $archives
        ]);
    }
}
