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
    if($request['shipping_fee_include'] == 'include') {
        $updatedUser->shipping_fee_include = true;
    } else {
        $updatedUser->shipping_fee_include = false;
    }
    
    $updatedUser->product_min_price = $request['product_min_price'];
    $updatedUser->product_max_price = $request['product_max_price'];
    $updatedUser->rakuten_token_one = $request['rakuten_token_one'];
    $updatedUser->rakuten_token_two = $request['rakuten_token_two'];
    $updatedUser->rakuten_token_three = $request['rakuten_token_three'];
    $updatedUser->save();

    return view('content.dashboard.setting', ['user' => $updatedUser]);
  }
}
