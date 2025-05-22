@extends('template.main')

@section("content")

    <div class="row">

        <div class="col-xs-12">

            <!-- PAGE CONTENT BEGINS -->
            <div class="row">
                <div class="col-md-3"></div>
                <div class="col-md-6 grid-margin stretch-card">
                    @include('template.alert')
                    <div class="card">
                        <div class="card-body">

                            <h6 class="card-title">Create Document Archives</h6>

                            {!! Form::open(['url' => 'capstone-archive', 'method' => 'POST', 'enctype' => 'multipart/form-data']) !!}
                                <div class="row mb-3">
                                    <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Title:</label>
                                    <div class="col-sm-9">
                                        {{ Form::text('title', null, ['class' => 'form-control']) }}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Description</label>
                                    <div class="col-sm-9">
                                    {{ Form::textarea('description', null, [
                                        'class' => 'form-control',
                                         'rows' => 4,
                                         'cols' => 15
                                        ]) }}
                                    </div>

                                </div>
                                <div class="row mb-3">
                                    <label for="exampleInputMobile" class="col-sm-3 col-form-label">Year Start:</label>
                                    <div class="col-sm-9">
                                        {{ Form::number('school_start', null, ['class' => 'form-control']) }}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="exampleInputMobile" class="col-sm-3 col-form-label">Year End:</label>
                                    <div class="col-sm-9">
                                        {{ Form::number('school_end', null, ['class' => 'form-control']) }}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="exampleInputMobile" class="col-sm-3 col-form-label">File:</label>
                                    <div class="col-sm-9">
                                        {{  Form::file('file',['class' => 'form-control', 'accept' => ".pdf"]) }}
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="exampleInputMobile" class="col-sm-3 col-form-label">Researcher Name:</label>
                                    <div class="col-sm-9">
                                        {{ Form::select('student', $students, null,
                                                         ['placeholder' => 'Select Student', 'class' => 'form-control'])  }}
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="exampleInputMobile" class="col-sm-3 col-form-label">Department:</label>
                                    <div class="col-sm-9">
                                        {{ Form::select('course_id', $courses, null,
                	                                    ['placeholder' => 'Select Course', 'class' => 'form-control'])  }}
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
