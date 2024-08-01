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
          <h5 class="card-title text-primary card-page-title">プロフィール</h5>
          <div class="mt-5">
            <form action="{{route('profile_update')}}" id="profile-form" method="post">
              @csrf
              <div class="mb-3">
                <label for="username" class="form-label">氏名*</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="ユーザー名" autofocus>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">メールアドレス*</label>
                <input type="text" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="info@rakukari.com">
              </div>
              <div class="d-flex justify-content-end">
                <button type="submit" id="profile-submit" class="btn btn-primary d-grid">
                  更新
                </button>
              </div>
            </form>
          </div>
          <hr>
          <div class="mt-5">
            <form action="{{route('password_update')}}" id="password-form" method="post">
              @csrf
              <div class="mb-3 form-password-toggle">
                <label class="form-label" for="password">パスワード*</label>
                <div class="input-group input-group-merge">
                  <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                  <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                </div>
              </div>
              <div class="mb-3 form-password-toggle">
                <label class="form-label" for="password-check">パスワード(確認用)*</label>
                <div class="input-group input-group-merge">
                  <input type="password" id="password-check" class="form-control" name="password-check" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                  <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                </div>
              </div>
              <div class="d-flex justify-content-end">
                <button type="submit" id="password-submit" class="btn btn-primary d-grid">
                  パスワード更新
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  document.getElementById('profile-submit').addEventListener('click', function(event) {
    event.preventDefault();
    var profileForm = document.getElementById('profile-form');
    var email = document.getElementById('email').value;
    var name = document.getElementById('name').value;
    
    if (email == '' || name == '' ) {
      toastr.warning("すべてのフィールドに入力してください。");
      return;
    } 
    profileForm.submit();
  });

  document.getElementById('password-submit').addEventListener('click', function(event) {
    event.preventDefault();
    var passwordForm = document.getElementById('password-form');
    var password = document.getElementById('password').value;
    var passwordCheck = document.getElementById('password-check').value;
    
    if (password === '' || passwordCheck === '' ) {
      toastr.warning("パスワードをご入力ください。");
      return;
    } 
    if(password != passwordCheck ) {
      toastr.warning("確認パスワードが一致しません。");
      return;
    }
    passwordForm.submit();
  });
</script>
@endsection
