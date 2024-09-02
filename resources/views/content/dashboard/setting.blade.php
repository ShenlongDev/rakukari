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
                      <label class="form-label">AWS REFRESH TOKEN</label>
                      <div class="input-group input-group-merge">
                          <input type="text" class="form-control" name="aws_refresh_token" value="{{ old('aws_refresh_token', $user->aws_refresh_token )}}" />
                      </div>
                      <div class="mt-2">
                        <label class=" form-label">SELLING PARTNER APP CLIENT ID</label>
                        <div class="input-group input-group-merge">
                            <input type="text" class="form-control" name="aws_client_id" value="{{ old('aws_client_id', $user->aws_client_id )}}" />
                        </div>
                      </div>
                      <div class="mt-2 ">
                        <label class=" form-label">SELLING PARTNER APP CLIENT SECRET</label>
                        <div class="input-group input-group-merge">
                            <input type="text" class="form-control" name="aws_client_secret" value="{{ old('aws_client_secret', $user->aws_client_secret )}}" />
                        </div>
                      </div>
                      <div class="mt-2">
                        <label class=" form-label">AWS ACCESS KEY ID</label>
                        <div class="input-group input-group-merge">
                            <input type="text" class="form-control" name="aws_access_key" value="{{ old('aws_access_key', $user->aws_access_key )}}" />
                        </div>
                      </div>
                      <div class="mt-2">
                        <label class=" form-label">AWS SECRET ACCESS KEY</label>
                        <div class="input-group input-group-merge">
                            <input type="text" class="form-control" name="aws_access_secret_key" value="{{ old('aws_access_secret_key', $user->aws_access_secret_key )}}" />
                        </div>
                      </div>
                      <div class="mt-2">
                        <label class=" form-label">AWS SELLING PARTNER ROLE</label>
                        <div class="input-group input-group-merge">
                            <input type="text" class="form-control" name="aws_access_role_arn" value="{{ old('aws_access_role_arn', $user->aws_access_role_arn )}}" />
                        </div>
                      </div>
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
    document.getElementById('setting-update-check').addEventListener('click', function(event) {
      event.preventDefault();
      $("#setting_update").modal('show');
    });
  
    document.getElementById('setting-update-submit').addEventListener('click', function(event) {
      var settingForm = document.getElementById('setting-form');
      settingForm.submit();
    });
  </script>
@endsection


