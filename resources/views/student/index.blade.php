@extends('template.main')

@section("content")
    <div class="page-header">
        <h4 class="mb-3 mb-md-0">
            Student Information
        </h4>
    </div><!-- /.page-header --><br/>

    <div class="row">

        {{--        <div class="col-xs-12">--}}
        @include('template.alert')


        <div class="row">


            <div class="row">


                {{--                <div class="col-xs-1"></div>--}}
                <div class="col-xs-12">
                    <p>
                        <a class="btn btn-xs btn-success" href="/student/create">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"
                                 class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round"
                                 stroke-linejoin="round" stroke-width="2">
                                <rect height="18" rx="2" ry="2" width="18" x="3" y="3"/>
                                <line x1="12" x2="12" y1="8" y2="16"/>
                                <line x1="8" x2="16" y1="12" y2="12"/>
                            </svg> &nbsp;
                            Add Student
                        </a>
                    </p>

                    <div class="card-body">
                        <div class="widget-main">
                            <form class="form-search" action="/student">
                                <div class="row position-relative">
                                    <div class="row">
                                        <div class="col-sm-6"></div>
                                        <div class="col-sm-3">
                                            <div class="mb-3">
                                                <label class="form-label">Filter By School Year:</label>

                                                {!! Form::select('school_year',
                                                $school_years,
                                                null,
                                                ['class' => 'form-control']);
                                                !!}

                                            </div>
                                        </div><!-- Col -->
                                        <div class="col-sm-3">
                                            <label class="form-label">&nbsp;</label>
                                            <div class="mb-3">
                                                <button class="btn btn-info btn-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                         width="15"
                                                         height="15" class="main-grid-item-icon" fill="none"
                                                         stroke="currentColor" stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         stroke-width="2">
                                                        <circle cx="11" cy="11" r="8"/>
                                                        <line x1="21" x2="16.65" y1="21" y2="16.65"/>
                                                    </svg>&nbsp;
                                                    Search
                                                </button>
                                                <a href="/student/" class="btn btn-primary btn-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                         width="15"
                                                         height="15" class="main-grid-item-icon" fill="none"
                                                         stroke="currentColor" stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         stroke-width="2">
                                                        <polyline points="1 4 1 10 7 10"/>
                                                        <polyline points="23 20 23 14 17 14"/>
                                                        <path
                                                            d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15"/>
                                                    </svg>
                                                    Reset
                                                </a>
                                            </div>
                                        </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>


            <br> <br>

            <table id="simple-table" class="table  table-bordered table-hover">
                <thead>
                <tr>
                    <th>Image</th>
                    <th style="text-align: center">Student Complete Name</th>
                    <th style="text-align: center">Program</th>
                    <th style="text-align: center">School Year</th>
                    <th></th>
                    <th style="text-align: center">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($students as $student )
                    <tr class="text-center">
                        <td>
                            <div class="d-flex align-items-center hover-pointer">
                                <img class="img-xs rounded-circle" src="{{$student->getImageLink()}}">
                            </div>
                        </td>
                        <td>{{$student->completeName()}}</td>
                        <td>{{$student->getCourseCode()}}</td>
                        <td>{{$student->getSchoolYear()}}</td>
                        <td>
                            <a class="btn btn-xs btn-primary" href="/student-academic-milestone?student-id={{$student->id}}">
                                <svg viewBox="0 0 24 24" width="15" height="15" stroke="currentColor" stroke-width="2"
                                     fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                Academic Milestone
                            </a>


                            {{--                            <a href="/archive-list?owner-id={{$student->user_id}}&type=student"--}}
                            {{--                               class="btn btn-xs btn-primary">--}}
                            {{--                                <!-- https://feathericons.dev/?search=eye&iconset=feather -->--}}
                            {{--                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"--}}
                            {{--                                     class="main-grid-item-icon" fill="none" stroke="currentColor"--}}
                            {{--                                     stroke-linecap="round" stroke-linejoin="round" stroke-width="2">--}}
                            {{--                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>--}}
                            {{--                                    <circle cx="12" cy="12" r="3"/>--}}
                            {{--                                </svg> &nbsp; Show Archives--}}
                            {{--                            </a>--}}
                        </td>
                        <td>
                            <a class="btn btn-xs btn-info" href="/student/{{$student->id}}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"
                                     class="main-grid-item-icon" fill="none" stroke="currentColor"
                                     stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                View Info
                            </a>
                            <button id="{{$student->id}}" class="btn btn-xs btn-danger button_delete">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"
                                     class="main-grid-item-icon" fill="none" stroke="currentColor"
                                     stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path
                                        d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    <line x1="10" x2="10" y1="11" y2="17"/>
                                    <line x1="14" x2="14" y1="11" y2="17"/>
                                </svg>&nbsp;

                            </button>

                        </td>
                    </tr>
                @endforeach

                </tbody>


            </table>
            <div class="d-flex justify-content-center text-center">
                {!! $students->links() !!}
            </div>
        </div>
    </div>
    {{--        </div>--}}
    </div>

@endsection
@push("scripts")

    <script>
        $(document).ready(function () {
            console.log("test");
            $(".button_delete").click(function () {
                if (confirm("Are you sure you want to delete this?")) {
                    let id = $(this).attr("id");
                    $.ajax({
                        url: `student/${id}`,
                        type: 'DELETE',
                        data: {
                            "_token": "{{ csrf_token() }}",
                        },
                        success: function (result) {
                            location.reload();
                        }
                    });
                } else {
                    return false;
                }
                s
            });
        });
    </script>

@endpush
