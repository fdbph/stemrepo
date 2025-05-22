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
                            <h6 class="card-title">Update Faculty Record</h6>
                            {!! Form::open([ 'url' => "faculty/{$faculty->id}", 'method' => 'PUT' ]) !!}


                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">ID Number:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('id_number', $faculty->id_number, ['class' => 'form-control']) }}
                                </div>
                            </div>


                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">First Name:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('firstname', $faculty->firstname, ['class' => 'form-control']) }}
                                </div>
                            </div>


                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Last Name::</label>
                                <div class="col-sm-9">
                                    {{ Form::text('lastname', $faculty->lastname, ['class' => 'form-control']) }}
                                </div>
                            </div>


                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Department:</label>
                                <div class="col-sm-9">
                                    {!! Form::select('department', $departments, $faculty->department_id ,[ 'class' => 'form-control'] ) !!}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Academic
                                    Degree:</label>
                                <div class="col-sm-9">
                                    {!! Form::select('degree', $degrees, null ,[ 'class' => 'form-control'] ) !!}
                                </div>
                            </div>


                            <div class="text-center">
                                <hr>
                                {{ Form::button('<i class="fa fa-plus"></i>&nbsp;Update', ['type' => 'submit', 'class' => 'btn btn-info'] )  }}
                            </div>


                            {!! Form::close() !!}

                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

@endsection
