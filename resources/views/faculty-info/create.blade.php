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
                            <h6 class="card-title">Add New Faculty</h6>
                            {!! Form::open([ 'url' => 'faculty', 'method' => 'POST' ]) !!}


                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">ID Number:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('id_number', null, ['class' => 'form-control']) }}
                                </div>
                            </div>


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
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Department:</label>
                                <div class="col-sm-9">
                                    {!! Form::select('department', $departments, null ,[ 'class' => 'form-control'] ) !!}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Academic Degree:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('degree', null, ['class' => 'form-control']) }}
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
