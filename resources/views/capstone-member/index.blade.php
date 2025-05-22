@extends('template.main')

@section("content")
    <div class="page-header">
        <h1>
           Members of {{$archive->getTitle()}}
        </h1>
    </div><!-- /.page-header -->

    <div class="row">

        <div class="col-xs-12">

            <!-- PAGE CONTENT BEGINS -->
            <div class="row">

                {{--                <div class="col-xs-1"></div>--}}
                <div class="col-xs-12">
                    <p>
                        <a class="btn btn-xs btn-success" href="/capstone-member/create?archive-id={{$archive->id}}">
                            <i class="ace-icon fa fa-plus-square bigger-120"></i> &nbsp; Add Members
                        </a>
                    </p>
                    @include('template.alert')
                    <table id="simple-table" class="table  table-bordered table-hover">
                        <thead>
                        <tr>

                            <th style="text-align: center">Complete name</th>
                            <th style="text-align: center">Course</th>
                            <th style="text-align: center">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($members as $member )
                            <tr class="text-center">

                                <td>
                                    {{$member->studentCompleteName()}}
                                </td>
                                <td>
                                    {{$member->studentCourse()}}
                                </td>
                                <td>
                                    <button id="{{$member->id}}" class="btn btn-xs btn-danger button_delete">
                                        <i class="ace-icon fa fa-trash-o bigger-120"></i> &nbsp; Remove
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
        </div>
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
                        url: `capstone-member/${id}`,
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


