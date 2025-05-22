<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-90680653-2"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-90680653-2');
    </script>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Responsive Bootstrap 4 Dashboard Template">
    <meta name="author" content="BootstrapDash">

    <title> RGBS Docuware: E-document Management System</title>

    <!-- vendor css -->
    <link href="../lib/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../lib/ionicons/css/ionicons.min.css" rel="stylesheet">
    <link href="../lib/typicons.font/typicons.css" rel="stylesheet">

    <!-- azia CSS -->
    <link rel="stylesheet" href="../css/azia.css">

    <style>
        .az-logo2 {
            font-weight: 700;
            font-size: 23px;
            font-family: 'Poppins', sans-serif;
            color: #5b47fb;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
            position: absolute;
            top: 14px;
        }
        body {
            background: url(https://upload.wikimedia.org/wikipedia/commons/9/93/Fondos_archivo.jpg) no-repeat center center fixed;
            -webkit-background-size: cover;
            -moz-background-size: cover;
            -o-background-size: cover;
            background-size: cpover;
        }
    </style>

    <style>
        .btn-success {
            padding-top: 3px;
            padding-bottom: 3px;
            border-width: 3px;
            border-radius: 4px;
            background: #182e7b !important;
            color: white !important;
            font-size: 12px;
            cursor: pointer;
            transition: background 0.3s ease;
            border-color: #182e7b !important;
        }

        .btn-success:hover {
            background: #182e7b !important;
            color: white !important;
        }

        .btn-success:active {
            background: #182e7b !important;
            color: white !important;
        }
    </style>

</head>
<body class="az-body">

<div class="az-signin-wrapper">
    <div class="az-card-signin" style="background: whitesmoke">

        <div class="az-signin-header">
            <h2 align="center" style="color: #182e7b">RGBS Docuware: E-Document Management System</h2>
            @include('template.alert')

            <form method="POST" action="login">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Username">
                </div><!-- form-group -->
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password">
                </div><!-- form-group -->
                @csrf
                <button type="submit" class="btn btn-success btn-block">Sign In</button>
            </form>
        </div><!-- az-signin-header -->

    </div><!-- az-card-signin -->
</div><!-- az-signin-wrapper -->

<script src="../lib/jquery/jquery.min.js"></script>
<script src="../lib/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../lib/ionicons/ionicons.js"></script>
<script src="../js/jquery.cookie.js" type="text/javascript"></script>
<script src="../js/jquery.cookie.js" type="text/javascript"></script>

<script src="../js/azia.js"></script>
<script>
    $(function(){
        'use strict'

    });
</script>
</body>
</html>
