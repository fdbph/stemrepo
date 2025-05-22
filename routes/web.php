<?php

    use Illuminate\Support\Facades\Route;

    /*
    |--------------------------------------------------------------------------
    | Web Routes
    |--------------------------------------------------------------------------
    |
    | Here is where you can register web routes for your application. These
    | routes are loaded by the RouteServiceProvider within a group which
    | contains the "web" middleware group. Now create something great!
    |
    */




    Route::middleware('auth')->namespace('App\Http\Controllers')->group(function () {

        Route::resource('subject', 'SubjectController');

        Route::get('/backup', 'BackupController@index');

        Route::get('dashboard', 'DashboardController@index');

        Route::resource('course', 'CourseController');

        Route::resource('dept-coordinator', 'DeptCoordinatorController');

        Route::resource('capstone-archive', 'CapstoneArchiveController');

        Route::resource('capstone-member', 'CapstoneMemberController');

        Route::resource('student', 'StudentController');

        Route::resource('student-academic-milestone', 'StudentAcademicMilestoneController');

        Route::get('logout', 'LogoutController@destroy');

        Route::get('redirect-to-group/{id}', 'RedirectToGroupController@show');

        Route::resource('users', 'UserController');

        Route::resource('capstone-trash', 'CapstoneArchiveTrashController');


        Route::get('/course-archive-print/{code}', 'CourseArchivePrintController@show');

        Route::resource('/archive', 'ArchiveController');

        Route::get('/archive-list', 'ArchiveListController@index');

        Route::resource('/faculty', 'FacultyController');
        Route::resource('/faculty-info', 'FacultyInfoController');
        Route::resource('/faculty-subject-assign', 'FacultySubjectAssignController');
        Route::get('/faculty-info-print', 'FacultyInfoController@print');
        Route::resource('/faculty-academic-degree', 'FacultyAcademicDegreeController');
        Route::resource('/faculty-research', 'FacultyResearchController');
        Route::post('/faculty-research-title', 'FacultyResearchTitleController@create');
        Route::post('/faculty-research-info', 'FacultyResearchPublicationInfoController@store');
        Route::post('/faculty-research-presentation', 'FacultyResearchPresentationController@store');
        Route::resource('academic-degree', 'AcademicDegreeController');
        Route::resource('/field-of-study', 'FieldOfStudyController');


        Route::resource(
            'faculty-professional-membership',
            'FacultyProfessionalMembershipController'
        );

        Route::resource(
            'faculty-training-seminar',
            'FacultyTrainingSeminarController'
        );

        Route::prefix('/report')->group(function () {

            Route::get('/', 'ReportController@index');

            Route::get('course', 'CourseReportController@index');

            Route::get('student-list', 'ReportStudentListController@index');
            Route::get('faculty-list', 'ReportFacultyListController@index');
            Route::get('department-list', 'ReportDepartmentListController@index');

        });


        Route::get('/logout', 'AuthController@logout');

    });


    Route::namespace('App\Http\Controllers')->group(function () {

        Route::get('login', 'LoginController@index');

        Route::get('/', 'LoginController@index');

        Route::post('login', 'AuthController@login');

        Route::get('/audit-trail', 'AuditTrailController@index');
        Route::delete('/audit-trail/{id}', 'AuditTrailController@destroy');

        Route::post('profile-pic/faculty', 'UploadImageController@facultyProfile');
        Route::post('profile-pic/student', 'UploadImageController@studentProfile');

        Route::post('student/research', 'StudentResearchController@create');
        Route::post('student/publication', 'StudentPublicationController@create');
        Route::post('student/presentation', 'StudentResearchPresentationController@create');
        Route::get('/student-info-print', 'StudentController@print');

    });

