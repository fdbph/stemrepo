@extends('template.main')

@section("content")

    <div class="row">
        <div class="col-md-12 stretch-card">
            <div class="card">
                <div class="card-body">

                    <h6 class="card-title">Add New Student: </h6>
                    @include('template.alert')
                    {!! Form::open([ 'url' => 'student', 'method' => 'POST' ]) !!}

                    <div class="row mb-3">
                        <label for="exampleInputUsername2" class="col-sm-2 col-form-label">Academic Year:</label>
                        <div class="col-sm-2">
                            {!!   Form::select('academic_year', $academic_years,
                                  null,
                                 ['class' => 'form-control'])
                                 !!}
                        </div>

                        <label for="exampleInputUsername2" class="col-sm-1 col-form-label">Semester:</label>
                        <div class="col-sm-2">
                            {!!   Form::select('semester', $semesters,
                                  null,
                                 ['class' => 'form-control'])
                                 !!}
                        </div>
                    </div>


                    <div class="row mb-3">
                        <label for="exampleInputUsername2" class="col-sm-2 col-form-label">Degree:</label>
                        <div class="col-sm-4">
                            {!!   Form::select('course', $courses,
                                  null,
                                 ['class' => 'form-control'])
                                 !!}
                        </div>
                        <label for="exampleInputUsername2" class="col-sm-2 col-form-label">Student Id: </label>
                        <div class="col-sm-4">
                            {{ Form::text('student_id', null, ['class' => 'form-control']) }}
                        </div>
                    </div>




                    <div class="row">
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">First Name</label>
                                {{ Form::text('firstname', null, ['class' => 'form-control']) }}
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Middle Name</label>
                                {{ Form::text('middlename', null, ['class' => 'form-control']) }}
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Last Name</label>
                                {{ Form::text('lastname', null, ['class' => 'form-control']) }}
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Gender:</label>
                                {!!   Form::select('gender', ['male' => 'Male', 'female' => 'Female'],
                                null,
                               ['class' => 'form-control'])
                               !!}
                            </div>
                        </div><!-- Col -->
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Birthdate: </label>
                                {{ Form::date('birthdate', null, ['class' => 'form-control']) }}
                            </div>
                        </div><!-- Col -->
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Contact Number:</label>
                                {{ Form::text('contact_number', null, ['class' => 'form-control']) }}
                            </div>
                        </div><!-- Col -->
                    </div><!-- Row -->
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Religion:</label>
                                {{ Form::text('religion', null, ['class' => 'form-control']) }}
                            </div>
                        </div><!-- Col -->
                        <div class="col-sm-8">
                            <div class="mb-3">
                                <label class="form-label">Address:</label>
                                {{ Form::textarea('address', null, ['class' => 'form-control', 'rows' => '3']) }}
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-sm-5">
                            <div class="mb-3">
                                <label class="form-label">Fathers Name: </label>
                                {{ Form::text('fathers_name', null, ['class' => 'form-control']) }}
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label class="form-label">Occupation:</label>
                                {{ Form::text('father_occupation', null, ['class' => 'form-control']) }}
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-sm-5">
                            <div class="mb-3">
                                <label class="form-label">Mothers Name: </label>
                                {{ Form::text('mothers_name', null, ['class' => 'form-control']) }}
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label class="form-label">Occupation:</label>
                                {{ Form::text('mother_occupation', null, ['class' => 'form-control']) }}
                            </div>
                        </div>

                    </div>


                    {{ Form::button('<i class="fa fa-plus"></i>&nbsp;Submit', ['type' => 'submit', 'class' => 'btn btn-success'] )  }}



                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>



    {{--    <div class="row">--}}

    {{--        <div class="col-xs-12">--}}

    {{--            <!-- PAGE CONTENT BEGINS -->--}}
    {{--            <div class="row">--}}
    {{--                <div class="col-md-3"></div>--}}

    {{--                <div class="col-md-6 grid-margin stretch-card">--}}

    {{--                    <div class="card">--}}
    {{--                        <div class="card-body">--}}
    {{--                            @include('template.alert')--}}
    {{--                            <h6 class="card-title">Create New Student</h6>--}}
    {{--                            {!! Form::open([ 'url' => 'student', 'method' => 'POST' ]) !!}--}}

    {{--                            <div class="row mb-3">--}}
    {{--                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">First Name:</label>--}}
    {{--                                <div class="col-sm-9">--}}
    {{--                                    {{ Form::text('firstname', null, ['class' => 'form-control']) }}--}}
    {{--                                </div>--}}
    {{--                            </div>--}}

    {{--                            <div class="row mb-3">--}}
    {{--                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Middle Name:</label>--}}
    {{--                                <div class="col-sm-9">--}}
    {{--                                    {{ Form::text('middlename', null, ['class' => 'form-control']) }}--}}
    {{--                                </div>--}}
    {{--                            </div>--}}

    {{--                            <div class="row mb-3">--}}
    {{--                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Last Name::</label>--}}
    {{--                                <div class="col-sm-9">--}}
    {{--                                    {{ Form::text('lastname', null, ['class' => 'form-control']) }}--}}
    {{--                                </div>--}}
    {{--                            </div>--}}

    {{--                            <div class="row mb-3">--}}
    {{--                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Course:</label>--}}
    {{--                                <div class="col-sm-9">--}}
    {{--                                    {!!--}}
    {{--                                     Form::select('course_id',--}}
    {{--                                         $courses,--}}
    {{--                                         $courses[0] ?? [],--}}
    {{--                                        [ 'class' => 'form-control']--}}
    {{--                                      )--}}
    {{--                                    !!}--}}
    {{--                                </div>--}}
    {{--                            </div>--}}



    {{--                            <div class="text-center">--}}
    {{--                                <hr>--}}
    {{--                                {{ Form::button('<i class="fa fa-plus"></i>&nbsp;Submit', ['type' => 'submit', 'class' => 'btn btn-success'] )  }} --}}
    {{--                            </div>--}}



    {{--                            {!! Form::close() !!}--}}

    {{--                        </div>--}}
    {{--                    </div>--}}
    {{--                </div>--}}



    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}

@endsection
