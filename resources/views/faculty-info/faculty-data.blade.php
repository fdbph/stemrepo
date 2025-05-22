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

            background: url('{{$faculty->getImageLink()}}') no-repeat center;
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

<div class="row mb-4">
    <div class="col-md-12 stretch-card">
        <div class="card">

            <div class="card-body">
                <h6 class="card-title">Faculty Data </h6>



                {{ html()->form('PUT', '/faculty/'.$faculty->id)->open() }}

                <div class="row mb-3">



                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label class="form-label">Department:</label>
                            {!! Form::select('department', $departments, null ,[ 'class' => 'form-control'] ) !!}
                        </div>
                    </div><!-- Col -->
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label class="form-label">Degree:</label>
                            {!! html()->text('degree')->value($faculty->degree)->class('form-control')!!}
                        </div>
                    </div><!-- Col -->
                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label class="form-label">ID Number:</label>
                            {!! html()->text('id_number')->value($faculty->id_number)->class('form-control')!!}
                        </div>
                    </div><!-- Col -->
                    <div class="col-sm-2">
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


                <div class="row">
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label class="form-label">Date Hired in the Graduate School:</label>
                            {!! html()->date('employment_date')->value($faculty->employment_date)->class('form-control')!!}
                        </div>
                    </div><!-- Col -->


                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label class="form-label">Email Address:</label>
                            {!! html()->email('email_address')->value($faculty->email_address)->class('form-control')!!}
                        </div>
                    </div><!-- Col -->
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label class="form-label">Contact Number:</label>
                            {!! html()->text('contact_number')->value($faculty->contact_number)->class('form-control')!!}

                        </div>
                    </div><!-- Col -->
                </div><!-- Row -->




                <div class="row">

                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label class="form-label">First Name:</label>
                            {!! html()->text('firstname')->value($faculty->firstname)->class('form-control')!!}
                        </div>
                    </div><!-- Col -->
                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label class="form-label">Middle Name:</label>
                            {!! html()->text('middlename')->value($faculty->middlename)->class('form-control')!!}
                        </div>
                    </div><!-- Col -->
                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label class="form-label">Last Name:</label>
                            {!! html()->text('lastname')->value($faculty->lastname)->class('form-control')!!}
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label class="form-label">Suffix:</label>
                            {!! html()->text('suffix')->value($faculty->suffix)->class('form-control')!!}
                        </div>
                    </div>

                </div>
                <div class="row">


                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label class="form-label">Date of Birth:</label>
                            {!! html()->date('date_of_birth')->value($faculty->date_of_birth)->class('form-control')!!}
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="mb-2">
                            <label class="form-label">Gender:</label>
                            {!! html()->select('gender', genders(), $faculty->gender)->class('form-control')!!}
                        </div>
                    </div><!-- Col -->
                    <div class="col-sm-2">
                        <div class="mb-2">
                        <label class="form-label">Civil Status:</label>

                            {!! Form::select('civil_status', civil_status(), $faculty->civil_status ,[ 'class' => 'form-control'] ) !!}
                        </div>
                    </div><!-- Col -->

                </div>


                <div class="col-sm-4">
                    <div class="mb-3">
                        <button class="btn btn-info">
                            <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> &nbsp;
                            Update</button>
                    </div>
                </div>

                {{ html()->form()->close() }}

            </div>
        </div>

    </div>

</div>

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
                formData.append('faculty_id', '{{$faculty->id}}')


                $.ajax({
                    //url         :   site_url + "inc/upload_image.php?width=96&height=60&show_small=1",
                    url: "/profile-pic/faculty?_token=" + token,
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
