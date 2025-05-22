<?php

    namespace App\Http\Controllers;

    use App\Models\AuditTrail;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Session;

    class AuditTrailController extends Controller
    {
        public function index()
        {
            $audit_trails = AuditTrail::orderBy('created_at', 'DESC')->paginate(5);

            return view('audit-trail.index')->with([
                'audit_trails' => $audit_trails->items(),
                'paginate'     => $audit_trails->links()
            ]);
        }


        public function destroy($id)
        {
            AuditTrail::destroy($id);

            Session::flash('alert-danger', 'Record has been has been deleted successfully.');

            return response()->json([
                'success' => true
            ]);


        }
    }
