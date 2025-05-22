@php use Domain\Aggregate\Faculty\Entity\PublicationResearch; @endphp
@php

    @endphp
@extends('template.main')

@section("content")
    @php /** @var $rp PublicationResearch */ @endphp
    <div class="row">

        <div class="col-xs-12">
            <a href="/faculty-info?id={{$faculty_id}}" class="btn btn-info mb-3">
                <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2"
                     fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                &nbsp; Back</a>
            <h3 class="mb-3">Faculty Research</h3>
            <!-- PAGE CONTENT BEGINS -->
            <div class="row">
                @include('template.alert')
                <div class="col-md-12 stretch-card">
                    <div class="card">
                        <div class="card-body">
                            {!! Form::open([ 'url' => "faculty-research-title?id=".$id."&faculty-id=".$faculty_id, 'method' => 'POST', "enctype" => "multipart/form-data"]) !!}
                            <div class="row">
                                <div class="col-sm-5">
                                    <div class="mb-3">
                                        <label class="form-label">Title:</label>
                                        <input value="{{$rp->getResearchTitle()}}" type="text"
                                               name="title"
                                               class="form-control">
                                    </div>
                                </div>

                                <div class="col-sm-5">
                                    <div class="mb-4 d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <label class="form-label">File</label>
                                            <input name="research_file" type="file" class="form-control">
                                        </div>
                                        <div class="ms-3 mt-4">
                                            @if ($rp?->getFile()->hasFile())
                                                <a href="{{$rp->getFile()->getLink()}}">View</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-2">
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

            <div class="row mt-3">
                <div class="col-md-6 grid-margin stretch-card">

                    <div class="card">
                        {!! Form::open([ 'url' => 'faculty-research-info?id='.$id, 'method' => 'POST']) !!}
                        <div class="card-body">
                            <h6 class="card-title">Research and Publication</h6>
                            <div>
                                <div class="mb-3">
                                    <label for="colFormLabel" class="form-label">Date of Publication:</label>
                                    <input type="date" value="{{$rp->getDate()}}" name="date" class="form-control"/>
                                </div>
                                <div class="mb-3">
                                    <label for="colFormLabel" class="form-label">Journal:</label>
                                    <input type="text" value="{{$rp->getJournal()}}" name="journal" class="form-control"/>
                                </div>
                            </div>

                            <div class="mb-3 text-center">
                                <button class="btn btn-info">
                                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor"
                                         stroke-width="2"
                                         fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                    Update
                                </button>

                            </div>
                            {!! Form::close() !!}
                        </div>

                    </div>

                </div>
                <div class="col-md-6 grid-margin stretch-card">

                    <div class="card">
                        {!! Form::open([ 'url' => 'faculty-research-presentation?id='.$id, 'method' => 'POST']) !!}
                        <div class="card-body">
                            <h6 class="card-title">Research Presentation</h6>
                            <div>
                                <div class="mb-3">
                                    <label for="colFormLabel" class="form-label">Date:</label>
                                    <input name="date" value="{{$rp->getPresentation()->getDate()}}" type="date" class="form-control"/>
                                </div>
                                <div class="mb-3">
                                    <label for="colFormLabel" class="form-label">Venue:</label>
                                    <input value="{{$rp->getPresentation()->getVenue()}}" name="venue" type="text" class="form-control"/>
                                </div>
                                <div class="mb-3">
                                    <label for="colFormLabel" class="form-label">Name of Conference:</label>
                                    <input value="{{$rp->getPresentation()->getConference()}}" name="conference_name" type="text" class="form-control"/>
                                </div>

                            </div>

                            <div class="mb-3 text-center">
                                <button class="btn btn-info">
                                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor"
                                         stroke-width="2"
                                         fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                    &nbsp;
                                    Update
                                </button>
                            </div>
                            {!! Form::close() !!}
                        </div>

                    </div>


                </div>
            </div>


        </div>
    </div>

@endsection
