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
                            <h6 class="card-title">Update Subject</h6>
                            {!! Form::open(['url' => "subject/{$subject->getId()}", 'method' => 'PUT']) !!}


                            <div class="row mb-3">
                                <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Academic Program:</label>
                                <div class="col-sm-9">
                                    {{ Form::select('academic_program', $programs,$subject->getCourse()->getId(), ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Code:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('code', $subject->getCode(), ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Description:</label>
                                <div class="col-sm-9">
                                    {{ Form::text('description', $subject->getDescription(), ['class' => 'form-control']) }}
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
