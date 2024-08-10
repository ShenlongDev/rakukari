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


@section('content')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="card-body">
          <h5 class="card-title text-primary card-page-title">設定</h5>
          <form action="{{route('setting_update')}}" method="post">
            @csrf
                <div class="mt-3">
                    <label class="form-label" for="password-check">NG</label>
                    <div class="">
                        <input type="text" class="form-control" name="ng_keyword" value="{{ old('ng_keyword', $user->ng_keyword )}}" />
                        <p class="mt-1 text-danger">半角スペース区切りでAND条件として複数登録可</p>
                    </div>
                </div>
                <div class="mt-3">
                    <label class="setting-label" for="shipping-radio">
                        送料
                    </label>
                    <div id="shipping-radio" class="d-flex justify-content-start gap-3">
                        <div class="form-check">
                            <input name="shipping_fee_include" class="form-check-input" type="radio" value="include" {{ $user->shipping_fee_include ? "checked" : ""}} id="shipping-fee-included" />
                            <label class="form-check-label" for="shipping-fee-included">
                                含む
                            </label>
                        </div>
                        <div class="form-check">
                            <input name="shipping_fee_include" class="form-check-input" type="radio" value="without" {{ $user->shipping_fee_include ? "" : "checked"}} id="shipping-fee-without" />
                            <label class="form-check-label" for="shipping-fee-without">
                                含まない
                            </label>
                        </div>
                    </div>
                </div>
                <div class="mt-3 ">
                    <label class="setting-label" for="price-range">
                        登録対象価格範囲
                    </label>
                    <div id="price-range" class="d-flex justify-content-start align-items-center gap-3">
                        <input class="form-control" type="number" name="product_min_price" value="{{ old('product_min_price', $user->product_min_price )}}" type="text" placeholder="2000"  />
                        <span class="setting-label">
                            円~
                        </span>
                        <input class="form-control" type="number" name="product_max_price" value="{{ old('product_max_price', $user->product_max_price )}}" type="text" placeholder="100000"  />
                        円
                    </div>
                </div>
                <hr class="mt-5">
                <div class="mt-3">
                    <label class="form-label" for="password-check">YahooShopping API KEY</label>
                    <div class="input-group input-group-merge">
                        <input type="text" class="form-control" name="yahoo_token_one" value="{{ old('yahoo_token_one', $user->yahoo_token_one )}}" />
                    </div>
                    <div class="mt-2 input-group input-group-merge">
                        <input type="text" class="form-control" name="yahoo_token_two" value="{{ old('yahoo_token_two', $user->yahoo_token_two )}}" />
                    </div>
                    <div class="mt-2 input-group input-group-merge">
                        <input type="text" class="form-control" name="yahoo_token_three" value="{{ old('yahoo_token_three', $user->yahoo_token_three )}}" />
                    </div>
                </div>
                <div class="mt-3">
                    <label class="form-label" for="password-check">Rakuten APP ID</label>
                    <div class="input-group input-group-merge">
                        <input type="text" class="form-control" name="rakuten_app_id" value="{{ old('rakuten_app_id', $user->rakuten_app_id )}}" />
                    </div>
                </div>
                <div class="mt-3 d-flex justify-content-end">
                    <button type="submit" id="password-submit" class="btn btn-primary d-grid">
                        更新
                    </button>
                </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection


