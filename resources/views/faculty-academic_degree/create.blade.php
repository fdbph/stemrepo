@extends('template.main')

@section("content")

    <div class="row">

        <div class="col-xs-12">

            <!-- PAGE CONTENT BEGINS -->
            <div class="row">

                <div class="col-md-2"></div>

                <div class="col-md-8 grid-margin stretch-card">

                    <div class="card">
                        <div class="card-body">
                            @include('template.alert')
                            <a class="btn btn-success mb-3" onclick="history.back()">Back </a>
                            <h6 class="card-title">Add Academic Program</h6>
                            {!! Form::open([ 'url' => 'faculty-academic-degree?faculty_id=' . $id, 'method' => 'POST' ]) !!}

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Academic
                                    Degree:</label>
                                <div class="col-sm-9">
                                    {!! Form::select('degree', $degrees, null ,[ 'class' => 'form-control'] ) !!}
                                </div>
                            </div>


                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Major:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('major', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Institution:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('institution', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Year
                                    Graduated:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('year_graduated', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Academic Honor
                                    Recieved (optional):</label>
                                <div class="col-sm-9">
                                    {{ Form::text('academic_honor', null, ['class' => 'form-control']) }}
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
