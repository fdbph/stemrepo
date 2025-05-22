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
                            <h6 class="card-title">Create Document Archives</h6>
                            @include('template.alert')
                            {!! Form::open(['url' => 'archive', 'method' => 'POST', 'enctype' => 'multipart/form-data']) !!}
                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Filename:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('filename', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Description:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('description', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputMobile" class="col-sm-3 col-form-label">Type:</label>
                                <div class="col-sm-9">
                                    {{ Form::select('type', $types, null,
                                                     ['placeholder' => 'Select Type', 'class' => 'form-control'])  }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputMobile" class="col-sm-3 col-form-label">File Owner:</label>
                                <div class="col-sm-9">
                                    {{ Form::select('file_owner',$file_owners, null,
                                                     ['placeholder' => 'Select Owner', 'class' => 'form-control'])  }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputMobile" class="col-sm-3 col-form-label">File:</label>
                                <div class="col-sm-9">
                                    {{  Form::file('file',['class' => 'form-control', 'accept' => ".pdf"]) }}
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
