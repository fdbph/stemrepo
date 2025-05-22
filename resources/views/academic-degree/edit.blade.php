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
                            <h6 class="card-title">Update Academic Program</h6>
                            {!! Form::open(['url' => 'academic-degree/' . $degree->getId() , 'method' => 'PUT', 'enctype' => 'multipart/form-data']) !!}

                            <div class="row mb-4">
                                <label for="exampleInputUsername2"
                                       class="col-sm-3 col-form-label">Date of Offering:</label>
                                <div class="col-sm-8">
                                    {{ Form::date('date_of_offering', $degree->getDateOfOffering(), ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Degree Type:</label>
                                <div class="col-sm-8">
                                    {{ Form::select('degree', degree_types(), $degree->getDegreeType(),
                                        ['placeholder' => 'Select Type', 'class' => 'form-control'])  }}
                                </div>
                            </div>
                            <div class="row mb-4">
                                <label for="exampleInputUsername2"
                                       class="col-sm-3 col-form-label">Field of Study:</label>
                                <div class="col-sm-8">
                                    {{ Form::select('field_of_study', $field_of_studies, $field_of_study_id,
                                        ['placeholder' => '--- Select ---', 'class' => 'form-control'])  }}
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="exampleInputUsername2"
                                       class="col-sm-3 col-form-label">Abbreviations:</label>
                                <div class="col-sm-8">
                                    {{ Form::text('abbrevs', $degree->getAbbrev(), ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Program:</label>
                                <div class="col-sm-8">
                                    {{ Form::text('program', $degree->getDescription(), ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="exampleInputUsername2"
                                       class="col-sm-3 col-form-label">Level of Accreditation:</label>
                                <div class="col-sm-8">
                                    {{ Form::select('level_of_accreditation', $level_of_accreditations, $degree->getLevelOfAccreditation(),
                                           ['placeholder' => '--- Select ---', 'class' => 'form-control'])  }}
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="exampleInputUsername2"
                                       class="col-sm-3 col-form-label">Program Chair:</label>
                                <div class="col-sm-8">
                                    {{ Form::select('program_chair', $faculties, $degree->getProgramChair()->getId(),
                                           ['placeholder' => '--- Select ---', 'class' => 'form-control'])  }}
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="exampleInputUsername2"
                                       class="col-sm-3 col-form-label">Prospectus:</label>
                                <div class="col-sm-8">
                                    {{ Form::file('prospectus', null, ['class' => 'form-control']) }}
                                </div>
                            </div>



                            <div class="text-center">
                                <hr>
                                <button type="submit" class="btn btn-sm btn-info">
                                    <!-- https://feathericons.dev/?search=plus-square&iconset=feather -->
                                    <!-- https://feathericons.dev/?search=edit&iconset=feather -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                    </svg>
                                    &nbsp;Update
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
