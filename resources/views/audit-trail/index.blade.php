@extends('template.main')

@section("content")
    <div class="page-header">
        <h4 class="mb-3 mb-md-0">
            Activity Logs
        </h4>
    </div><!-- /.page-header --><br/>

    <div class="row">

        {{--        <div class="col-xs-12">--}}
        @include('template.alert')

        <!-- PAGE CONTENT BEGINS -->
        <div class="row">

            <div class="col-xs-12">





                <table id="simple-table" class="table  table-bordered table-hover">
                    <thead>
                    <tr>

                        <th style="text-align: center">User</th>
                        <th style="text-align: center">Role</th>
                        <th style="text-align: center">Action</th>
                        <th style="text-align: center">Remove</th>

                    </tr>
                    </thead>
                    <tbody>
                    @foreach($audit_trails as $audit_trail )
                        <tr class="text-center">
                            <td>{{ $audit_trail->getUsername() }}</td>
                            <td>{{$audit_trail->getUserRole() }}</td>
                            <td>{{ $audit_trail->getAction() }}</td>
                            <td>
                                <button id="{{$audit_trail->id}}" class="btn btn-xs btn-danger button_delete">
                                    <i class="ace-icon fa fa-trash-o bigger-120"></i> &nbsp; Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>


                </table>
                <div class="d-flex justify-content-center text-center">
                    {!! $paginate !!}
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
                        url: `audit-trail/${id}`,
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


