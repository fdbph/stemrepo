@include('template.head')

<!-- START: Body-->
<body id="main-container" class="default horizontal-menu">

<!-- START: Pre Loader-->
<div class="se-pre-con">
    <div class="loader"></div>
</div>
<!-- END: Pre Loader-->

<!-- START: Header-->
@include('template.header')
<!-- END: Header-->

<!-- START: Main Menu-->
<div class="sidebar">
    <div class="site-width">

        <!-- START: Menu-->
        @include('template.navbar')
        <!-- END: Menu-->
        <ol class="breadcrumb bg-transparent align-self-center m-0 p-0 ml-auto">
            <li class="breadcrumb-item"><a href="#">Application</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </div>
</div>
<!-- END: Main Menu-->

<!-- START: Main Content-->
<main>
    <div class="container-fluid site-width">
        <!-- START: Breadcrumbs-->
        <div class="row">
            <div class="col-12  align-self-center">
                <div class="sub-header mt-3 py-3 align-self-center d-sm-flex w-100 rounded">
                    <div class="w-sm-100 mr-auto"><h4 class="mb-0">Dashboard</h4>
                        <p>Welcome to liner admin panel</p></div>

                    <ol class="breadcrumb bg-transparent align-self-center m-0 p-0">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
        <!-- END: Breadcrumbs-->

        <!-- START: Card Data-->
        <div class="row">
            <div class="col-12 col-sm-6 col-xl-3 mt-3">
                <div class="card">
                    <div class="card-body p-0">
                        <div class='p-4 align-self-center'>
                            <h2>220</h2>
                            <h6 class="card-liner-subtitle">Total Researchers</h6>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3 mt-3">
                <div class="card">
                    <div class="card-body p-0">
                        <div class='p-4 align-self-center'>
                            <h2>220</h2>
                            <h6 class="card-liner-subtitle">Total Reviewers</h6>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3 mt-3">
                <div class="card">
                    <div class="card-body p-0">
                        <div class='p-4 align-self-center'>
                            <h2>50</h2>
                            <h6 class="card-liner-subtitle">Total Research Paper</h6>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3 mt-3">
                <div class="card">
                    <div class="card-body p-0">
                        <div class='p-4 align-self-center'>
                            <h2>32</h2>
                            <h6 class="card-liner-subtitle">Total Schools</h6>
                        </div>

                    </div>
                </div>
            </div>



            <!-- END: Card DATA-->
        </div>
        <div class="row">
            <div class="col-12 col-sm-6 col-xl-7 mt-3">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title">Research Trends</h6>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div id="apex_mixed_chart" class="height-500"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-5 mt-3">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title">Top Research <Keywords></Keywords></h6>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div id="apex_bar_chart" class="height-500"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-12 col-sm-12 mt-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Recent Research Uploaded</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">First</th>
                                    <th scope="col">Last</th>
                                    <th scope="col">Handle</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>Mark</td>
                                    <td>Otto</td>
                                    <td>@mdo</td>
                                </tr>
                                <tr>
                                    <th scope="row">2</th>
                                    <td>Jacob</td>
                                    <td>Thornton</td>
                                    <td>@fat</td>
                                </tr>
                                <tr>
                                    <th scope="row">3</th>
                                    <td>Larry</td>
                                    <td>the Bird</td>
                                    <td>@twitter</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
</main>
<!-- END: Content-->
<!-- START: Footer-->
<footer class="site-footer">
    2020 © PICK
</footer>
<!-- END: Footer-->


<!-- START: Back to top-->
<a href="#" class="scrollup text-center">
    <i class="icon-arrow-up"></i>
</a>
<!-- END: Back to top-->


<!-- START: Template JS-->
<script src="dist/vendors/jquery/jquery-3.3.1.min.js"></script>
<script src="dist/vendors/jquery-ui/jquery-ui.min.js"></script>
<script src="dist/vendors/moment/moment.js"></script>
<script src="dist/vendors/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/vendors/slimscroll/jquery.slimscroll.min.js"></script>
<!-- END: Template JS-->

<!-- START: APP JS-->
<script src="dist/js/app.js"></script>
<!-- END: APP JS-->

<!-- START: Page Vendor JS-->
<script src="dist/vendors/raphael/raphael.min.js"></script>
<script src="dist/vendors/morris/morris.min.js"></script>
<script src="dist/vendors/chartjs/Chart.min.js"></script>
<script src="dist/vendors/starrr/starrr.js"></script>
<script src="dist/vendors/jquery-flot/jquery.canvaswrapper.js"></script>
<script src="dist/vendors/jquery-flot/jquery.colorhelpers.js"></script>
<script src="dist/vendors/jquery-flot/jquery.flot.js"></script>
<script src="dist/vendors/jquery-flot/jquery.flot.saturated.js"></script>
<script src="dist/vendors/jquery-flot/jquery.flot.browser.js"></script>
<script src="dist/vendors/jquery-flot/jquery.flot.drawSeries.js"></script>
<script src="dist/vendors/jquery-flot/jquery.flot.uiConstants.js"></script>
<script src="dist/vendors/jquery-flot/jquery.flot.legend.js"></script>
<script src="dist/vendors/jquery-flot/jquery.flot.pie.js"></script>
<script src="dist/vendors/chartjs/Chart.min.js"></script>
<script src="dist/vendors/jquery-jvectormap/jquery-jvectormap-2.0.3.min.js"></script>
<script src="dist/vendors/jquery-jvectormap/jquery-jvectormap-world-mill.js"></script>
<script src="dist/vendors/jquery-jvectormap/jquery-jvectormap-de-merc.js"></script>
<script src="dist/vendors/jquery-jvectormap/jquery-jvectormap-us-aea.js"></script>
<script src="dist/vendors/apexcharts/apexcharts.min.js"></script>
<!-- END: Page Vendor JS-->

<!-- START: Page JS-->
<script src="dist/js/home.script.js"></script>

<!-- END: Page JS-->
</body>
<!-- END: Body-->

<!-- Mirrored from html.designstream.co.in/pick/html/layout-horizontal.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 22 Sep 2024 03:05:19 GMT -->
</html>
