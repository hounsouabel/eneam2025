@php
    (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')) ? $layout = 'layouts.master' : $layout = 'layouts.master-other';
@endphp
@extends($layout)

@if (Auth::user()->hasRole('ROLE_CD'))
    
    
@endif

@section('content')

    @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
        <div class="row">
            <div class="col-xxl-5">
                <div class="d-flex flex-column h-100">
                    <div class="row h-100">
                        <div class="col-12">
                            <div class="card">
                                <div class="p-0 card-body">
                                    <div class="m-0 border-0 alert alert-warning rounded-0 d-flex align-items-center"
                                        role="alert">
                                        <i data-feather="alert-triangle" class="text-warning me-2 icon-sm"></i>
                                        <div class="flex-grow-1 text-truncate">
                                            Your free trial expired in <b>18</b> days.
                                        </div>
                                        <div class="flex-shrink-0">
                                            <a href="{{URL::asset('/pages-pricing')}}"
                                                class="text-reset text-decoration-underline"><b>Upgrade</b></a>
                                        </div>
                                    </div>

                                    <div class="row align-items-end">
                                        <div class="col-sm-8">
                                            <div class="p-3">
                                                <p class="fs-16 lh-base">Upgrade your plan from a <span class="fw-semibold">Free
                                                        trial</span>, to ‘Premium Plan’ <i class="mdi mdi-arrow-right"></i></p>
                                                <div class="mt-3">
                                                    <a href="{{URL::asset('/pages-pricing')}}"
                                                        class="btn btn-success waves-effect waves-light">Upgrade
                                                        Account!</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="px-3">
                                                <img src="{{ URL::asset('backend/assets/images/user-illustarator-2.png') }}"
                                                    class="img-fluid" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- end card-body-->
                            </div>
                        </div> <!-- end col-->
                    </div> <!-- end row-->

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <p class="mb-0 fw-medium text-muted">Users</p>
                                            <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value"
                                                    data-target="28.05">0</span>k</h2>
                                            <p class="mb-0 text-muted"><span class="mb-0 badge bg-light text-success">
                                                    <i class="align-middle ri-arrow-up-line"></i> 16.24 %
                                                </span> vs. previous month</p>
                                        </div>
                                        <div>
                                            <div class="flex-shrink-0 avatar-sm">
                                                <span class="avatar-title bg-primary rounded-circle fs-2">
                                                    <i data-feather="users"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <p class="mb-0 fw-medium text-muted">Sessions</p>
                                            <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value"
                                                    data-target="97.66">0</span>k</h2>
                                            <p class="mb-0 text-muted"><span class="mb-0 badge bg-light text-danger">
                                                    <i class="align-middle ri-arrow-down-line"></i> 3.96 %
                                                </span> vs. previous month</p>
                                        </div>
                                        <div>
                                            <div class="flex-shrink-0 avatar-sm">
                                                <span class="avatar-title bg-danger rounded-circle fs-2">
                                                    <i data-feather="activity"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div> <!-- end card-->
                        </div> <!-- end col-->
                    </div> <!-- end row-->

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <p class="mb-0 fw-medium text-muted">Avg. Visit Duration</p>
                                            <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value"
                                                    data-target="3">0</span>m
                                                <span class="counter-value" data-target="40">0</span>sec
                                            </h2>
                                            <p class="mb-0 text-muted"><span class="mb-0 badge bg-light text-danger">
                                                    <i class="align-middle ri-arrow-down-line"></i> 0.24 %
                                                </span> vs. previous month</p>
                                        </div>
                                        <div>
                                            <div class="flex-shrink-0 avatar-sm">
                                                <span class="avatar-title bg-warning rounded-circle fs-2">
                                                    <i data-feather="clock"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <p class="mb-0 fw-medium text-muted">Bounce Rate</p>
                                            <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value"
                                                    data-target="33.48">0</span>%</h2>
                                            <p class="mb-0 text-muted"><span class="mb-0 badge bg-light text-success">
                                                    <i class="align-middle ri-arrow-up-line"></i> 7.05 %
                                                </span> vs. previous month</p>
                                        </div>
                                        <div>
                                            <div class="flex-shrink-0 avatar-sm">
                                                <span class="avatar-title bg-success rounded-circle fs-2">
                                                    <i data-feather="external-link"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div> <!-- end card-->
                        </div> <!-- end col-->
                    </div> <!-- end row-->
                </div>
            </div> <!-- end col-->

            <div class="col-xxl-7">
                <div class="row h-100">
                    <div class="col-xl-6">
                        <div class="card card-height-100">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="mb-0 card-title flex-grow-1">Live Users By Country</h4>
                                <div class="flex-shrink-0">
                                    <button type="button" class="shadow-none btn btn-soft-primary btn-sm">
                                        Export Report
                                    </button>
                                </div>
                            </div><!-- end card header -->

                            <!-- card body -->
                            <div class="card-body">

                                <div id="users-by-country" data-colors='["--vz-light"]' class="text-center"
                                    style="height: 252px"></div>

                                <div class="mt-3 table-responsive table-card">
                                    <table
                                        class="table mb-1 align-middle table-borderless table-sm table-centered table-nowrap">
                                        <thead
                                            class="border border-dashed text-muted border-start-0 border-end-0 bg-soft-light">
                                            <tr>
                                                <th>Duration (Secs)</th>
                                                <th style="width: 30%;">Sessions</th>
                                                <th style="width: 30%;">Views</th>
                                            </tr>
                                        </thead>
                                        <tbody class="border-0">
                                            <tr>
                                                <td>0-30</td>
                                                <td>2,250</td>
                                                <td>4,250</td>
                                            </tr>
                                            <tr>
                                                <td>31-60</td>
                                                <td>1,501</td>
                                                <td>2,050</td>
                                            </tr>
                                            <tr>
                                                <td>61-120</td>
                                                <td>750</td>
                                                <td>1,600</td>
                                            </tr>
                                            <tr>
                                                <td>121-240</td>
                                                <td>540</td>
                                                <td>1,040</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div><!-- end card -->
                    </div><!-- end col -->

                    <div class="col-xl-6">
                        <div class="card card-height-100">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="mb-0 card-title flex-grow-1">Sessions by Countries</h4>
                                <div>
                                    <button type="button" class="shadow-none btn btn-soft-secondary btn-sm">
                                        ALL
                                    </button>
                                    <button type="button" class="shadow-none btn btn-soft-primary btn-sm">
                                        1M
                                    </button>
                                    <button type="button" class="shadow-none btn btn-soft-secondary btn-sm">
                                        6M
                                    </button>
                                </div>
                            </div>
                            <div class="p-0 card-body">
                                <div>
                                    <div id="countries_charts"
                                        data-colors='["--vz-primary", "--vz-primary", "--vz-info", "--vz-info", "--vz-danger", "--vz-primary", "--vz-primary", "--vz-warning", "--vz-primary", "--vz-primary"]'
                                        class="apex-charts" dir="ltr"></div>
                                </div>
                            </div><!-- end card body -->
                        </div><!-- end card -->
                    </div> <!-- end col-->

                </div> <!-- end row-->
            </div><!-- end col -->
        </div> <!-- end row-->

        <div class="row">
            <div class="col-xl-6">
                <div class="card">
                    <div class="border-0 card-header align-items-center d-flex">
                        <h4 class="mb-0 card-title flex-grow-1">Audiences Metrics</h4>
                        <div>
                            <button type="button" class="shadow-none btn btn-soft-secondary btn-sm">
                                ALL
                            </button>
                            <button type="button" class="shadow-none btn btn-soft-secondary btn-sm">
                                1M
                            </button>
                            <button type="button" class="shadow-none btn btn-soft-secondary btn-sm">
                                6M
                            </button>
                            <button type="button" class="shadow-none btn btn-soft-primary btn-sm">
                                1Y
                            </button>
                        </div>
                    </div><!-- end card header -->
                    <div class="p-0 border-0 card-header bg-soft-light">
                        <div class="text-center row g-0">
                            <div class="col-6 col-sm-4">
                                <div class="p-3 border border-dashed border-start-0">
                                    <h5 class="mb-1"><span class="counter-value" data-target="854">0</span>
                                        <span class="text-success ms-1 fs-12">49%<i
                                                class="align-middle ri-arrow-right-up-line ms-1"></i></span>
                                    </h5>
                                    <p class="mb-0 text-muted">Avg. Session</p>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-6 col-sm-4">
                                <div class="p-3 border border-dashed border-start-0">
                                    <h5 class="mb-1"><span class="counter-value" data-target="1278">0</span>
                                        <span class="text-success ms-1 fs-12">60%<i
                                                class="align-middle ri-arrow-right-up-line ms-1"></i></span>
                                    </h5>
                                    <p class="mb-0 text-muted">Conversion Rate</p>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-6 col-sm-4">
                                <div class="p-3 border border-dashed border-start-0 border-end-0">
                                    <h5 class="mb-1"><span class="counter-value" data-target="3">0</span>m
                                        <span class="counter-value" data-target="40">0</span>sec
                                        <span class="text-success ms-1 fs-12">37%<i
                                                class="align-middle ri-arrow-right-up-line ms-1"></i></span>
                                    </h5>
                                    <p class="mb-0 text-muted">Avg. Session Duration</p>
                                </div>
                            </div>
                            <!--end col-->
                        </div>
                    </div><!-- end card header -->
                    <div class="p-0 pb-2 card-body">
                        <div>
                            <div id="audiences_metrics_charts" data-colors='["--vz-success", "--vz-gray-300"]'
                                class="apex-charts" dir="ltr"></div>
                        </div>
                    </div><!-- end card body -->
                </div><!-- end card -->
            </div><!-- end col -->

            <div class="col-xl-6">
                <div class="card card-height-100">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="mb-0 card-title flex-grow-1">Audiences Sessions by Country</h4>
                        <div class="flex-shrink-0">
                            <div class="dropdown card-header-dropdown">
                                <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <span class="fw-semibold text-uppercase fs-12">Sort by: </span><span
                                        class="text-muted">Current Week<i class="mdi mdi-chevron-down ms-1"></i></span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="#">Today</a>
                                    <a class="dropdown-item" href="#">Last Week</a>
                                    <a class="dropdown-item" href="#">Last Month</a>
                                    <a class="dropdown-item" href="#">Current Year</a>
                                </div>
                            </div>
                        </div>
                    </div><!-- end card header -->
                    <div class="p-0 card-body">
                        <div>
                            <div id="audiences-sessions-country-charts" data-colors='["--vz-success", "--vz-info"]'
                                class="apex-charts" dir="ltr">
                            </div>
                        </div>
                    </div><!-- end cardbody -->
                </div><!-- end card -->
            </div><!-- end col -->
        </div><!-- end row -->

        <div class="row">
            <div class="col-xl-4">
                <div class="card card-height-100">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="mb-0 card-title flex-grow-1">Users by Device</h4>
                        <div class="flex-shrink-0">
                            <div class="dropdown card-header-dropdown">
                                <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <span class="text-muted fs-16"><i class="align-middle mdi mdi-dots-vertical"></i></span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="#">Today</a>
                                    <a class="dropdown-item" href="#">Last Week</a>
                                    <a class="dropdown-item" href="#">Last Month</a>
                                    <a class="dropdown-item" href="#">Current Year</a>
                                </div>
                            </div>
                        </div>
                    </div><!-- end card header -->
                    <div class="card-body">
                        <div id="user_device_pie_charts" data-colors='["--vz-primary", "--vz-warning", "--vz-info"]'
                            class="apex-charts" dir="ltr"></div>

                        <div class="mt-3 table-responsive">
                            <table class="table mb-0 align-middle table-borderless table-sm table-centered table-nowrap">
                                <tbody class="border-0">
                                    <tr>
                                        <td>
                                            <h4 class="mb-0 text-truncate fs-14 fs-medium"><i
                                                    class="align-middle ri-stop-fill fs-18 text-primary me-2"></i>Desktop
                                                Users</h4>
                                        </td>
                                        <td>
                                            <p class="mb-0 text-muted"><i data-feather="users" class="me-2 icon-sm"></i>78.56k
                                            </p>
                                        </td>
                                        <td class="text-end">
                                            <p class="mb-0 text-success fw-medium fs-12"><i
                                                    class="align-middle ri-arrow-up-s-fill fs-5"></i>2.08%
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h4 class="mb-0 text-truncate fs-14 fs-medium"><i
                                                    class="align-middle ri-stop-fill fs-18 text-warning me-2"></i>Mobile
                                                Users</h4>
                                        </td>
                                        <td>
                                            <p class="mb-0 text-muted"><i data-feather="users" class="me-2 icon-sm"></i>105.02k
                                            </p>
                                        </td>
                                        <td class="text-end">
                                            <p class="mb-0 text-danger fw-medium fs-12"><i
                                                    class="align-middle ri-arrow-down-s-fill fs-5"></i>10.52%
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h4 class="mb-0 text-truncate fs-14 fs-medium"><i
                                                    class="align-middle ri-stop-fill fs-18 text-info me-2"></i>Tablet
                                                Users</h4>
                                        </td>
                                        <td>
                                            <p class="mb-0 text-muted"><i data-feather="users" class="me-2 icon-sm"></i>42.89k
                                            </p>
                                        </td>
                                        <td class="text-end">
                                            <p class="mb-0 text-danger fw-medium fs-12"><i
                                                    class="align-middle ri-arrow-down-s-fill fs-5"></i>7.36%
                                            </p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div><!-- end card body -->
                </div><!-- end card -->
            </div><!-- end col -->

            <div class="col-xl-4 col-md-6">
                <div class="card card-height-100">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="mb-0 card-title flex-grow-1">Top Referrals Pages</h4>
                        <div class="flex-shrink-0">
                            <button type="button" class="shadow-none btn btn-soft-primary btn-sm">
                                Export Report
                            </button>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="row align-items-center">
                            <div class="col-6">
                                <h6 class="mb-3 text-muted text-uppercase fw-semibold text-truncate fs-12">
                                    Total Referrals Page</h6>
                                <h4 class="mb-0 fs-">725,800</h4>
                                <p class="mt-2 mb-0 text-muted"><span class="mb-0 badge badge-soft-success">
                                        <i class="align-middle ri-arrow-up-line"></i> 15.72 %
                                    </span> vs. previous month</p>
                            </div><!-- end col -->
                            <div class="col-6">
                                <div class="text-center">
                                    <img src="{{ URL::asset('backend/assets/images/illustrator-1.png') }}" class="img-fluid"
                                        alt="">
                                </div>
                            </div><!-- end col -->
                        </div><!-- end row -->
                        <div class="pt-2 mt-3">
                            <div class="progress progress-lg rounded-pill">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 25%" aria-valuenow="25"
                                    aria-valuemin="0" aria-valuemax="100"></div>
                                <div class="progress-bar bg-info" role="progressbar" style="width: 18%" aria-valuenow="18"
                                    aria-valuemin="0" aria-valuemax="100"></div>
                                <div class="progress-bar bg-success" role="progressbar" style="width: 22%" aria-valuenow="22"
                                    aria-valuemin="0" aria-valuemax="100"></div>
                                <div class="progress-bar bg-warning" role="progressbar" style="width: 16%" aria-valuenow="16"
                                    aria-valuemin="0" aria-valuemax="100"></div>
                                <div class="progress-bar bg-danger" role="progressbar" style="width: 19%" aria-valuenow="19"
                                    aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div><!-- end -->

                        <div class="pt-2 mt-3">
                            <div class="mb-2 d-flex">
                                <div class="flex-grow-1">
                                    <p class="mb-0 text-truncate text-muted fs-14"><i
                                            class="align-middle mdi mdi-circle text-primary me-2"></i>www.google.com
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="mb-0">24.58%</p>
                                </div>
                            </div><!-- end -->
                            <div class="mb-2 d-flex">
                                <div class="flex-grow-1">
                                    <p class="mb-0 text-truncate text-muted fs-14"><i
                                            class="align-middle mdi mdi-circle text-info me-2"></i>www.youtube.com
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="mb-0">17.51%</p>
                                </div>
                            </div><!-- end -->
                            <div class="mb-2 d-flex">
                                <div class="flex-grow-1">
                                    <p class="mb-0 text-truncate text-muted fs-14"><i
                                            class="align-middle mdi mdi-circle text-success me-2"></i>www.meta.com
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="mb-0">23.05%</p>
                                </div>
                            </div><!-- end -->
                            <div class="mb-2 d-flex">
                                <div class="flex-grow-1">
                                    <p class="mb-0 text-truncate text-muted fs-14"><i
                                            class="align-middle mdi mdi-circle text-warning me-2"></i>www.medium.com
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="mb-0">12.22%</p>
                                </div>
                            </div><!-- end -->
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="mb-0 text-truncate text-muted fs-14"><i
                                            class="align-middle mdi mdi-circle text-danger me-2"></i>Other
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="mb-0">17.58%</p>
                                </div>
                            </div><!-- end -->
                        </div><!-- end -->

                        <div class="mt-2 text-center">
                            <a href="javascript:void(0);" class="text-muted text-decoration-underline">Show
                                All</a>
                        </div>

                    </div><!-- end card body -->
                </div><!-- end card -->
            </div><!-- end col -->

            <div class="col-xl-4 col-md-6">
                <div class="card card-height-100">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="mb-0 card-title flex-grow-1">Top Pages</h4>
                        <div class="flex-shrink-0">
                            <div class="dropdown card-header-dropdown">
                                <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <span class="text-muted fs-16"><i class="align-middle mdi mdi-dots-vertical"></i></span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="#">Today</a>
                                    <a class="dropdown-item" href="#">Last Week</a>
                                    <a class="dropdown-item" href="#">Last Month</a>
                                    <a class="dropdown-item" href="#">Current Year</a>
                                </div>
                            </div>
                        </div>
                    </div><!-- end card header -->
                    <div class="card-body">
                        <div class="table-responsive table-card">
                            <table class="table mb-0 align-middle table-borderless table-centered table-nowrap">
                                <thead class="text-muted table-light">
                                    <tr>
                                        <th scope="col" style="width: 62;">Active Page</th>
                                        <th scope="col">Active</th>
                                        <th scope="col">Users</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <a href="javascript:void(0);">/themesbrand/skote-25867</a>
                                        </td>
                                        <td>99</td>
                                        <td>25.3%</td>
                                    </tr><!-- end -->
                                    <tr>
                                        <td>
                                            <a href="javascript:void(0);">/dashonic/chat-24518</a>
                                        </td>
                                        <td>86</td>
                                        <td>22.7%</td>
                                    </tr><!-- end -->
                                    <tr>
                                        <td>
                                            <a href="javascript:void(0);">/skote/timeline-27391</a>
                                        </td>
                                        <td>64</td>
                                        <td>18.7%</td>
                                    </tr><!-- end -->
                                    <tr>
                                        <td>
                                            <a href="javascript:void(0);">/themesbrand/minia-26441</a>
                                        </td>
                                        <td>53</td>
                                        <td>14.2%</td>
                                    </tr><!-- end -->
                                    <tr>
                                        <td>
                                            <a href="javascript:void(0);">/dashon/dashboard-29873</a>
                                        </td>
                                        <td>33</td>
                                        <td>12.6%</td>
                                    </tr><!-- end -->
                                    <tr>
                                        <td>
                                            <a href="javascript:void(0);">/doot/chats-29964</a>
                                        </td>
                                        <td>20</td>
                                        <td>10.9%</td>
                                    </tr><!-- end -->
                                    <tr>
                                        <td>
                                            <a href="javascript:void(0);">/minton/pages-29739</a>
                                        </td>
                                        <td>10</td>
                                        <td>07.3%</td>
                                    </tr><!-- end -->
                                </tbody><!-- end tbody -->
                            </table><!-- end table -->
                        </div><!-- end -->
                    </div><!-- end cardbody -->
                </div><!-- end card -->
            </div><!-- end col -->
        </div><!-- end row -->
    @endif

    @if (Auth::user()->hasRole('ROLE_CD'))
    {{-- Title --}}
    <h3 class="mb-3">
        Tableau de bord
    </h3>
    {{-- Subtitle --}}
    <h4 class="fs-16 mb-1">{{ $departement->nom }}</h4>
    {{-- Subsubtitle --}}
    <p class="text-muted mb-0">Chef de département : {{ getCD($departement->id)->nom }} {{ getCD($departement->id)->prenom }}</p>
    
        <div class="row mt-3">
            <div class="col">
        
                <div class="h-100">
        
                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <!-- card -->
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                Nombre de filières</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                                {{ count($departement->filieres) }} filières
                                            </h4>
                                            <a href="{{route('filieres.index')}}" class="">Voir les filières</a>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-success rounded fs-3">
                                                <i class="bx bx-book-bookmark"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->
        
                        <div class="col-xl-3 col-md-6">
                            <!-- card -->
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                Nombre de classes</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                                {{ count(getClasseByDepartement($departement->id) )}} classes
                                            </h4>
                                            <a href="{{route('classes.index')}}" class="">Voir les classes</a>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-info rounded fs-3">
                                                <i class="bx bx-chalkboard"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->
        
                        <div class="col-xl-3 col-md-6">
                            <!-- card -->
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                Semestre impair</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="183.35">0</span>M
                                            </h4>
                                            <a href="" class="text-decoration-underline">See details</a>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-warning rounded fs-3">
                                                <i class="bx bx-user-circle"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->
        
                        <div class="col-xl-3 col-md-6">
                            <!-- card -->
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                Semestre pair</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">$<span class="counter-value" data-target="165.89">0</span>k
                                            </h4>
                                            <a href="" class="text-decoration-underline">Withdraw money</a>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-danger rounded fs-3">
                                                <i class="bx bx-wallet"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->
                    </div> <!-- end row-->
        
                    <div class="row">
                        <div class="col-xl-12">
                            @foreach ($cycles as $cycle)
                                @if(count(getClasseByDepartementByCycle($departement->id,$cycle->id))>0)
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">{{ $cycle->nom}} </h4>
                                        </div><!-- end card header -->
        
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table id="classesTable{{ $cycle->id }}" class="table align-middle table-bordered table-striped"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">Filière</th>
                                                            <th scope="col">Classe</th>
                                                            <th scope="col">Semestre impair</th>
                                                            <th scope="col">Semestre pair</th>
                                                            <th scope="col" style="width: 20px;">Action</th>
                                                        </tr>
                                                    </thead>
        
                                                    <tbody>
                                                        @foreach (getClasseByDepartementByCycle($departement->id,$cycle->id) as $classe)
                                                            @php 
                                                                $semestre1 = count(getEcueByClasseBySemestre($classe->id, getSemestre($classe->niveau)[0]));
                                                                $semestre2 = count(getEcueByClasseBySemestre($classe->id, getSemestre($classe->niveau)[1]));
                                                                $semestreFin1 = count(getEcueTermineByClasseBySemestre($classe->id, getSemestre($classe->niveau)[0]));
                                                                $semestreFin2 = count(getEcueTermineByClasseBySemestre($classe->id, getSemestre($classe->niveau)[1]));
                                                            @endphp
                                                            <tr>
                                                                <td>{{ $classe->filiere->nom }}</td>
                                                                <td>{{ $classe->nom }}</td>
                                                                <td>{{ $semestre1==0 ? '0' : arrondir_nombre(100*$semestreFin1/$semestre1) }}%</td>
                                                                <td>{{ $semestre2==0 ? '0' : arrondir_nombre(100*$semestreFin2/$semestre2) }}%</td>
                                                                <td><a href="{{-- {{ route('classes.show', ['class' => $classe->slug]) }} --}}"
                                                                    type="button" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                                    title="Voir"
                                                                    class="mb-1 ms-1 btn btn-sm btn-info btn-icon waves-effect waves-light"><i
                                                                        class="ri-eye-line"></i></a></td>
                                                            </tr>
                                                            
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
        
                </div> <!-- end .h-100-->
        
            </div> <!-- end col -->
        </div>
    @endif

@endsection