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
                            <h6 class="card-title">Update Professional Member</h6>
                            {!! Form::open([ 'url' => 'faculty-professional-membership/'.$id.'?faculty_id=' . $faculty_id, 'method' => 'PUT' ]) !!}
                            ..
                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Title:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('title', $fpm->title, ['class' => 'form-control']) }}
                                </div>
                            </div>


                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Organizer:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('organizer', $fpm->organizer, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Venue:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('venue', $fpm->venue, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Year:</label>
                                <div class="col-sm-2">
                                    <label for="exampleInputUsername2" class="col-form-label">From:</label>
                                    {{ Form::select('from',getYears(),$fpm->year_start, ['class' => 'form-control'])  }}
                                </div>
                                <div class="col-sm-2">
                                    <label for="exampleInputUsername2" class="col-form-label">To:</label>
                                    {{ Form::select('to',getYears(), $fpm->year_end, ['class' => 'form-control'])  }}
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
