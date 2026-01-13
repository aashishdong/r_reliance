@extends('layouts.backend_components.layout.app')

@section('title', 'Dashboard')

@section('content')
    <!--begin::Row-->
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        
        <!--begin::Col (Total Books)-->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush h-md-50 mb-5 mb-xl-10" style="background-color: #F1416C; background-image:url('{{ asset('metronic/media/patterns/vector-1.png') }}')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">{{ number_format($totalBooks) }}</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Total Books</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <a href="{{ route('books.index') }}" class="btn btn-sm btn-light-danger w-100 mb-2">View All Books</a>
                    </div>
                </div>
            </div>

            <div class="card card-flush h-md-50 mb-5 mb-xl-10">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-dark me-2 lh-1 ls-n2">{{ number_format($totalAuthors) }}</span>
                        <span class="text-gray-400 pt-1 fw-semibold fs-6">Total Authors</span>
                    </div>
                </div>
                <div class="card-body d-flex flex-column justify-content-end pe-0">
                    <a href="{{ route('authors.index') }}" class="btn btn-sm btn-light-primary w-100">Manage Authors</a>
                </div>
            </div>
        </div>
        <!--end::Col-->

        <!--begin::Col (Stats Wrapper)-->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush h-md-50 mb-5 mb-xl-10">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-dark me-2 lh-1 ls-n2">{{ number_format($totalDistributors) }}</span>
                        <span class="text-gray-400 pt-1 fw-semibold fs-6">Distributors</span>
                    </div>
                </div>
                <div class="card-body pt-2 pb-4 d-flex flex-wrap align-items-center">
                    <div class="d-flex flex-column content-justify-center flex-row-fluid">
                       <div class="d-flex fw-semibold align-items-center">
                            <div class="bullet w-8px h-3px rounded-2 bg-success me-3"></div>
                            <div class="text-gray-500 flex-grow-1 me-4">Provinces</div>
                            <div class="fw-bolder text-gray-700 text-xxl-end">{{ $distributorsByProvince->count() }}</div>
                        </div>
                        <div class="d-flex fw-semibold align-items-center my-3">
                            <div class="bullet w-8px h-3px rounded-2 bg-primary me-3"></div>
                            <div class="text-gray-500 flex-grow-1 me-4">Districts</div>
                            <div class="fw-bolder text-gray-700 text-xxl-end">{{ $distributorsByDistrict->count() }}</div>
                        </div>
                        <a href="{{ route('distributors.index') }}" class="btn btn-sm btn-light fs-8 fw-bold mt-2">View Map</a>
                    </div>
                </div>
            </div>

            <div class="card card-flush h-md-50 mb-5 mb-xl-10">
                 <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-dark me-2 lh-1 ls-n2">{{ number_format($totalVideos) }}</span>
                        <span class="text-gray-400 pt-1 fw-semibold fs-6">Videos</span>
                    </div>
                </div>
                <div class="card-body pt-2 pb-4 d-flex flex-wrap align-items-center">
                    <div class="d-flex flex-column content-justify-center flex-row-fluid">
                        <div class="d-flex fw-semibold align-items-center mb-3">
                            <div class="text-gray-500 flex-grow-1 me-4">Blogs Count</div>
                            <div class="fw-bolder text-gray-700 text-xxl-end">{{ number_format($totalBlogs) }}</div>
                        </div>
                        <a href="{{ route('videos.index') }}" class="btn btn-sm btn-light-danger w-100">Manage Videos</a>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Col-->

        <!--begin::Col (Quick Actions)-->
        <div class="col-xxl-6">
            <div class="card card-flush mb-5 mb-xl-10">
                <div class="card-header pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">Quick Actions</span>
                        <span class="text-muted mt-1 fw-semibold fs-7">Create new capabilities</span>
                    </h3>
                </div>
                <div class="card-body pt-5">
                    <div class="row g-5">
                        <div class="col-4">
                            <a href="{{ route('books.create') }}" class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary d-flex flex-column align-items-center justify-content-center w-100 p-5">
                                <i class="ki-duotone ki-book fs-2x mb-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                <span class="fw-bold">Add Book</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="{{ route('authors.index') }}" class="btn btn-outline btn-outline-dashed btn-outline-success btn-active-light-success d-flex flex-column align-items-center justify-content-center w-100 p-5">
                                <i class="ki-duotone ki-user fs-2x mb-2"><span class="path1"></span><span class="path2"></span></i>
                                <span class="fw-bold">Add Author</span>
                            </a>
                        </div>
                         <div class="col-4">
                            <a href="{{ route('distributors.index') }}" class="btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info d-flex flex-column align-items-center justify-content-center w-100 p-5">
                                <i class="ki-duotone ki-map fs-2x mb-2"><span class="path1"></span><span class="path2"></span></i>
                                <span class="fw-bold">Add Distributor</span>
                            </a>
                        </div>
                         <div class="col-4">
                            <a href="{{ route('blogs.index') }}" class="btn btn-outline btn-outline-dashed btn-outline-warning btn-active-light-warning d-flex flex-column align-items-center justify-content-center w-100 p-5">
                                <i class="ki-duotone ki-document h-2 mb-2 fs-2x"><span class="path1"></span><span class="path2"></span></i>
                                <span class="fw-bold">Add Blog</span>
                            </a>
                        </div>
                         <div class="col-4">
                            <a href="{{ route('videos.index') }}" class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger d-flex flex-column align-items-center justify-content-center w-100 p-5">
                                <i class="ki-duotone ki-youtube fs-2x mb-2"><span class="path1"></span><span class="path2"></span></i>
                                <span class="fw-bold">Add Video</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
             <!--begin::Recent Books-->
            <div class="card card-xl-stretch mb-5 mb-xl-10">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">Recent Books</span>
                        <span class="text-muted mt-1 fw-semibold fs-7">Latest additions</span>
                    </h3>
                </div>
                <div class="card-body pt-5">
                     <div class="table-responsive">
                        <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                            <thead>
                                <tr class="fw-bold text-muted">
                                    <th class="min-w-150px">Title</th>
                                    <th class="min-w-140px">Author</th>
                                    <th class="min-w-100px text-end">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentBooks as $book)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="d-flex justify-content-start flex-column">
                                                <a href="#" class="text-dark fw-bold text-hover-primary fs-6">{{ $book->title }}</a>
                                                <span class="text-muted fw-semibold text-muted d-block fs-7">{{ $book->subject ?? 'N/A' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-dark fw-bold text-hover-primary d-block fs-6">{{ $book->author ? $book->author->name : 'Unknown' }}</span>
                                    </td>
                                    <td class="text-end">
                                        <span class="text-dark fw-bold d-block fs-6">Rs. {{ $book->price }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--end::Recent Books-->
        </div>
        <!--end::Col-->
    </div>
    <!--end::Row-->

    <!--begin::Row (Infographics)-->
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <!-- Books by Subject Chart -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 mb-md-5 mb-xl-10">
            <div class="card card-flush h-xl-100">
                <div class="card-header pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">Books by Subject</span>
                    </h3>
                </div>
                <div class="card-body pt-2 pb-4 d-flex align-items-center">
                    <div id="books_by_subject_chart" style="height: 350px; width: 100%;"></div>
                </div>
            </div>
        </div>

        <!-- Books by Subject Chart -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-6 mb-md-5 mb-xl-10">
            <div class="card card-flush h-xl-100">
                <div class="card-header pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">Books by Grade</span>
                    </h3>
                </div>
                <div class="card-body pt-2 pb-4 d-flex align-items-center">
                    <div id="books_by_grade_chart" style="height: 350px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
         <div class="col-xl-6">
            <div class="card card-flush h-xl-100">
                <div class="card-header pt-7">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-gray-800">Distributors by Province</span>
                    </h3>
                </div>
                 <div class="card-body pt-2 pb-4 d-flex align-items-center">
                    <div id="distributors_by_province_chart" style="height: 350px; width: 100%;"></div>
                </div>
            </div>
        </div>
         <div class="col-xl-6">
            <div class="card card-flush h-xl-100">
               <div class="card-header pt-7">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-gray-800">Top Districts (Distributors)</span>
                    </h3>
                </div>
                <div class="card-body pt-5">
                    <div class="table-responsive">
                         <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                            <thead>
                                <tr class="fw-bold text-muted">
                                    <th class="min-w-150px">District</th>
                                    <th class="min-w-100px text-end">Count</th>
                                    <th class="min-w-100px text-end">Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($distributorsByDistrict as $dist)
                                <tr>
                                    <td><span class="text-dark fw-bold d-block fs-6">{{ $dist['district'] }}</span></td>
                                    <td class="text-end"><span class="text-dark fw-bold d-block fs-6">{{ $dist['count'] }}</span></td>
                                    <td class="text-end">
                                        @php $percent = $totalDistributors > 0 ? round(($dist['count'] / $totalDistributors) * 100, 1) : 0; @endphp
                                        <span class="badge badge-light-primary">{{ $percent }}%</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Row-->

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Books by Subject
        var subjectOptions = {
            series: [{
                name: 'Books',
                data: @json($booksBySubject->pluck('count'))
            }],
            chart: {
                type: 'bar',
                height: 350
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: true,
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: @json($booksBySubject->pluck('subject')),
            },
            colors: ['#009ef7']
        };
        var subjectChart = new ApexCharts(document.querySelector("#books_by_subject_chart"), subjectOptions);
        subjectChart.render();

        // Books by Grade
        var gradeOptions = {
             series: [{
                name: 'Books',
                data: @json($booksByGrade->pluck('count'))
            }],
            chart: {
                type: 'bar',
                height: 350
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: false,
                    columnWidth: '55%',
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: @json($booksByGrade->pluck('class')),
            },
             colors: ['#7239ea']
        };
        var gradeChart = new ApexCharts(document.querySelector("#books_by_grade_chart"), gradeOptions);
        gradeChart.render();

         // Distributors by Province
        var provinceOptions = {
            series: @json($distributorsByProvince->pluck('count')),
            chart: {
                type: 'donut',
                height: 350
            },
            labels: @json($distributorsByProvince->pluck('province')),
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 200
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }],
            colors: ['#50cd89', '#f1416c', '#009ef7', '#ffc700', '#7239ea', '#181c32']
        };
        var provinceChart = new ApexCharts(document.querySelector("#distributors_by_province_chart"), provinceOptions);
        provinceChart.render();
    });
</script>
@endpush

