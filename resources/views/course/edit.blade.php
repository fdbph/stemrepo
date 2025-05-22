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
                            <h6 class="card-title">Update Department Record</h6>
                            {!! Form::open(['url' => "course/{$course->id}", 'method' => 'put']) !!}

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Code:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('code', $course->code, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Description:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('description', $course->description, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Document Type:</label>
                                <div class="col-sm-9">
                                    {{ Form::select('document_type', $document_types, $course->document_type,
                                        ['placeholder' => 'Select Type', 'class' => 'form-control'])  }}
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
