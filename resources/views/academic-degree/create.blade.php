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
                            <h6 class="card-title">Add New Academic Program</h6>
                            {!! Form::open(['url' => 'academic-degree', 'method' => 'post' , 'enctype' => 'multipart/form-data']) !!}

                            <div class="row mb-4">
                                <label for="exampleInputUsername2"
                                       class="col-sm-3 col-form-label">Date of Offering:</label>
                                <div class="col-sm-8">
                                    {{ Form::date('date_of_offering', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Degree Type:</label>
                                <div class="col-sm-8">
                                    {{ Form::select('degree', degree_types(), null,
                                        ['placeholder' => 'Select Type', 'class' => 'form-control'])  }}
                                </div>
                            </div>
                            <div class="row mb-4">
                                <label for="exampleInputUsername2"
                                       class="col-sm-3 col-form-label">Field of Study:</label>
                                <div class="col-sm-8">
                                    {{ Form::select('field_of_study', $field_of_studies, null,
                                        ['placeholder' => '--- Select ---', 'class' => 'form-control'])  }}
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="exampleInputUsername2"
                                       class="col-sm-3 col-form-label">Abbreviations:</label>
                                <div class="col-sm-8">
                                    {{ Form::text('abbrevs', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Program:</label>
                                <div class="col-sm-8">
                                    {{ Form::text('program', null, ['class' => 'form-control']) }}
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="exampleInputUsername2"
                                       class="col-sm-3 col-form-label">Level of Accreditation:</label>
                                <div class="col-sm-8">
                                    {{ Form::select('level_of_accreditation', $level_of_accreditations, "N/A",
                                           ['placeholder' => '--- Select ---', 'class' => 'form-control'])  }}
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="exampleInputUsername2"
                                       class="col-sm-3 col-form-label">Program Chair:</label>
                                <div class="col-sm-8">
                                    {{ Form::select('program_chair', $faculties, null,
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
                                <button type="submit" class="btn btn-sm btn-success">
                                    <!-- https://feathericons.dev/?search=plus-square&iconset=feather -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20"
                                         class="main-grid-item-icon" fill="none" stroke="currentColor"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <rect height="18" rx="2" ry="2" width="18" x="3" y="3"/>
                                        <line x1="12" x2="12" y1="8" y2="16"/>
                                        <line x1="8" x2="16" y1="12" y2="12"/>
                                    </svg>&nbsp;Save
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
