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
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="card-body">
          <h5 class="card-title text-primary card-page-title">商品リスト</h5>
          <div class="table-responsive text-nowrap">
            <table class="table">
              <thead class="table-light">
                <tr>
                  <th rowspan="1" colspan="1" style="width: 20px;" >
                    <div class="form-check">
                      <input class="form-check-input" style="width:20px; height:20px" type="checkbox" value="" checked="">
                    </div>
                  </th>
                  <th rowspan="1" colspan="1" style="width: 20px;">No</th>
                  <th rowspan="1" colspan="1" style="width: 100px;">商品画像</th>
                  <th rowspan="1" colspan="1" style="width: 250px;"><a href="" style="color: #212529;">商品名</th>
                  <th rowspan="1" colspan="1" style="width: 100px;">ASIN</th>
                  <th rowspan="1" colspan="1" style="width: 100px;">JAN</th>
                  <th rowspan="1" colspan="1" style="width: 100px;"><a href="" style="color: #212529;">登録時<br/>価格</th>
                  <th rowspan="1" colspan="1" style="width: 100px;"><a href="" style="color: #212529;">目標価格</th>
                  <th rowspan="1" colspan="1" style="width: 100px;"><a href="" style="color: #212529;">現在価格</th>
                  <th rowspan="1" colspan="1" style="width: 100px;">下落率</th>
                  <th rowspan="1" colspan="1" style="width: 100px;"><a href="" style="color: #212529;">更新時間</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                @if ( $products->isEmpty())
                  <p>No prodcut</p>
                @else
                  @foreach($products as $item)
                    <tr data-productId="{{$item['id']}}">
                      <td rowspan="1" colspan="1">
                        <div class="icheck-info d-inline">
                          <input type="checkbox" id="{{ 'select-'.$item['id'] }}" name="{{ 'select-'.$item['id'] }}" />
                          <label for="{{ 'select-'.$item['id'] }}"></label>
                        </div>
                      </td>
                      <td rowspan="1" colspan="1">{{$item['updated_time']}}</td>
                    </tr>
                  @endforeach
                @endif

              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
