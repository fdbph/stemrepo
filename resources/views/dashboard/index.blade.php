@extends('template.main')

@section("content")

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Dashboard</h4>
        </div>
    </div>


    <div class="row">
        <div class="col-12 col-xl-12 stretch-card">
            <div class="row flex-grow-1">
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h6 class="card-title mb-0">Total Users</h6>
                                    <span class="h2 font-weight-bold mb-0">{{$count_user}}</span>
                                </div>
                                <div class="col-auto">
                                    <!-- https://feathericons.dev/?search=user-check&iconset=feather -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="60" height="60"
                                         class="main-grid-item-icon" fill="none" stroke="currentColor"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="8.5" cy="7" r="4"/>
                                        <polyline points="17 11 19 13 23 9"/>
                                    </svg>


                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h6 class="card-title mb-0">Total Students</h6>
                                    <span class="h2 font-weight-bold mb-0">{{$count_students}}</span>
                                </div>
                                <div class="col-auto">
                                    <!-- https://feathericons.dev/?search=users&iconset=feather -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="60" height="60"
                                         class="main-grid-item-icon" fill="none" stroke="currentColor"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h6 class="card-title mb-0">Total Departments</h6>
                                    <span class="h2 font-weight-bold mb-0">{{$count_department}}</span>
                                </div>
                                <div class="col-auto">
                                    <!-- https://feathericons.dev/?search=home&iconset=feather -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="60" height="60"
                                         class="main-grid-item-icon" fill="none" stroke="currentColor"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                        <polyline points="9 22 9 12 15 12 15 22"/>
                                    </svg>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h6 class="card-title mb-0">Total Archives</h6>
                                    <span class="h2 font-weight-bold mb-0">{{$count_archives}}</span>
                                </div>
                                <div class="col-auto">
                                    <!-- https://feathericons.dev/?search=archive&iconset=feather -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="60" height="60"
                                         class="main-grid-item-icon" fill="none" stroke="currentColor"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <polyline points="21 8 21 21 3 21 3 8"/>
                                        <rect height="5" width="22" x="1" y="3"/>
                                        <line x1="10" x2="14" y1="12" y2="12"/>
                                    </svg>


                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div> <!-- row -->


    <div class="row">
        <div class="col-xl-8 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-baseline mb-2">
                        <h6 class="card-title mb-0">Archives Activity in Month</h6>
                    </div>

                    <div id="archivesUploadInMonth"></div>
                </div>
            </div>
        </div>








        <div class="col-xl-4 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Document Type By Categories</h6>
                    <canvas id="type_uploaded_chart"></canvas>
                </div>
            </div>
        </div>




    </div> <!-- row -->

    <div class="row">
        <div class="col-xl-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Faculty Academic Titles  </h6>
                    <canvas id="list_faculty_acad_titles"></canvas>
                </div>
            </div>
        </div>



{{--        Document Type By Categories--}}
        <div class="col-xl-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Semester Student Enrolled</h6>
                    <canvas id="semester_student_enrolled"></canvas>
                </div>
            </div>
        </div>


    </div>

@endsection

@push("scripts")
    <script src="../noble-assets/vendors/apexcharts/apexcharts.min.js"></script>
    <script src="../noble-assets/vendors/chartjs/Chart.min.js"></script>

    <script>


        var fontFamily = "'Roboto', Helvetica, sans-serif"
        var colors = {
            primary: "#6571ff",
            secondary: "#7987a1",
            success: "#05a34a",
            info: "#66d1d1",
            warning: "#fbbc06",
            danger: "#ff3366",
            light: "#e9ecef",
            dark: "#060c17",
            muted: "#7987a1",
            gridBorder: "rgba(77, 138, 240, .15)",
            bodyColor: "#000",
            cardBg: "#fff"
        }


        // Grouped Bar Chart
        if ($('#semester_student_enrolled').length) {
            new Chart($('#semester_student_enrolled'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($school_terms) !!},


                    datasets: [
                        {
                            label: "First Semester",
                            backgroundColor: colors.danger,
                            data: {!! json_encode($count1stSemesters) !!}
                        }, {
                            label: "Second Semester",
                            backgroundColor: colors.primary,
                            data: {!! json_encode($count2ndSemesters) !!}
                        }
                    ]
                },
                options: {
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                color: colors.bodyColor,
                                font: {
                                    size: '13px',
                                    family: fontFamily
                                }
                            }
                        },
                    },
                    scales: {
                        x: {
                            display: true,
                            grid: {
                                display: true,
                                color: colors.gridBorder,
                                borderColor: colors.gridBorder,
                            },
                            ticks: {
                                color: colors.bodyColor,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        y: {
                            grid: {
                                display: true,
                                color: colors.gridBorder,
                                borderColor: colors.gridBorder,
                            },
                            ticks: {
                                color: colors.bodyColor,
                                font: {
                                    size: 12
                                }
                            }
                        }
                    }
                }
            });
        }


        if ($('#type_uploaded_chart').length) {
            new Chart($('#type_uploaded_chart'), {
                type: 'pie',
                data: {
                    labels: {!! json_encode($upload_doc_types) !!},
                    datasets: [{
                        label: "Population (millions)",
                        backgroundColor: [colors.primary, colors.danger, colors.info],
                        borderColor: colors.cardBg,
                        data: {!! json_encode($upload_doc_counts) !!}
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                color: colors.bodyColor,
                                font: {
                                    size: '15px',
                                    family: fontFamily
                                }
                            }
                        },
                    },
                    aspectRatio: 1,
                }
            });
        }


        // Bar chart
        if ($('#list_faculty_acad_titles').length) {
            new Chart($("#list_faculty_acad_titles"), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($acad_degrees) !!},
                    datasets: [
                        {
                            label: "Academic title count",
                            backgroundColor: [colors.primary, colors.danger, colors.warning, colors.success, colors.info],
                            data: {!! json_encode($acad_count) !!},
                        }
                    ]
                },
                options: {
                    plugins: {
                        legend: {display: false},
                    },
                    scales: {
                        x: {
                            display: true,
                            grid: {
                                display: true,
                                color: colors.gridBorder,
                                borderColor: colors.gridBorder,
                            },
                            ticks: {
                                color: colors.bodyColor,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        y: {
                            grid: {
                                display: true,
                                color: colors.gridBorder,
                                borderColor: colors.gridBorder,
                            },
                            ticks: {
                                color: colors.bodyColor,
                                font: {
                                    size: 12
                                }
                            }
                        }
                    }
                }
            });
        }


        if ($('#archivesUploadInMonth').length) {


            var archives_upload_options = {
                series: [{
                    name: 'Uploaded Documents',
                    data: {!! json_encode($uploaded_per_month_count) !!}
                }],
                chart: {
                    height: 350,
                    type: 'line',
                    zoom: {
                        enabled: false
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'straight'
                },
                title: {
                    text: '',
                    align: 'left'
                },
                grid: {
                    row: {
                        colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
                        opacity: 0.5
                    },
                },
                xaxis: {
                    type: 'datetime',
                    categories: {!! json_encode($uploaded_per_month_date) !!},
                },
                yaxis: [
                    {
                        tickAmount: 1,
                        labels: {
                            formatter: function (val) {
                                return val.toFixed(0);
                            }
                        },
                        min: 0,

                        forceNiceScale: true
                    }
                ]
            };

            var apexBarChart = new ApexCharts(document.querySelector("#archivesUploadInMonth"), archives_upload_options);
            apexBarChart.render();
        }
        // Monthly Sales Chart - END
    </script>

@endpush



