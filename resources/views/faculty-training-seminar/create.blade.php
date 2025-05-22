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
                            <h6 class="card-title">Add Training and Seminars</h6>
                            {!! Form::open([ 'url' => 'faculty-training-seminar?faculty_id=' . $id, 'method' => 'POST' ]) !!}

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Type:</label>
                                <div class="col-sm-9">
                                    {{ Form::select('type',[
                                               'training' => 'Training',
                                               'seminar' => 'Seminar'
]
                                           ,null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Title:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('theme', null, ['class' => 'form-control']) }}
                                </div>
                            </div>


                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Organizer:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('organizer', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Venue:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('venue', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-5">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Year:</label>
                                <div class="col-sm-3">
                                    <label for="exampleInputUsername2" class="col-form-label">From:</label>
                                    {{ Form::date('from', null, ['class' => 'form-control'])  }}
                                </div>
                                <div class="col-sm-3">
                                    <label for="exampleInputUsername2" class="col-form-label">To:</label>
                                    {{ Form::date('to', null, ['class' => 'form-control'])  }}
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
