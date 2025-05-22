<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Profile - Printable Format</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /*@media print {*/
        .container {
            width: 8in;
            height: 13in;
            margin: 0 auto;
            padding: 10px;
        }

        .header, .footer {
            text-align: center;
            margin-bottom: 20px;
        }

        .profile-picture {
            width: 120px;
            height: 120px;
            object-fit: cover;
            margin-left: 100px;
        }

        .logo {
            width: 100px;
            height: 100px;
        }

        .section-title {
            font-size: 1rem;
            font-weight: bold;
            margin-top: 15px;
        }

        .table th, .table td {
            font-size: 0.8rem;
            padding: 4px;
        }

        body {
            font-size: 0.95rem;
            line-height: 1.0;
            color: #000;
        }

        .page-break {
            page-break-before: always;
        }

        .profile-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1rem; /* Smaller font size */
            margin: 0; /* Remove extra margin */

        }

        .profile-container div {
            margin-right: 10px; /* Space between text and image */
        }

        .header p {
            margin-top: 4px; /* Adjust top spacing */
            margin-bottom: 4px; /* Adjust bottom spacing */
        }

        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .main-content {
            flex: 1; /* This will push the footer down */
        }


        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Ensures the wrapper takes the full viewport height */
        }

        .main-content {
            flex: 1; /* Pushes the footer down when there's little content */
        }

        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 2px solid #000; /* Border at the top */
            /*border-bottom: 2px solid #000; !* Border at the bottom *!*/
            padding: 10px 0;
            width: 100%;
            background-color: #f8f9fa;
            position: relative;
            bottom: 0;
        }

        .footer-left, .footer-right {
            flex: 1;
        }

        .footer-logo {
            height: 80px; /* Adjust the logo height */
        }

        .footer p {
            margin: 0;
            text-align: center;
            flex: 1;
        }

        /*}*/
    </style>
</head>
<body>
<div class="wrapper">

    <div class="container mt-3">
        <!-- Header with School Address -->
        <div class="header d-flex justify-content-center align-items-center">
            <img src="{{asset('img/unor.png')}}" alt="Left Logo" class="logo mx-2">
            <div>
                <h6>University of Negros Occidental – Recoletos</h6>
                <p>#51 Lizares St, Bacolod, 6100 Negros Occidental </p>
                <p>Phone: (034) 433 2449 | Email: info@uno-r.edu.ph</p>
            </div>
            <img src="{{asset('img/rbgs.png')}}" alt="Left Logo" class="logo mx-2">
            {{--        <img src="logo-right.png" alt="Right Logo" class="logo">--}}
        </div>

        <!-- Profile Section -->
        <div class="profile-container d-flex align-items-center">

            <div>
                <img src="{{$student->getImageLink()}}" alt="Profile Picture"
                     class="profile-picture rounded-circle ml-3">
                <br/> <br/>
                <h1 class="h4">{{$student->completeName()}}</h1>
                <p>Faculty</p>

            </div>

        </div>

        <!-- Personal Information Section -->
        <div class="row mt-3">
            <div class="col">
                <h2 class="section-title">Personal Information</h2>
                <table class="table table-bordered">
                    <tbody>
                    <tr>
                        <th>ID Number:</th>
                        <td>12-9034</td>
                    </tr>
                    <tr>
                        <th>Course:</th>
                        <td>BS Information Technology</td>
                    </tr>
                    <tr>
                        <th>Complete Name:</th>
                        <td>{{$student->completeName()}}</td>
                    </tr>

                    <tr>
                        <th>Age:</th>
                        <td>{{$student->getAge()}}</td>
                    </tr>
                    <tr>
                        <th>Date of Birth:</th>
                        <td>{{$student->getBirthdate()}}</td>
                    </tr>
                    <tr>
                        <th>Gender:</th>
                        <td>{{$student->getGender()}}</td>
                    </tr>
                    <tr>
                        <th>Contact Number:</th>
                        <td>{{$student->getContactNumber()}}</td>
                    </tr>
                    <tr>
                        <th>Religion:</th>
                        <td>{{$student->getReligion()}}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>


        <div class="row mt-3">
            <div class="col">
                <h2 class="section-title">Contact Information</h2>
                <table class="table table-bordered">
                    <tbody>
                    <tr>
                        <th>Email Address:</th>
                        <td>{{$student->getEmailAddress()}}</td>
                    </tr>
                    <tr>
                        <th>Contact Number:</th>
                        <td>{{$student->getContactNumber()}}</td>
                    </tr>

                    <tr>
                        <th>Mother's Name:</th>
                        <td>{{$student->getMotherName()}}</td>
                    </tr>
                    <tr>
                        <th>Occupation:</th>
                        <td>{{$student->getMothersOccupation()}}</td>
                    </tr>
                    <tr>
                        <th>Father's Name:</th>
                        <td>{{$student->getFatherName()}}</td>
                    </tr>
                    <tr>
                        <th>Occupation</th>
                        <td>{{$student->getFatherOccupation()}}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>


        {{--    <div class="footer mt-5">--}}
        {{--        <p>&copy; 2024 UNO-R-Bacolod. All Rights Reserved.</p>--}}
        {{--    </div>--}}
    </div>

    <div class="footer mt-5">
        <div class="footer-left" style="flex: 1; display: flex; justify-content: flex-end; padding-right: 20px;">
            <img src="{{asset("img/iso21001.png")}}" alt="Logo 1" class="footer-logo">
        </div>
        <p>&copy; 2024 UNO-R-Bacolod. All Rights Reserved.</p>
        <div class="footer-right" style="flex: 1; display: flex; justify-content: flex-start; padding-left: 20px;">
            <img src="{{asset("img/iso21001.png")}}" alt="Logo 2" class="footer-logo">
        </div>
    </div>


</div>


<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script type="text/javascript">
    window.print();
    setTimeout(() => {
        history.back();
    }, 500);
</script>

</body>
</html>
