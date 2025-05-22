@extends('template.main')

@section("content")

    <div class="page-header">
        <h4 class="mb-3 mb-md-0">
            Create New User Record
        </h4>
    </div><!-- /.page-header --><br/>


    <div class="row">

        <div class="col-xs-12">

            <!-- PAGE CONTENT BEGINS -->
            <div class="row">
                <div class="col-sm-3"></div>
                <div class="col-xs-12 col-sm-4">

                    {!! Form::open(['url' => 'users', 'method' => 'POST']) !!}
                    <div class="widget-box">
                        <div class="widget-header">
                        </div>
                        <div class="widget-body" style="display: block;">
                            <div class="widget-main">
                                @include('template.alert')
                                <div>
                                    <label for="form-field-8">Username:</label>
                                    {{ Form::text('username', null, ['class' => 'form-control']) }}
                                </div>
                                <hr>
                                <div>
                                    <label for="form-field-8">Password:</label>
                                    {{ Form::password('password', ['class' => 'form-control']) }}
                                </div>
                                <hr>
                                <div>
                                    <label for="form-field-8">First Name:</label>
                                    {{ Form::text('firstname', null, ['class' => 'form-control']) }}
                                </div>
                                <hr>
                                <div>
                                    <label for="form-field-8">Last Name::</label>
                                    {{ Form::text('lastname', null, ['class' => 'form-control']) }}
                                </div>
                                <hr>
                                <div>
                                    <label for="form-field-8">Role:</label>
                                    {{ Form::select('role', listOfRoles(), null,
	                                    ['placeholder' => 'Select Role', 'class' => 'form-control'])
	                                }}
                                </div>
                                <hr>
                                <div class="text-center">
                                    <hr>
                                    {{ Form::button('<i class="fa fa-plus"></i>&nbsp;Submit', ['type' => 'submit', 'class' => 'btn btn-success'] )  }}
                                </div>
                            </div>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>

@endsection
