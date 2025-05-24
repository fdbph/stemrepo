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
                        <div class="w-sm-100 mr-auto"><h4 class="mb-0">List of Researchers</h4></div>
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
                                    <th scope="col">Date of Birth</th>
                                    <th scope="col">Contributor Type</th>
                                    <th scope="col">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <th scope="row">John Doe</th>
                                    <td>March 15, 1990</td>
                                    <td>Author</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                            Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Jane Smith</th>
                                    <td>July 20, 1985</td>
                                    <td>Co-Author</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                            Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Alex Johnson</th>
                                    <td>November 10, 1992</td>
                                    <td>Author</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                            Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Emily Davis</th>
                                    <td>February 5, 1988</td>
                                    <td>Co-Author</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                            Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Michael Brown</th>
                                    <td>September 25, 1994</td>
                                    <td>Author</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                            Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Sophia Williams</th>
                                    <td>January 12, 1991</td>
                                    <td>Co-Author</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                            Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">David Clark</th>
                                    <td>October 2, 1980</td>
                                    <td>Author</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                            Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Olivia Lewis</th>
                                    <td>May 17, 1993</td>
                                    <td>Co-Author</td>
                                    <td>
                                        <button class="btn btn-info btn-sm">
                                            <i class="icon-pencil"></i>
                                            Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm">
                                            <i class="icon-trash"></i>
                                            Delete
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
