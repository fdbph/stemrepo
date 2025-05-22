<?php

    namespace App\Http\Controllers;

    use App\Models\Faculty;
    use App\Models\Student;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\Request;

    class UploadImageController extends Controller
    {
        public function facultyProfile(Request $request): JsonResponse
        {
            $image = $request->file('image');

            $img_name = $image->getClientOriginalName();
            $faculty_id = $request->input('faculty_id');


            Faculty::where(['id' => $faculty_id])->update(['image' => $img_name]);

           $image->move(public_path('profile_pictures'), $img_name);



            return response()->json([
                'success' => true,
                'path' => public_path('profile_pictures')
            ]);
        }


        public function studentProfile(Request $request): JsonResponse
        {
            $image = $request->file('image');

            $img_name = $image->getClientOriginalName();
            $student_id = $request->input('student_id');


            Student::where(['id' => $student_id])->update(['image' => $img_name]);

            $image->move(public_path('profile_pictures'), $img_name);

            return response()->json([
                'success' => true,
                'path' => public_path('profile_pictures')
            ]);
        }


    }
