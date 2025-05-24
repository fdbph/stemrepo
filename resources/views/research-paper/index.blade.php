@extends('template.main')

@push('styles')


@endpush


@section('content')
    <main>
        <div class="container-fluid site-width">
            <!-- START: Breadcrumbs-->
            <div class="row">
                <div class="col-12  align-self-center">
                    <div class="sub-header mt-3 py-3 align-self-center d-sm-flex w-100 rounded">
                        <div class="w-sm-100 mr-auto"><h4 class="mb-0">List of Research Paper</h4></div>
                    </div>
                </div>
            </div>
            <!-- END: Breadcrumbs-->

            <!-- START: Card Data-->
            <div class="row">
                <div class="col-12 col-sm-12 mt-3">
                    <button class="btn btn-success btn-sm mb-3">
                        <i class="icon-plus"></i> Add Paper
                    </button>
                    <div class="card">



                        <div class="card-body">
                            <table class="table text-center">
                                <thead>
                                <tr>
                                    <th scope="col">Paper Title</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Keywords</th>
                                    <th scope="col">Submitted By</th>
                                    <th scope="col">Date Submitted</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Review Score</th>
                                    <th scope="col" class="col-1">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>Innovative Approaches in Environmental Science</td>
                                    <td>Environmental Science</td>
                                    <td>Climate Change, Sustainability</td>
                                    <td>Dr. Maria Santos</td>
                                    <td>March 5, 2025</td>
                                    <td>Under Review</td>
                                    <td>4.5/5</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Advancements in Agricultural Engineering</td>
                                    <td>Agricultural Engineering</td>
                                    <td>Crop Yield, Irrigation</td>
                                    <td>Prof. John Reyes</td>
                                    <td>March 12, 2025</td>
                                    <td>Approved</td>
                                    <td>4.2/5</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Machine Learning Applications in STEM Education</td>
                                    <td>Computer Science</td>
                                    <td>AI, Education, Learning Algorithms</td>
                                    <td>Dr. Anna Garcia</td>
                                    <td>March 19, 2025</td>
                                    <td>Pending</td>
                                    <td>3.8/5</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Renewable Energy Solutions for Rural Areas</td>
                                    <td>Engineering</td>
                                    <td>Renewable Energy, Rural Development</td>
                                    <td>Eric Cruz</td>
                                    <td>March 22, 2025</td>
                                    <td>Under Review</td>
                                    <td>4.3/5</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Biotechnological Advances in Crop Improvement</td>
                                    <td>Biotechnology</td>
                                    <td>Genetic Engineering, Crop Improvement</td>
                                    <td>Prof. Rachel Mendoza</td>
                                    <td>March 25, 2025</td>
                                    <td>Approved</td>
                                    <td>4.7/5</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Analysis of STEM Teaching Strategies</td>
                                    <td>Education</td>
                                    <td>STEM Education, Teaching Methodologies</td>
                                    <td>Dr. Kevin Lim</td>
                                    <td>March 28, 2025</td>
                                    <td>Pending</td>
                                    <td>4.0/5</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>





                        </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

@endsection

@push('scripts')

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
@endpush
