@extends('template.main')

@section("content")

    <div class="row">

        <div class="col-xs-12">

            <!-- PAGE CONTENT BEGINS -->
            <div class="row">
                <div class="col-md-3"></div>

                <div class="col-md-6 grid-margin stretch-card">

                    <div class="card">
                        <div class="card-body">
                            @include('template.alert')
                            <h6 class="card-title">Create Department Coordinator Record</h6>
                            {!! Form::open([ 'url' => 'dept-coordinator', 'method' => 'post' ]) !!}

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">First Name:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('firstname', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Last Name::</label>
                                <div class="col-sm-9">
                                    {{ Form::text('lastname', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Username:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('username', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Password:</label>
                                <div class="col-sm-9">
                                    {{ Form::password('password', ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Gender:</label>
                                <div class="col-sm-9">
                                    {!! Form::select('gender', ['male' => 'Male', 'female' => 'Female'], 'male',
                                       [ 'class' => 'form-control'])
                                   !!}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Course Handle:</label>
                                <div class="col-sm-9">
                                    {!!
                                    Form::select('course_id',
                                        $courses,
                                        $courses[0] ?? [],
                                       [ 'class' => 'form-control']
                                     )
                                   !!}
                                </div>
                            </div>


                            <div class="text-center">
                                <hr>
                                {{ Form::button('<i class="fa fa-plus"></i>&nbsp;Submit', ['type' => 'submit', 'class' => 'btn btn-success'] )  }}
                            </div>



                            {!! Form::close() !!}

                        </div>
                    </div>
                </div>



            </div>
        </div>
    </div>

@endsection
