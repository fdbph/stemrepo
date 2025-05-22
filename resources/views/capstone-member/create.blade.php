@extends('template.main')

@section("content")

    <div class="page-header">
        <h1>Add member in {{$archive->getTitle()}}</h1>
    </div><!-- /.page-header -->

    <div class="row">

        <div class="col-xs-12">

            <!-- PAGE CONTENT BEGINS -->
            <div class="row">
                <div class="col-sm-3"></div>
                <div class="col-xs-12 col-sm-4">
                    {!! Form::open(['url' => 'capstone-member?archive-id=' . $archive->id, 'method' => 'POST', 'enctype' => 'multipart/form-data']) !!}
                    <div class="widget-box">
                        <div class="widget-header">
                        </div>
                        <div class="widget-body" style="display: block;">
                            <div class="widget-main">
                                @include('template.alert')
                                <div>
                                    <label for="form-field-8">Select Student:</label>
                                    {{ Form::select('student_id', $students, null, ['class' => 'form-control']) }}
                                </div>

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
