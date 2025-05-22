@extends('template.main')

@section("content")
    <div class="page-header">
        <h4 class="mb-3 mb-md-0">
            List of Subjects
        </h4>
    </div><!-- /.page-header --><br/>

    <div class="row">

        {{--        <div class="col-xs-12">--}}
        @include('template.alert')

        <!-- PAGE CONTENT BEGINS -->
        <div class="row">

            {{--                <div class="col-xs-1"></div>--}}
            <div class="col-xs-5">
                <p>
                    <a class="btn btn-xs btn-success" href="/subject/create">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"
                             class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round"
                             stroke-linejoin="round" stroke-width="2">
                            <rect height="18" rx="2" ry="2" width="18" x="3" y="3"/>
                            <line x1="12" x2="12" y1="8" y2="16"/>
                            <line x1="8" x2="16" y1="12" y2="12"/>
                        </svg> &nbsp;
                        Add Subject
                    </a>
                </p>


                <br> <br>

                <table id="simple-table" class="table  table-bordered table-hover">
                    <thead>
                    <tr>
                        <th style="text-align: center">Academic Program</th>
                        <th style="text-align: center">Subject Code</th>
                        <th style="text-align: center">Description</th>
                        <th style="text-align: center">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($subjects as $subject )
                        @php /** @var $subject \Domain\Aggregate\AcademicDepartment\Entity\Subject */ @endphp

                        <tr class="text-center">
                            <td>{{$subject->getCourse()->getDescription()}}</td>
                            <td>{{$subject->getCode()}}</td>
                            <td>{{$subject->getDescription()}}</td>
                            <td>
                                <a class="btn btn-xs btn-info" href="/subject/{{$subject->getId()}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"
                                         class="main-grid-item-icon" fill="none" stroke="currentColor"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
                                    </svg> &nbsp;
                                    Edit
                                </a>
                                <button id="{{$subject->getId()}}" class="btn btn-xs btn-danger button_delete">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"
                                         class="main-grid-item-icon" fill="none" stroke="currentColor"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path
                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        <line x1="10" x2="10" y1="11" y2="17"/>
                                        <line x1="14" x2="14" y1="11" y2="17"/>
                                    </svg>&nbsp;
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>


                </table>
                <div class="d-flex justify-content-center text-center">
                    {{--                        {!! $courses->links() !!}--}}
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
                        url: `subject/${id}`,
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


