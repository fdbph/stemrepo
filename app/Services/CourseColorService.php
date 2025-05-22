<?php

	namespace App\Services;

	class CourseColorService
	{

        public function buttonCourseColor(string $course_code) : string {
            switch ($course_code) {
                case "BSIS":
                    return 'btn-success';
                case "BSIT":
                    return 'btn-default';
                case "BSOA":
                    return 'btn-purple';
                default:
                    return 'btn-primary';
            }


        }

        public function setColors(): array
        {
            return [
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)',
                'rgba(156, 101, 237, 0.2)',
                'rgba(177, 93, 117, 0.2)',
                'rgba(109, 131, 210, 0.2)',
                'rgba(85, 74, 243, 0.2)',
                'rgba(196, 40, 70, 0.2)',
                'rgba(46, 126, 38, 0.2)',
                'rgba(94, 84, 185, 0.2)',
                'rgba(122, 110, 12, 0.2)'
            ];
        }

	}
