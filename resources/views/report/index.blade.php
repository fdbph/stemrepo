@extends('template.main')

@section("content")

    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="d-grid gap-2">
                <a href="/report/student-list" type="button" class="btn btn-primary">
                   Students Information
                </a>
                <a href="/report/faculty-list" type="button" class="btn btn-primary">
                    Faculty Information
                </a>
                <a href="/report/department-list" type="button" class="btn btn-primary">
                    List of All Department
                </a>


            </div>
        </div>


    </div>


@endsection
