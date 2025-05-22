@extends('template.main')

@section("content")
    <div class="page-header">
        <h1>
            Print All Document Archives by Department
        </h1>
    </div><!-- /.page-header -->
    <div class="row">
        <div class="col-xs-12">
            <div class="col-xs-3"></div>
            <div class="col-xs-4">
                @foreach($courses as $course)
                <p>
                    <a href="/course-archive-print/{{$course->code}}" class="btn {{$course->color}} btn-block">{{$course->code}}</a>
                </p>
                @endforeach
            </div>

        </div>
    </div>

@endsection



