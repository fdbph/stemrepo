@php use Domain\Aggregate\Faculty\Entity\CoursesTaught; @endphp
@php /** @var  $course CoursesTaught */ @endphp
<div class="row mb-4">
    <div class="col-md-12 stretch-card">
        <div class="card">

            <div class="card-body">

                <h6 class="card-title">Subject Taught</h6>
                <a href="/faculty-subject-assign/create?faculty-id={{$faculty->id}}"
                   class="btn btn-success mb-3">
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none"
                         stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    Add Subject Taught
                </a>

                <table id="simple-table" class="table  table-bordered table-hover">
                    <thead>
                    <tr>
                        <th width="300px" style="text-align: center">Code</th>
                        <th style="text-align: center">Program</th>
                        <th style="text-align: center; width: 25px">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($assign_subjects as $subject)

                        <tr class="text-center">
                            <td>{{$subject->getCode()}}</td>
                            <td>{{$subject->getDescription()}}</td>
                            <td>

                                <a class="btn btn-xs btn-danger assign_subject_delete" id="{{$subject->getId()}}"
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


@push("scripts")

    <script>
        $(document).ready(function () {
            $(".assign_subject_delete").click(function () {
                if (confirm("Are you sure you want to delete this?")) {
                    let id = $(this).attr("id");
                    let type = $(this).attr("type");
                    $.ajax({
                        url: `faculty-subject-assign/${id}`,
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
