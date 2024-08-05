@extends('layouts/blankLayout')

@section('title', 'Yahoo_Rakukari パスワードを忘れた方はこちら')

@section('page-style')
<!-- Page -->
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}">
@endsection

@section('content')
<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-4">

      <!-- Forgot Password -->
      <div class="card">
        <div class="card-body">
          <!-- Logo -->
          <div class="app-brand justify-content-center">
            <a href="{{url('/')}}" class="app-brand-link gap-2">
              <img src="{{asset('assets/img/yahoorakukari-logo.png')}}" class="auth-logo" alt="LOGO" >
            </a>
          </div>
          <!-- /Logo -->
          <h4 class="mb-2">パスワードをお忘れですか？🔒</h4>
          <p class="mb-4">メールアドレスを入力すると、パスワードをリセットするための手順が送信されます。</p>
          <form id="formAuthentication" class="mb-3" action="{{url('/')}}" method="GET">
            <div class="mb-3">
              <label for="email" class="form-label">メールアドレス</label>
              <input type="text" class="form-control" id="email" name="email" placeholder="info@yahoorakukari.com" autofocus>
            </div>
            <button class="btn btn-primary d-grid w-100">送信</button>
          </form>
          <div class="text-center d-flex justify-content-center">
            ログインは
            <a href="{{url('login')}}" class="d-flex align-items-center justify-content-center">
            こちら
            </a>
          </div>
        </div>
      </div>
      <!-- /Forgot Password -->
    </div>
  </div>
</div>
@endsection
