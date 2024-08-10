<?php

namespace App\Http\Controllers\authentications;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;



class AuthController extends Controller
{

  public function login_view()
  {
    
    $user = Auth::user();
    if($user) {
      return redirect()->route('home');
    }
    return view('content.authentications.login');
    
  }
  
  public function login(Request $request) {

    $validator = Validator::make(
      $request->all(),
      [
        'email' => ['required', 'email'],
        'password' => ['required',],
      ],
      [
        'email.required' => 'メールフィールドは必須です。',
        'email.email' => 'メールは有効なメールアドレスである必要があります。',
        'password.required' => 'パスワードフィールドは必須です。',
      ]
    );

    if($validator->fails()){
      $notification = array(
        'message' => implode(' ', $validator->errors()->all()),
        'alert-type' => 'error'
      );
      return redirect()->back()->withInput()->with($notification);
    }

    $credentials = $request->only('email', 'password');

    // $user = User::where('email',  $request['email'])->first();

    // if($user && !($user->is_permitted)) {
    //   $notification = array(
    //     'message' => '管理者の承認を待っています。',
    //     'alert-type' => 'error'
    //   );
    //   return redirect()->back()->withInput()->with($notification);
    // }

    if(Auth::attempt($credentials)) {
      $request->session()->regenerate();
      $notification = array(
        'message' => 'ログイン成功',
        'alert-type' => 'success'
      );
      return redirect()->route('home')->with($notification);
    } else {
      $notification = array(
        'message' => 'メールアドレスまたはパスワードが正しくありません。',
        'alert-type' => 'error'
      );
      return redirect()->back()->withInput()->with($notification);
    }
  }
  
  public function logout()
  {
    $user = Auth::user();
    Auth::logout();
    Session::flush();
    return redirect()->route('login');
  }


  public function register_view()
  {
    return view('content.authentications.register');
  }


  
  public function register(Request $request) {

    $validator = Validator::make(
      $request->all(),
      [
        'name' => ['required'],
        'email' => ['required', 'email', 'unique:users'],
        'password' => ['required',],
      ],
      [
        'name.required' => '氏名フィールドは必須です。',
        'email.required' => 'メールフィールドは必須です。',
        'email.email' => 'メールは有効なメールアドレスである必要があります。',
        'email.unique' => 'メールアドレスがすでに登録されています。',
        'password.required' => 'パスワードフィールドは必須です。',
      ]
    );

    if($validator->fails()){
      $notification = array(
        'message' => implode(' ', $validator->errors()->all()),
        'alert-type' => 'error'
      );
      return redirect()->back()->withInput()->with($notification);
    }

    $notification = array(
      'message' => '新規登録成功',
      'alert-type' => 'success'
    );

    $data['name'] = $request['name'];
    $data['email'] = $request['email'];
    $data['password'] = Hash::make($request['password']);
    $data['role'] = 'user';
    $data['product_min_price'] = 2000;
    $data['product_max_price'] = 10000;
    $user = User::create($data);
    $user->save();

    return redirect()->route('login')->with($notification);
  }



  public function forgot_password_view()
  {
    return view('content.authentications.forgot-password');
  }

}

