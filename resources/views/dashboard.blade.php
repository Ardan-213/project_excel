
@extends('layouts.app')

@section('title', 'Dashboard Monitoring PG2')

@section('page-title', 'Dashboard Monitoring PG2')

@section('content')

{{-- Ringkasan Data --}}
<div class="row">

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Total Lokasi
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    0
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                    Status NSFC
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    0
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                    Status JCSM
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    0
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                    Status JBSM
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    0
                </div>
            </div>
        </div>
    </div>

</div>


{{-- Grafik --}}
<div class="row">

    {{-- Bar Chart --}}
    <div class="col-xl-8 col-lg-7">

        <div class="card shadow mb-4">

            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Jumlah Lokasi Berdasarkan Wilayah
                </h6>
            </div>

            <div class="card-body">

                <div style="height: 320px;">
                    <canvas id="barChart"></canvas>
                </div>

            </div>

        </div>

    </div>


    {{-- Doughnut Chart --}}
    <div class="col-xl-4 col-lg-5">

        <div class="card shadow mb-4">

            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Distribusi Status Lokasi
                </h6>
            </div>

            <div class="card-body">

                <div style="height: 320px;">
                    <canvas id="doughnutChart"></canvas>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection


{{-- Memanggil Chart.js dan membuat grafik --}}
@push('scripts')

<script src="{{ asset('adminasset/vendor/chart.js/Chart.min.js') }}"></script>

<script>

// BAR CHART
var ctxBar = document.getElementById('barChart');

new Chart(ctxBar, {

    type: 'bar',

    data: {

        labels: [
            'AW01',
            'AW02',
            'AW03',
            'AW04',
            'AW05',
            'AW06',
            'AW07',
            'AW08',
            'AW09',
            'AW10',
            'AW11',
            'AW12',
            'AW13',
            'AW14',
            'AW15',
            'AW16',
            'AW17',
            'AW18',
            'AW19',
            'AW20',
            'AW21',
            'AW22',
            'AW23'
        ],

        datasets: [{

            label: 'Jumlah Lokasi',

            data: [
                10, 15, 12, 18, 20,
                14, 17, 22, 19, 25,
                16, 21, 24, 18, 20,
                13, 15, 19, 22, 17,
                25, 20, 30
            ],

            backgroundColor: 'rgba(78, 115, 223, 0.7)',

            borderColor: 'rgba(78, 115, 223, 1)',

            borderWidth: 1

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        scales: {

            yAxes: [{
                ticks: {
                    beginAtZero: true,
                    precision: 0
                }
            }]

        }

    }

});


// DOUGHNUT CHART
var ctxDoughnut = document.getElementById('doughnutChart');

new Chart(ctxDoughnut, {

    type: 'doughnut',

    data: {

        labels: [
            'NSFC',
            'JCSM',
            'JBSM'
        ],

        datasets: [{

            data: [60, 25, 15],

            backgroundColor: [
                '#1cc88a',
                '#f6c23e',
                '#e74a3b'
            ],

            hoverBackgroundColor: [
                '#17a673',
                '#dda20a',
                '#be2617'
            ],

            borderWidth: 1

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        legend: {
            position: 'bottom'
        },

        cutoutPercentage: 65

    }

});

</script>

@endpush
