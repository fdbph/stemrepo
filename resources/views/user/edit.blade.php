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

                            <h6 class="card-title">Update User Record</h6>

                            {!! Form::open(['url' => 'users/' . $user->id, 'method' => 'PUT']) !!}

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Username:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('username', $user->username, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Password:</label>
                                <div class="col-sm-9">
                                    {{ Form::password('password', ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">First Name:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('firstname', $user->UserInfo?->firstname, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Last Name::</label>
                                <div class="col-sm-9">
                                    {{ Form::text('lastname', $user->UserInfo?->lastname, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Role:</label>
                                <div class="col-sm-9">

                                    {{ Form::select('role', listOfRoles(), $user->role,
                                         ['placeholder' => 'Select Role', 'class' => 'form-control'])
                                     }}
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
