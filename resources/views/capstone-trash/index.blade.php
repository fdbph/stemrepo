@extends('template.main')

@section("content")
    <div class="page-header">
        <h4 class="mb-3 mb-md-0">
            Deleted Document Archives
        </h4>
    </div><!-- /.page-header --><br/>

    <div class="row">

        {{--        <div class="col-xs-12">--}}
        @include('template.alert')

        <!-- PAGE CONTENT BEGINS -->
        <div class="row">

            {{--                <div class="col-xs-1"></div>--}}
            <div class="col-xs-12">
                <br> <br>

                <table id="simple-table" class="table  table-bordered table-hover">
                    <thead>
                    <tr>
                        <th style="text-align: center">Title</th>
                        <th style="text-align: center">Description</th>
                        <th style="text-align: center">Document</th>
                        <th style="text-align: center">Researcher</th>
                        <th style="text-align: center">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($archives as $ar )
                        <tr class="text-center">
                            <td>{{ $ar->getTitle() }}</td>
                            <td>{{ $ar->getDescription() }}</td>
                            <td>{!!$ar->ellipsisFileName() !!} </td>
                            <td>{!!$ar->getResearcherName() !!}</td>

                            <td>

                                <button id="{{$ar->id}}" class="btn btn-xs btn-info button_delete">
                                    <i class="ace-icon fa fa-undo bigger-120"></i> &nbsp;Restore
                                </button>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>


                </table>
                <div class="d-flex justify-content-center text-center">
                    {!! $archives->links() !!}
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
                if (confirm("This record will be restore in capstone archives?")) {
                    let id = $(this).attr("id");
                    $.ajax({
                        url: `capstone-trash/${id}`,
                        type: 'PUT',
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
