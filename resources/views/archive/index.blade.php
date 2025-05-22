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
                    <form class="form-search" action="/archive">
                        <div class="row position-relative">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="mb-3">
                                        <label class="form-label">Search:</label>
                                        <input name="search" type="text" class="form-control"/>
                                        <input name="doc_type" type="hidden" value="{{$doc_type}}"/>
                                    </div>
                                </div><!-- Col -->
                                <div class="col-sm-3">
                                    <div class="mb-3">
                                        <label class="form-label">Search by Columns:</label>
                                        <select class="form-control" name="type" id=""
                                                style="margin-left: 10px; margin-right: 10px">
                                            <option value="doc_name">Document Name</option>
                                            <option value="doc_description">Description</option>
                                            <option value="type">Type</option>
                                            <option value="owner">Owner</option>

                                        </select>
                                    </div>
                                </div><!-- Col -->
                                <div class="col-sm-3">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="mb-3">
                                        <button class="btn btn-info btn-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                                                 height="15" class="main-grid-item-icon" fill="none"
                                                 stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                 stroke-width="2">
                                                <circle cx="11" cy="11" r="8"/>
                                                <line x1="21" x2="16.65" y1="21" y2="16.65"/>
                                            </svg>&nbsp;
                                            Search
                                        </button>
                                        <a href="/archive/?doc_type={{$doc_type}}" class="btn btn-primary btn-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                                                 height="15" class="main-grid-item-icon" fill="none"
                                                 stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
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
    <div class="row">


        <!-- PAGE CONTENT BEGINS -->
        <div class="row">

            {{--                <div class="col-xs-1"></div>--}}
            <div class="col-xs-12">
                <div class="mb-3">

                    <a href="/archive/create" class="btn btn-xs btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10" height="10"
                             class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round"
                             stroke-linejoin="round" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="17 8 12 3 7 8"/>
                            <line x1="12" x2="12" y1="3" y2="15"/>
                        </svg>
                        Upload
                    </a>


                </div>

                @include('template.alert')


                <table id="simple-table" class="table  table-bordered table-hover">
                    <thead>
                    <tr>
                        <th style="text-align: center">Document Name</th>
                        <th style="text-align: center">Description</th>
                        <th style="text-align: center">Type</th>
                        <th style="text-align: center">Owner</th>
                        <th style="text-align: center">Role</th>
                        <th style="text-align: center"></th>
                        @if($user->role == 'admin')
                            <th style="text-align: center"></th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>

                    @foreach($archives as $archive )
                        <tr class="text-center">

                            <td>{{ $archive->doc_name }}</td>
                            <td>{{ $archive->doc_description }}</td>
                            <td>{{ $archive->getType() }}</td>
                            <td>{{ $archive->getOwnerName() }}</td>
                            <td>{{ $archive->getOwnerRole() }} </td>
                            <td>
                                <a target="_blank" href="{{$archive->getLink()}}">
                                    View/Download
                                </a>
                            </td>
                            @if($user->role == 'admin')
                                <td>
                                    <a class="btn btn-xs btn-info" href="/archive/{{$archive->id}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                             height="10"
                                             class="main-grid-item-icon" fill="none" stroke="currentColor"
                                             stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <button id="{{$archive->id}}" class="btn btn-xs btn-danger button_delete">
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
                                        Delete
                                    </button>
                                </td>
                            @endif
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
                        url: `/archive/${id}`,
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


