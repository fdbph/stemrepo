@extends('template.main')

@section("content")
    <div class="page-header">
        <h4 class="mb-3 mb-md-0">
            Academic Program
        </h4>
    </div><!-- /.page-header --><br/>

    <div class="row">


        <!-- PAGE CONTENT BEGINS -->
        <div class="row">

            {{--                <div class="col-xs-1"></div>--}}
            <div class="col-xs-12">
                <div class="mb-3">

                    <a href="/academic-degree/create" class="btn btn-xs btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"
                             class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round"
                             stroke-linejoin="round" stroke-width="2">
                            <rect height="18" rx="2" ry="2" width="18" x="3" y="3"/>
                            <line x1="12" x2="12" y1="8" y2="16"/>
                            <line x1="8" x2="16" y1="12" y2="12"/>
                        </svg> &nbsp;
                        Add New Program
                    </a>


                </div>

                            @include('template.alert')


                            <table id="simple-table" class="table  table-bordered table-hover">
                                <thead>
                                <tr>

                                    <th style="text-align: center">Date of Offering</th>
                                    <th style="text-align: center">Field of Study</th>
                                    <th style="text-align: center">Program</th>
                                    <th style="text-align: center">Level Of Accreditation</th>
                        <th style="text-align: center">Program Chair</th>
                        <th style="text-align: center">View Curriculum </th>
                        <th style="text-align: center">Action</th>
                    </tr>
                    </thead>
                    <tbody>

                    @foreach($academic_degrees as $degree )
                         <?php $course = $degree->getCourseOffered() ?>
                        <tr class="text-center">
                            <td>{{$course->dateOfferingReadable()}}</td>
                            <td>{{$degree->getDepartment()}}</td>
                            <td>{{$course->getDescription()}}</td>
                            <td>{{$course->getLevelOfAccreditationReadable()}}</td>
                            <td>{{$course->getProgramChairCompleteName()}}</td>
                            <td>
                                @if($course->hasProspectus())
                                    <a  href="{{$course->getProspectusLink()}}" id="{{$course->getId()}}" class="btn btn-xs btn-warning">

                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" class="main-grid-item-icon" data-darkreader-inline-stroke="" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" style="--darkreader-inline-stroke: currentColor;">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                            <polyline points="14 2 14 8 20 8" />
                                            <line x1="16" x2="8" y1="13" y2="13" />
                                            <line x1="16" x2="8" y1="17" y2="17" />
                                            <polyline points="10 9 9 9 8 9" />
                                        </svg>
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                <a class="btn btn-xs btn-info" href="/academic-degree/{{$course->getId()}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                         height="10"
                                         class="main-grid-item-icon" fill="none" stroke="currentColor"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
                                    </svg>

                                </a>
                                <button id="{{$course->getId()}}" class="btn btn-xs btn-danger button_delete">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                         height="10"
                                         class="main-grid-item-icon" fill="none" stroke="currentColor"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path
                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        <line x1="10" x2="10" y1="11" y2="17"/>
                                        <line x1="14" x2="14" y1="11" y2="17"/>
                                    </svg>

                                </button>

                            </td>
                        </tr>

                    @endforeach

                    </tbody>


                </table>
                <br/>
                <div class="d-flex justify-content-center text-center">
                    {!! $paginate !!}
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
                        url: `/academic-degree/${id}`,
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
            });
        });
    </script>

@endpush


