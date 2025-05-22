<div class="row mb-4">
    <div class="col-md-12 stretch-card">
        <div class="card">

            <div class="card-body">

                <h6 class="card-title">Research and Publication</h6>
                <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#research-publication-modal"
                        data-bs-whatever="@mdo">
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                    Add Research and Publication</button>
                <table id="simple-table" class="table table-bordered table-hover">
                    <thead>
                    <tr>
                        <th style="text-align: center; width: 700px">Title</th>
                        <th></th>
                        <th style="text-align: center; width: 25px">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($publication_research as $research)
                        <tr>
                            <td>{{$research->title}}</td>
                            <td>
                                @if(!$research->fileExists())
                                    N/A
                                   @else
                                    <a target="_blank" href="{{$research->fileLink()}}">View Research Paper</a>
                                @endif
                            </td>

                            <td>
                                <a class="btn btn-xs btn-primary"
                                   href="/faculty-research?id={{$research->id}}&faculty_id={{$faculty->id}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                                         height="15"
                                         class="main-grid-item-icon" fill="none" stroke="currentColor"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
                                    </svg>
                                </a>
                                <a class="btn btn-xs btn-danger button_delete" id="{{$research->id}}"
                                   type="professional_membership">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                                         height="15" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path
                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" x2="10" y1="11" y2="17"></line>
                                        <line x1="14" x2="14" y1="11" y2="17"></line>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>


            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="research-publication-modal" tabindex="-1" aria-labelledby="varyingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="varyingModalLabel">Add New Faculty Research</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
            </div>
            <div class="modal-body">
                {!! Form::open([ 'url' => "faculty-research-title?faculty-id=".$faculty->id, 'method' => 'POST', "enctype" => "multipart/form-data"]) !!}
                <div class="row">
                    <div class="col-sm-12">
                        <div class="mb-3">
                            <label class="form-label">Title:</label>
                            <input type="text"
                                   name="title"
                                   class="form-control">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="mb-4 d-flex align-items-center">
                            <div class="flex-grow-1">
                                <label class="form-label">File</label>
                                <input name="research_file" type="file" class="form-control">
                            </div>

                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="mb-4 d-flex align-items-center">
                            <div class="ms-3 mt-4">
                                <button class="btn btn btn-success ">
                                    <!-- https://feathericons.dev/?search=save&iconset=feather -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18"
                                         height="18" class="main-grid-item-icon" fill="none"
                                         stroke="currentColor" stroke-linecap="round"
                                         stroke-linejoin="round" stroke-width="2">
                                        <path
                                            d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                        <polyline points="17 21 17 13 7 13 7 21"/>
                                        <polyline points="7 3 7 8 15 8"/>
                                    </svg>
                                    Save
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>

        </div>
    </div>
</div>
