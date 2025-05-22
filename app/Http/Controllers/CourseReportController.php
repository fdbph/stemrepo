<?php

    namespace App\Http\Controllers;

    use App\Models\Course;
    use App\Services\CourseColorService;
    use Illuminate\Http\Request;
    use Illuminate\View\View;

    class CourseReportController extends Controller
    {

        protected CourseColorService $courseColorService;


        public function __construct(CourseColorService $courseColorService)
        {
            $this->courseColorService = $courseColorService;
        }


        public function index(): View
        {
            $courses = [];
            foreach (Course::all() as $i => $course) {
                $courses[] = (object)[
                    'color'       => $this->courseColorService->buttonCourseColor($course->code),
                    'description' => $course->description,
                    'code'        => $course->code
                ];
            }

            return view('reports.show_courses')->with([
                'courses' => $courses
            ]);
        }
    }
