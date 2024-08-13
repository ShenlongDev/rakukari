@extends('layouts/contentNavbarLayout')

@section('title', 'YahooRaku')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/dashboards-analytics.js')}}"></script>
@endsection

<?php 
	if(empty($_GET['sort'])){
		$sort = "asc";
	}else if($_GET['sort'] == "asc") {
		$sort = "desc";
	}else {
		$sort = "asc";
	}

	if(empty($_GET['type'])) {
		$type = 'updated_at';
	} else {
		$type = $_GET['type'];
	}
?>

@section('content')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="card-body">
          <h5 class="card-title text-primary card-page-title">エラーリスト</h5>
          <div class="table-responsive text-nowrap custom-horizontal-scroll">
            @if ( $products->isEmpty())
                <p>No prodcut</p>
            @else
            <table class="table">
              <thead class="table-light">
                <tr>
                  <th style="width: 20px; text-align: center;">No</th>
                  <th style="width: 250px; text-align: center;">商品名</th>
                  <th style="width: 100px; text-align: center;">ASIN</th>
                  <th style="width: 100px; text-align: center;">JAN</th>
                  <th style="width: 100px; text-align: center;"><a href="" style="color: #212529;">更新時間</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                  @foreach($products as $idx => $product)
                    <tr data-productId="{{$product['id']}}">
                      <td style="text-align: center;">
                        {{($products->currentPage() - 1)* 50 + $idx + 1}}
                      </td>
                      <td>
                        <p style="white-space: normal; text-align: center;">
                          {{$product['product_name']}}
                        </p>
                      </td>
                      <td style="text-align: center;">
                        {{$product['asin']}}
                      </td>
                      <td style="text-align: center;">
                        {{$product['jan']}}
                      </td>
                      <td style="text-align: center;">
                          {{ \Carbon\Carbon::parse($product['updated_at'])->format('Y-m-d') }} <br>
                          {{ \Carbon\Carbon::parse($product['updated_at'])->format('H:i:s') }}  
                      </td>
                    </tr>
                  @endforeach
              </tbody>
            </table>
            @endif
            @if (count($products)) {{ $products->onEachSide(1)->links('content.dashboard.pagination')->with(['type' => $type, 'sort' => $sort]) }} @endif
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
