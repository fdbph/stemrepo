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
                        <div class="w-sm-100 mr-auto"><h4 class="mb-0">List of Reviewers</h4></div>
                    </div>
                </div>
            </div>
            <!-- END: Breadcrumbs-->

            <!-- START: Card Data-->
            <div class="row">
                <div class="col-12 col-sm-12 mt-3">
                    <div class="card">

                        <div class="card-body">
                            <table class="table text-center">
                                <thead>
                                <tr>
                                    <th scope="col">Complete Name</th>
                                    <th scope="col">Affiliation</th>
                                    <th scope="col">Specialization/Expertise</th>
                                    <th scope="col"> # Assigned Reviews</th>
                                    <th scope="col">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>Dr. Maria Santos</td>
                                    <td>University of Negros Occidental</td>
                                    <td>Environmental Science</td>
                                    <td>5</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Prof. John Reyes</td>
                                    <td>Negros State College of Agriculture</td>
                                    <td>Agricultural Engineering</td>
                                    <td>3</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Dr. Anna Garcia</td>
                                    <td>Philippine Science High School</td>
                                    <td>Biotechnology</td>
                                    <td>8</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Mr. Eric Cruz</td>
                                    <td>Mindanao State University</td>
                                    <td>Mechanical Engineering</td>
                                    <td>4</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Prof. Rachel Mendoza</td>
                                    <td>Central Philippine University</td>
                                    <td>Computer Science</td>
                                    <td>6</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Dr. Kevin Lim</td>
                                    <td>University of the Philippines</td>
                                    <td>Chemical Engineering</td>
                                    <td>7</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i> Delete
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
