@extends('template.main')

@section("content")
    <div class="page-header">
        <h4 class="mb-3 mb-md-0">
            Faculty Information
        </h4>
    </div><!-- /.page-header --><br/>

    @include('template.alert')
    <div class="row">
        <div class="col-sm-9">
            <a href="/faculty" class="btn btn-info mb-3">
                <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"
                     stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                &nbsp; Back</a>
        </div>
        <div class="col-sm-3 d-flex justify-content-end">
            <a href="/faculty-info-print?faculty-id={{$faculty->id}}" class="btn btn-primary mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="currentColor"
                          d="M18 7H6V3h12zm0 5.5q.425 0 .713-.288T19 11.5t-.288-.712T18 10.5t-.712.288T17 11.5t.288.713t.712.287M16 19v-4H8v4zm2 2H6v-4H2v-6q0-1.275.875-2.137T5 8h14q1.275 0 2.138.863T22 11v6h-4z"/>
                </svg>
                &nbsp; Print</a>
        </div>
    </div>

    @include('faculty-info.faculty-data')
    @include('faculty-info.assign-subject')
    @include('faculty-info.academic-degree')
    @include('faculty-info.professional-membership')
    @include('faculty-info.training-seminar')
    @include('faculty-info.research-publication')

@endsection
@push("scripts")

    <script>
        $(document).ready(function () {
            $(".button_delete").click(function () {
                if (confirm("Are you sure you want to delete this?")) {
                    let id = $(this).attr("id");
                    let type = $(this).attr("type");
                    $.ajax({
                        url: `faculty-info/${id}?type=${type}`,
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
                s
            });
        });
    </script>

@endpush
