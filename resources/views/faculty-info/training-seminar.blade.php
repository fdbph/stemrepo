<div class="row mb-4">
    <div class="col-md-12 stretch-card">
        <div class="card">

            <div class="card-body">

                <h6 class="card-title">Training and Seminars</h6>
                <a href="/faculty-training-seminar/create?faculty-id={{$faculty->id}}"
                   class="btn btn-success mb-3">
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                    Add Training and Seminar</a>

                <table id="simple-table" class="table  table-bordered table-hover">
                    <thead>
                    <tr>
                        <th style="text-align: center">Date</th>
                        <th width="300px" style="text-align: center">Participation Type </th>
                        <th style="text-align: center">Theme/Title</th>
                        <th style="text-align: center">Organizer</th>
                        <th style="text-align: center">Venue</th>
                        <th style="text-align: center; width: 25px">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($training_seminars as $training_seminar)
                        <tr class="text-center">
                            <td>{{$training_seminar->getDate()}}</td>
                            <td>{{$training_seminar->getType()}}</td>
                            <td>{{$training_seminar->getTheme()}}</td>
                            <td>{{$training_seminar->getOrganizer()}}</td>
                            <td>{{$training_seminar->getVenue()}}</td>

                            <td>
                                <a class="btn btn-xs btn-primary"
                                   href="/faculty-training-seminar/{{$training_seminar->id}}?faculty_id={{$training_seminar->faculty_id}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                                         height="15"
                                         class="main-grid-item-icon" fill="none" stroke="currentColor"
                                         stroke-ldfinecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
                                    </svg>
                                </a>
                                <a class="btn btn-xs btn-danger button_delete" id="{{$training_seminar->id}}"
                                   type="training_seminar">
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
