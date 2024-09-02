<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class SettingController extends Controller
{

  public function setting_view()
  {
    $user = Auth::user();
    return view('content.dashboard.setting', ['user' => $user]);
  }
  
  public function setting_update(Request $request)
  {
    $user = Auth::user();

    $updatedUser = User::find($user->id);
    $updatedUser->ng_keyword = $request['ng_keyword'];
    $updatedUser->yahoo_token_one = $request['yahoo_token_one'];
    $updatedUser->yahoo_token_two = $request['yahoo_token_two'];
    $updatedUser->yahoo_token_three = $request['yahoo_token_three'];
    $updatedUser->rakuten_app_id_one = $request['rakuten_app_id_one'];
    $updatedUser->rakuten_app_id_two = $request['rakuten_app_id_two'];
    $updatedUser->rakuten_app_id_three = $request['rakuten_app_id_three'];
    $updatedUser->aws_refresh_token = $request['aws_refresh_token'];
    $updatedUser->aws_client_id = $request['aws_client_id'];
    $updatedUser->aws_client_secret = $request['aws_client_secret'];
    $updatedUser->aws_access_key = $request['aws_access_key'];
    $updatedUser->aws_access_secret_key = $request['aws_access_secret_key'];
    $updatedUser->aws_access_role_arn = $request['aws_access_role_arn'];
    $updatedUser->save();

    return view('content.dashboard.setting', ['user' => $updatedUser]);
  }
}
