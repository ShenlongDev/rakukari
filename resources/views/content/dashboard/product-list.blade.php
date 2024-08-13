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
          <div>
            <h5 class="card-title text-primary card-page-title">商品リスト</h5>
            <form action="{{route('product_list')}}" method="get">
              <div class="d-flex justify-content-end gap-3">
                <input type="text" class="form-control form-control-sm" placeholder="検索" name="keyword" />
                <button type="submit" style="width:50px;" class="btn btn-primary">
                  <i class="bx bx-search"></i>
                </button>
              </div>
            </form>
          </div>

          <div class="table-responsive text-nowrap custom-horizontal-scroll">
            @if ( $products->isEmpty())
              <p>No prodcut</p>
            @else  
            <table class="table">
              <thead class="table-light">
                <tr>
                  <th style="width: 20px;" >
                    <div class="form-check">
                      <input class="form-check-input" style="width:20px; height:20px" type="checkbox" value="" checked="">
                    </div>
                  </th>
                  <th style="width: 20px; text-align: center;">No</th>
                  <th style="width: 100px; text-align: center;">商品画像</th>
                  <th style="width: 250px; text-align: center;"><a href="{{ url('/product-list?type=product_name&sort=') . $sort }}" >商品名</a></th>
                  <th style="width: 100px; text-align: center;">ASIN</th>
                  <th style="width: 100px; text-align: center;">JAN</th>
                  <th style="width: 50px; text-align: center;"><a href="{{ url('/product-list?type=register_price&sort=') . $sort }}" >登録時<br/>価格</a></th>
                  <th style="width: 50px; text-align: center;"><a href="{{ url('/product-list?type=target_price&sort=') . $sort }}" >目標価格</a></th>
                  <th style="width: 50px; text-align: center;">価格 <br> YAHOO<br>RAKUTEN</th>
                  <th style="width: 50px; text-align: center;">下落率 <br> YAHOO<br>RAKUTEN</th>
                  <th style="width: 100px; text-align: center;"><a href="{{ url('/product-list?type=updated_at&sort=') . $sort }}" >更新時間</a></th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0 product-text-size">
                  @foreach($products as $idx => $product)
                    <tr data-productId="{{$product['id']}}">
                      <td>
                        <div class="i check-info d-inline">
                          <input type="checkbox" class="form-check-input" id="{{ 'select-'.$product['id'] }}" name="{{ 'select-'.$product['id'] }}" />
                          <label for="{{ 'select-'.$product['id'] }}"></label>
                        </div>
                      </td>
                      <td style="text-align: center;">
                        {{($products->currentPage() - 1)* 50 + $idx + 1}}
                      </td>
                      <td>
                        <img src="{{$product['product_img_url']}}" alt="{{$product['product_name']}}" style="width: 100px; height:100px" >
                      </td>
                      <td>
                        <p style="width: 200px; white-space: normal; text-align: center;">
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
                        ￥{{ (int)$product['register_price']}}
                      </td>
                      <td style="text-align: center;">
                        ￥{{ (int)$product['target_price']}}
                      </td>
                      <td style="text-align: center;">
                        {{ (int)$product['yahoo_price'] ?? 'NA' }}
                        <br>
                        {{ (int)$product['rakuten_price'] ?? 'NA' }}
                      </td>
                      <td style="text-align: center;">
                        @if($product['register_price'] != 0)
                          @if($product['yahoo_price'] != 0)
                            {{round((($product['register_price'] - $product['yahoo_price']) / $product['register_price'] * 100), 2)}}%
                          @else
                            NA
                          @endif
                          <br>
                          @if($product['rakuten_price'] != 0)
                            {{round((($product['register_price'] - $product['rakuten_price']) / $product['register_price'] * 100), 2)}}%
                          @else
                            NA
                          @endif
                        @else
                          NA
                        @endif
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
<script>

</script>
@endsection
