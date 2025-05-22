@extends('template.main')

@section("content")

    <div class="row">

        <div class="col-xs-12">

            <!-- PAGE CONTENT BEGINS -->
            <div class="row">
                <div class="col-md-2">

                </div>

                <div class="col-md-8">
                    <a href="/faculty" class="btn btn-info mb-3">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                        &nbsp; Back</a>
                    <div class="card">
                        <div class="card-body">
                            @include('template.alert')

                            <h6 class="card-title">Add New Faculty</h6>
                            {!! Form::open([ 'url' => 'faculty', 'method' => 'POST' ]) !!}

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Date Hired in the Graduate School:</label>
                                <div class="col-sm-9">
                                    {{ Form::date('employment_date', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">ID Number:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('id_number', null, ['class' => 'form-control']) }}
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

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Email Address:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('email_address', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Contact Number:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('contact_number', null, ['class' => 'form-control']) }}
                                </div>
                            </div>




                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">First Name:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('firstname', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Middle Name:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('middlename', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Last Name:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('lastname', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Suffix:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('suffix', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Date of Birth:</label>
                                <div class="col-sm-9">
                                    {{ Form::date('date_of_birth', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Gender:</label>
                                <div class="col-sm-9">
                                    {!! Form::select('gender', genders(), null ,[ 'class' => 'form-control'] ) !!}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Civil Status:</label>
                                <div class="col-sm-9">
                                    {!! Form::select('civil_status', civil_status(), null ,[ 'class' => 'form-control'] ) !!}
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
