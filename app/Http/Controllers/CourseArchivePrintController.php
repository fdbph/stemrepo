<?php

    namespace App\Http\Controllers;

    use App\Models\CapstoneArchive;
    use App\Models\Course;
    use Illuminate\Http\Request;

    class CourseArchivePrintController extends Controller
    {
        public function show($code) {

            $course = Course::where('code', $code)->first();

            if (!$course) return redirect('/course-reports')->with('alert-danger', 'Course not exists');

            $archives = CapstoneArchive::where('course_id', $course->id)->get();



            return view('reports.print_archive_courses')->with([
                'archives' => $archives,
                'course' => $course
            ]);
        }
    }
