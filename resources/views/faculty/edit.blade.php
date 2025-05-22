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
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2"
                             fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        &nbsp; Back</a>
                    <div class="card">
                        <div class="card-body">
                            @include('template.alert')

                            <h6 class="card-title">Update Faculty Information</h6>

                            {!! Form::open([ 'url' => 'faculty/' . $faculty->id, 'method' => 'PUT' ]) !!}

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Date Hired in the
                                    Graduate School:</label>
                                <div class="col-sm-9">
                                    {{ Form::date('employment_date', $faculty->employment_date, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">ID Number:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('id_number', $faculty->id_number, ['class' => 'form-control']) }}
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
                                    {!! Form::select('degree', $degrees, $faculty->department_id ,[ 'class' => 'form-control'] ) !!}
                                </div>
                            </div>


                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Email
                                    Address:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('email_address', $faculty->email_address, ['class' => 'form-control']) }}
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Contact Number:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('contact_number', $faculty->contact_number, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">First Name:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('firstname', $faculty->firstname, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Middle Name:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('middlename', $faculty->middlename, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Last Name:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('lastname', $faculty->lastname, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Suffix:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('suffix', $faculty->suffix, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Date of
                                    Birth:</label>
                                <div class="col-sm-9">
                                    {{ Form::date('date_of_birth', $faculty->date_of_birth, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Gender:</label>
                                <div class="col-sm-9">
                                    {!! Form::select('gender', genders(), $faculty->gender ,[ 'class' => 'form-control'] ) !!}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Civil Status:</label>
                                <div class="col-sm-9">
                                    {!! Form::select('civil_status', civil_status(), $faculty->civil_status ,[ 'class' => 'form-control'] ) !!}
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
