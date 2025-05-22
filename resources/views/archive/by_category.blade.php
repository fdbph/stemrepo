@extends('template.main')

@section("content")
    <div class="page-header">
        <h4 class="mb-3 mb-md-0">
            Document Archives
        </h4>
    </div><!-- /.page-header --><br/>
    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="d-grid gap-2">
                @foreach(uploadTypes() as $key => $value)
                    <a href="/archive/?doc_type={{$key}}" type="button" class="btn btn-light">{{$value}}</a>
                @endforeach
                {{--                <button type="button" class="btn btn-primary">View All Archives</button>--}}
            </div>
        </div>


    </div>

@endsection


