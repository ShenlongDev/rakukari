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
          <form action="{{route('setting_update')}}" id="setting-form" method="post">
            @csrf
                <div class="mt-3">
                    <label class="form-label">NG</label>
                    <div class="">
                        <input type="text" class="form-control" name="ng_keyword" value="{{ old('ng_keyword', $user->ng_keyword )}}" />
                        <p class="mt-1 text-danger">半角スペース区切りでAND条件として複数登録可</p>
                    </div>
                </div>
                <hr class="my-5">                
                <div class="mt-3">
                    <label class="form-label">AWS SP-API KEY</label>
                    <div class="mt-3">
                      @if($user->sp_api_refresh_token == NULL)
                        <div class="mb-2">
                          <button type="button" class="btn btn-primary d-grid " onclick="connect_amazon_sellercentral()" >セラーセントラルに移動して接続する</button>
                        </div>
                      @else
                        @php
                          $expires = date('Y-m-d',strtotime($user->sp_api_token_get_date.' +1 year'));
                          $expires_date = date('Y年m月d日',strtotime($expires));
                          $diffdays = (strtotime($user->sp_api_token_get_date.' +1 year') - strtotime(date('Y-m-d'))) / (3600*24);
                        @endphp
                          <div class="input-group input-group-static my-1">
                            @if($diffdays<0)
                              <label class="text-danger">Amazon接続有効期限：{{ $expires_date }} 期限切れ</label>
                            @elseif($diffdays < 30)
                              <label class="text-warning"> Amazon接続有効期限：{{ $expires_date }} まもなく期限切れ</label>
                            @else
                              <label> Amazon接続有効期限：{{ $expires_date }} </label>
                            @endif
                        </div>
                        @if($diffdays<0 || $diffdays < 30)
                          <button type="button" class="btn btn-warning d-grid" onclick="connect_amazonsellercentral()" >セラーセントラルに移動して再接続</button>
                          <p>※Amazonアプリ接続の有効期限は1年間です。お手数ですが、有効期限が切れる前に再度接続をお願いいたします。</p>
                        @endif
                      @endif
                    </div>
                </div>
                <hr class="my-5">
                <div class="mt-3">
                    <label class="form-label">YahooShopping API KEY</label>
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
                <hr class="my-5">
                <div class="mt-3">
                    <label class="form-label">Rakuten APP ID</label>
                    <div class="input-group input-group-merge">
                        <input type="text" class="form-control" name="rakuten_app_id_one" value="{{ old('rakuten_app_id_one', $user->rakuten_app_id_one )}}" />
                    </div>
                    <div class="mt-2 input-group input-group-merge">
                        <input type="text" class="form-control" name="rakuten_app_id_two" value="{{ old('rakuten_app_id_two', $user->rakuten_app_id_two )}}" />
                    </div>
                    <div class="mt-2 input-group input-group-merge">
                        <input type="text" class="form-control" name="rakuten_app_id_three" value="{{ old('rakuten_app_id_three', $user->rakuten_app_id_three )}}" />
                    </div>
                </div>
                <div class="mt-3 d-flex justify-content-end">
                    <button type="submit" id="setting-update-check" class="btn btn-primary d-grid">
                        更新
                    </button>
                </div>
          </form>
        </div>
      </div>
    </div>
    
    <div class="modal fade " id="setting_update" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalFullTitle">設定を更新します。</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>                    
            <div class="modal-body">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">いいえ</button>
              <button type="button" class="btn btn-primary" id="setting-update-submit">はい</button>
            </div>
          </div>
        </div>
    </div>
  </div>

</div>

<script>
  const application_id = "amzn1.sp.solution.a27a4114-5239-480e-8d86-2ec19f14f49f";
  
  document.getElementById('setting-update-check').addEventListener('click', function(event) {
    event.preventDefault();
    $("#setting_update").modal('show');
  });

  document.getElementById('setting-update-submit').addEventListener('click', function(event) {
    var settingForm = document.getElementById('setting-form');
    settingForm.submit();
  });

      
  function connect_amazon_sellercentral(){
    var connect_url = `https://sellercentral.amazon.co.jp/apps/authorize/consent?application_id=${application_id}&state=stateexample&version=beta`;
    window.location.href = connect_url;
  }
</script>
@endsection


