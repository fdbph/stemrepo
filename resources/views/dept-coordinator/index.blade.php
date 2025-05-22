@extends('template.main')

@section("content")
    <div class="page-header">
        <h4 class="mb-3 mb-md-0">
            Department Coordinator Information
        </h4>
    </div><!-- /.page-header --><br/>

    <div class="row">

        {{--        <div class="col-xs-12">--}}
        @include('template.alert')

        <!-- PAGE CONTENT BEGINS -->
        <div class="row">

            {{--                <div class="col-xs-1"></div>--}}
            <div class="col-xs-12">
                <p>
                    <a class="btn btn-xs btn-success" href="/dept-coordinator/create">
                        <i class="ace-icon fa fa-plus-square bigger-120"></i> &nbsp; Create New Record
                    </a>
                </p>

                <br> <br>

                <table id="simple-table" class="table  table-bordered table-hover">
                    <thead>
                    <tr>
                        <th style="text-align: center">Complete Name</th>
                        <th style="text-align: center">Course Handle</th>
                        <th style="text-align: center">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($coordinators as $coor )
                        <tr class="text-center">
                            <td>{{$coor->getCompleteNameWithAbbr()}}</td>
                            <td>{{$coor->getCourseHandle()}}</td>

                            <td>
                                <a class="btn btn-xs btn-info" href="/dept-coordinator/{{$coor->id}}">
                                    <i class="ace-icon fa fa-pencil bigger-120"></i> &nbsp; Edit
                                </a>
                                <button id="{{$coor->id}}" class="btn btn-xs btn-danger button_delete">
                                    <i class="ace-icon fa fa-trash-o bigger-120"></i> &nbsp; Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>


                </table>
                <div class="d-flex justify-content-center text-center">
                    {!! $coordinators->links() !!}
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
                        url: `dept-coordinator/${id}`,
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

