@extends('template.main')
@push('styles')
    <link rel="stylesheet" href="{{asset('noble-assets/css/features.css')}}">
@endpush
@push('styles')
    <link rel="stylesheet" href="{{asset('noble-assets/css/features.css')}}">
    <style>
        .profile-picture {
            opacity: 0.75;
            height: 130px;
            width: 130px;
            position: relative;
            overflow: hidden;

            /* default image */

            background: url('{{$student->getImageLink()}}') no-repeat center;
            background-size: cover;
            box-shadow: 0 8px 6px -6px black;
        }

        .file-uploader {
            /* make it invisible */
            opacity: 0;
            /* make it take the full height and width of the parent container */
            height: 100%;
            width: 100%;
            cursor: pointer;
            /* make it absolute */
            position: absolute;
            top: 0%;
            left: 0%;
        }

        .upload-icon {
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%);
            /* initial icon state */
            opacity: 0;
            transition: opacity 0.3s ease;
            color: #ccc;
            -webkit-text-stroke-width: 2px;
            -webkit-text-stroke-color: #bbb;
        }
        /* toggle icon state */
        .profile-picture:hover .upload-icon {
            opacity: 1;
        }
    </style>
@endpush

@section("content")


    <div class="row">
        <div class="col-sm-9">
            <a href="/student" class="btn btn-info mb-3">
                <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"
                     stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                &nbsp; Back</a>
        </div>
        <div class="col-sm-3 d-flex justify-content-end">
            <a href="/student-info-print?student-id={{$student->id}}" class="btn btn-primary mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="currentColor"
                          d="M18 7H6V3h12zm0 5.5q.425 0 .713-.288T19 11.5t-.288-.712T18 10.5t-.712.288T17 11.5t.288.713t.712.287M16 19v-4H8v4zm2 2H6v-4H2v-6q0-1.275.875-2.137T5 8h14q1.275 0 2.138.863T22 11v6h-4z"/>
                </svg>
                &nbsp; Print</a>
        </div>
    </div>




    <div class="row">


    <div class="col-md-12 stretch-card">
            <div class="card">
                <div class="card-body">

                    <h6 class="card-title">Update Student: </h6>
                    @include('template.alert')
                    {!! Form::open([ 'url' => 'student/' . $student->id, 'method' => 'PUT' ]) !!}

                    <div class="row mb-3">
                        <label for="exampleInputUsername2" class="col-sm-2 col-form-label">Academic Year:</label>
                        <div class="col-sm-3">
                            {!!   Form::select('academic_year', $academic_years,
                                  null,
                                 ['class' => 'form-control'])
                                 !!}
                        </div>

                        <label for="exampleInputUsername2" class="col-sm-1 col-form-label">Semester:</label>
                        <div class="col-sm-3">
                            {!!   Form::select('semester', $semesters,
                                  null,
                                 ['class' => 'form-control'])
                                 !!}
                        </div>

                        <div class="col-sm-3">
                            <div class="profile-picture" style=" ">
                                <h1 class="upload-icon">
                                    <i class="fa fa-plus fa-2x" aria-hidden="true"></i>
                                </h1>
                                <input
                                    class="file-uploader"
                                    type="file"
                                    onchange="upload()"
                                    accept="image/*"
                                />
                            </div>
                        </div>


                    </div>


                    <div class="row mb-3">
                        <label for="exampleInputUsername2" class="col-sm-1 form-label">Degree:</label>
                        <div class="col-sm-4">
                            {!!   Form::select('course', $courses,
                                  null,
                                 ['class' => 'form-control'])
                                 !!}
                        </div>
                        <label for="exampleInputUsername2" class="col-sm-1 form-label">Student Id: </label>
                        <div class="col-sm-4">
                            {{ Form::text('student_id', $student->student_number, ['class' => 'form-control']) }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            <div class="mb-3">
                                <label class="form-label">First Name</label>
                                {{ Form::text('firstname', $student->firstname, ['class' => 'form-control']) }}
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="mb-3">
                                <label class="form-label">Middle Name</label>
                                {{ Form::text('middlename', $student->middlename, ['class' => 'form-control']) }}
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Last Name</label>
                                {{ Form::text('lastname', $student->lastname, ['class' => 'form-control']) }}
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="mb-3">
                                <label class="form-label">Suffix</label>
                                {{ Form::text('suffix', $student->suffix, ['class' => 'form-control']) }}
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Gender:</label>
                                {!!   Form::select('gender', ['male' => 'Male', 'female' => 'Female'],
                                $student->gender,
                               ['class' => 'form-control'])
                               !!}
                            </div>
                        </div><!-- Col -->
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Birthdate: </label>
                                {{ Form::date('birthdate', $student->birthdate, ['class' => 'form-control']) }}
                            </div>
                        </div><!-- Col -->
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Contact Number:</label>
                                {{ Form::text('contact_number', $student->contact_number, ['class' => 'form-control']) }}
                            </div>
                        </div><!-- Col -->
                    </div><!-- Row -->
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="mb-3">
                                <label class="form-label">Email Address:</label>
                                {{ Form::text('email_address', $student->getEmailAddress(), ['class' => 'form-control']) }}
                            </div>
                        </div><!-- Col -->
                        <div class="col-sm-3">
                            <div class="mb-3">
                                <label class="form-label">Religion:</label>
                                {{ Form::text('religion', $student->getReligion(), ['class' => 'form-control']) }}
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="mb-3">
                                <label class="form-label">Civil Status:</label>
                                {{Form::select('civil_status', [
                                'single' => 'Single',
                                'married' => 'Married',
                                'widowed' => 'Widowed'
                                ], 'S', ['class' => 'form-control'])}}
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Address:</label>
                                {{ Form::textarea('address', $student->getAddress(), ['class' => 'form-control', 'rows' => '3']) }}
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-sm-5">
                            <div class="mb-3">
                                <label class="form-label">Fathers Name: </label>
                                {{ Form::text('fathers_name', $student->getFatherName(), ['class' => 'form-control']) }}
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label class="form-label">Occupation:</label>
                                {{ Form::text('father_occupation', $student->getFatherOccupation(), ['class' => 'form-control']) }}
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-sm-5">
                            <div class="mb-3">
                                <label class="form-label">Mothers Name: </label>
                                {{ Form::text('mothers_name', $student->getMotherName(), ['class' => 'form-control']) }}
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label class="form-label">Occupation:</label>
                                {{ Form::text('mother_occupation', $student->getMotherOccupation(), ['class' => 'form-control']) }}
                            </div>
                        </div>

                    </div>


                    {{ Form::button('<i class="fa fa-plus"></i>&nbsp;Submit', ['type' => 'submit', 'class' => 'btn btn-success'] )  }}



                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>

@endsection


@push('scripts')
    <script>
        const token = $("input[name=_token]").val();

        function upload() {

            const fileUploadInput = document.querySelector('.file-uploader');

            // using index [0] to take the first file from the array
            const image = fileUploadInput.files[0];

            // check if the file selected is not an image file
            if (!image.type.includes('image')) {
                return alert('Only images are allowed!');
            }

            // check if size (in bytes) exceeds 10 MB
            if (image.size > 10_000_000) {
                return alert('Maximum upload size is 10MB!');
            }

            const fileReader = new FileReader();
            fileReader.readAsDataURL(image);

            fileReader.onload = (fileReaderEvent) => {
                const profilePicture = document.querySelector('.profile-picture');
                profilePicture.style.backgroundImage = `url(${fileReaderEvent.target.result})`;

                var formData = new FormData();
                formData.append('image', image);
                formData.append('student_id', '{{$student->id}}')


                $.ajax({
                    //url         :   site_url + "inc/upload_image.php?width=96&height=60&show_small=1",
                    url: "/profile-pic/student?_token=" + token,
                    cache: false,
                    contentType: false,
                    processData: false,
                    async: false,
                    data:formData,
                    type: 'post',
                    success: function(data) {
                        // display image
                    }
                });



            }


        }
    </script>


@endpush
