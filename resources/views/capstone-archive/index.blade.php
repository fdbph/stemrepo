@extends('template.main')

@section("content")
    <div class="page-header">
        <h4 class="mb-3 mb-md-0">
            Document Archives
        </h4>
    </div><!-- /.page-header --><br/>
    <div class="row">
        <div class="card" style="margin-bottom: 10px">
            <div class="card-body">
                <div class="widget-main">
                    <form class="form-search" action="/capstone-archive">
                        <div class="row position-relative">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="mb-3">
                                        <label class="form-label">Search:</label>
                                        <input name="search" type="text" class="form-control"/>
                                    </div>
                                </div><!-- Col -->
                                <div class="col-sm-3">
                                    <div class="mb-3">
                                        <label class="form-label">Type:</label>
                                        <select class="form-control" name="type" id=""
                                                style="margin-left: 10px; margin-right: 10px">
                                            <option value="title">Title</option>
                                            <option value="description">Description</option>
                                            <option value="code">Course</option>
                                            <option value="student_name">Researcher</option>
                                        </select>

                                    </div>

                                </div><!-- Col -->
                                <div class="col-sm-3">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="mb-3">
                                        <button class="btn btn-info">Search</button>
                                    </div>
                                </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <div class="row">

        {{--        <div class="col-xs-12">--}}
        @include('template.alert')

        <!-- PAGE CONTENT BEGINS -->
        <div class="row">

            {{--                <div class="col-xs-1"></div>--}}
            <div class="col-xs-12">
                <p>
                    <a class="btn btn-xs btn-success" href="/capstone-archive/create">
                        <i class="ace-icon fa fa-plus-square bigger-120"></i> &nbsp; Add Archives
                    </a>
                </p>


                <br> <br>

                <table id="simple-table" class="table  table-bordered table-hover">
                    <thead>
                    <tr>

                        <th style="text-align: center">Title</th>
                        <th style="text-align: center">Description</th>
                        <th style="text-align: center">Course</th>
                        <th style="text-align: center">School Year</th>
                        <th style="text-align: center">Document</th>
                        <th style="text-align: center">Researcher</th>
                        <th style="text-align: center">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($archives as $archive )
                        <tr class="text-center">

                            <td>{{ $archive->getTitle() }}</td>
                            <td>{{ $archive->getDescription() }}</td>
                            <td>{{ $archive->getCourseCode() }}</td>
                            <td>{{ $archive->getSchoolYear() }}</td>
                            <td>{!!  $archive->ellipsisFileName() !!} </td>
                            <td>{!!  $archive->getResearcherName() !!} </td>
                            <td>
                                <a class="btn btn-xs btn-info" href="/capstone-archive/{{$archive->id}}">
                                    <i class="ace-icon fa fa-pencil bigger-120"></i> &nbsp; Edit
                                </a>
                                <button id="{{$archive->id}}" class="btn btn-xs btn-danger button_delete">
                                    <i class="ace-icon fa fa-trash-o bigger-120"></i> &nbsp; Delete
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
                        url: `capstone-archive/${id}`,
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


