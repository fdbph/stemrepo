<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RedirectToGroupController extends Controller
{
    public function show($id) {

        $member = DB::table('capstone_members')->where([
            'student_id' => $id
        ])->first();

        if (!$member) {
            return redirect('student')->with(
                'alert-danger',
                'Student has no group.'
            );
        }

        return redirect()->to('/capstone-member?archive-id=' .$member->archive_id );



    }
}
