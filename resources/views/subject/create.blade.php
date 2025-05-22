@php use Domain\Aggregate\AcademicDepartment\Entity\Subject; @endphp
@extends('template.main')
@php /** @var $subject Subject */ @endphp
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
                            <h6 class="card-title">Add New Subject</h6>
                            {!! Form::open(['url' => "subject", 'method' => 'POST']) !!}

                            <div class="row mb-3">
                                <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Academic Program:</label>
                                <div class="col-sm-9">
                                    {{ Form::select('academic_program', $programs,null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Subject Code:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('code', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Description:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('description', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="text-center">
                                <hr>
                                {{ Form::button('<i class="fa fa-plus"></i>&nbsp;Save', ['type' => 'submit', 'class' => 'btn btn-success'] )  }}
                            </div>

                            {!! Form::close() !!}

                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

@endsection
