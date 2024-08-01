@extends('layouts/blankLayout')

@section('title', 'Yahoo_Rakukari登録')

@section('page-style')
<!-- Page -->
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}">
@endsection


@section('content')
<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner">
      <!-- Register Card -->
      <div class="card">
        <div class="card-body">
          <!-- Logo -->
          <div class="app-brand justify-content-center">
            <a href="{{url('/')}}" class="app-brand-link gap-2">
              <img src="{{asset('assets/img/yahoorakukari-logo.png')}}" class="auth-logo" alt="LOGO" >
            </a>
          </div>
          <!-- /Logo -->
          <form class="mb-3" id="register-form" action="{{url('register')}}" method="POST">
            @csrf
            <div class="mb-3">
              <label for="username" class="form-label">氏名*</label>
              <input type="text" class="form-control" id="username" name="name" value="{{old('name')}}" placeholder="ユーザー名" autofocus>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">メールアドレス*</label>
              <input type="text" class="form-control" id="email" name="email" value="{{old('email')}}" placeholder="info@yahoorakukari.com">
            </div>
            <div class="mb-3 form-password-toggle">
              <label class="form-label" for="password">パスワード*</label>
              <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
              </div>
            </div>

            <div class="mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms">
                <label class="form-check-label" for="terms-conditions">
                  利用規約に
                  <a href="javascript:void(0);">同意</a>
                  します。
                </label>
              </div>
            </div>
            <button id="submitButton" class="btn btn-primary d-grid w-100">
              登録
            </button>
          </form>

          <p class="text-center">
            <span>アカウントをお持ちの方は</span>
            <a href="{{url('login')}}">
              <span>こちら</span>
            </a>
          </p>
        </div>
      </div>
      <!-- Register Card -->
    </div>
  </div>
</div>
<script>
  document.getElementById('submitButton').addEventListener('click', function(event) {
    event.preventDefault();
    var registerForm = document.getElementById('register-form');
    var checkTerm = document.getElementById('terms-conditions').checked;
    var username = document.getElementById('username').value;
    var email = document.getElementById('email').value;
    var password = document.getElementById('password').value;
    
    if (email === '' || password === '' || username === '') {
      toastr.warning("すべてのフィールドに入力してください。");
      return;
    } 

    if (!checkTerm) {
      toastr.warning("利用規約に同意してください。");
    } else {
      registerForm.submit();
    }
  });
</script>
@endsection


