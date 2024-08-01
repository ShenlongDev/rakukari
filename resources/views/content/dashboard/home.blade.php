@extends('layouts/contentNavbarLayout')

@section('title', 'Yahoo_Rakukari')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/dashboards-analytics.js')}}"></script>
@endsection


@section('content')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="d-flex justify-content-center" style="height:100vh; ">
        <h1 class="text-primary text-center home-text">
            <span style="font-weight: bold">
                Yahoo-Rakukari
            </span>
            をご利用いただき、ありがとうございます。
        </h1>
    </div>
  </div>

</div>
@endsection
