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
                            <a class="btn btn-success mb-3" onclick="history.back()">
                                <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polygon points="19 20 9 12 19 4 19 20"></polygon><line x1="5" y1="19" x2="5" y2="5"></line></svg>
                                &nbsp;
                                Back </a>
                            <h6 class="card-title">Add Training and Seminars</h6>
                            {!! Form::open([ 'url' => 'faculty-training-seminar/'.$training_seminar->id.'?faculty_id=' . $id, 'method' => 'PUT' ]) !!}

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Type:</label>
                                <div class="col-sm-9">
                                    {{ Form::select('type',[
                                               'training' => 'Training',
                                               'seminar' => 'Seminar'
]
                                           ,$training_seminar->type, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Title:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('theme', $training_seminar->theme, ['class' => 'form-control']) }}
                                </div>
                            </div>


                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Organizer:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('organizer', $training_seminar->organizer, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Venue:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('venue', $training_seminar->venue, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-5">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Year:</label>
                                <div class="col-sm-3">
                                    <label for="exampleInputUsername2" class="col-form-label">From:</label>
                                    {{ Form::date('from', $training_seminar->from, ['class' => 'form-control'])  }}
                                </div>
                                <div class="col-sm-3">
                                    <label for="exampleInputUsername2" class="col-form-label">To:</label>
                                    {{ Form::date('to', $training_seminar->to, ['class' => 'form-control'])  }}
                                </div>
                            </div>

                            <div class="text-center">
                                <hr>
                                <button class="btn btn-info">
                                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    Update
                                </button>
                            </div>


                            {!! Form::close() !!}

                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

@endsection
