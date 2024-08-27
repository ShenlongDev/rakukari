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


