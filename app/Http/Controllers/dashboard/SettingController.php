<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class SettingController extends Controller
{

  public function setting_view(Request $request)
  {
    $user = Auth::user();

    $oauth_code = $request->spapi_oauth_code;
    // $selling_partner_id = $request->selling_partner_id;
    
    if($oauth_code != ''){
      
      try {
        $baseUrl = 'https://api.amazon.com/auth/o2/token';
        $payload = [
            'grant_type' => 'authorization_code',
            'code' => $oauth_code,
            'client_id' => env('SELLING_PARTNER_APP_CLIENT_ID'),
            'client_secret' => env('SELLING_PARTNER_APP_CLIENT_SECRET')
        ];

        $options = [
            'http' => [
                'method' => 'POST',
                'header' => 'Content-Type: application/x-www-form-urlencoded',
                'content'=> http_build_query($payload),
                'ignore_errors'=>true
            ],
        ];

        $context = stream_context_create($options);
        if($response= file_get_contents($baseUrl,false,$context)){
          $data = json_decode($response,true);
          // 有効期限
          $hash['expires'] = isset($data['expires_in'])?$data['expires_in']:NULL;
          $hash['accessToken'] = isset($data['access_token'])?$data['access_token']:NULL;
          $hash['refreshToken'] = isset($data['refresh_token'])?$data['refresh_token']:NULL;

          $updatedUser = User::find($user->id);
          $updatedUser->sp_api_refresh_token = $hash['refreshToken'];
          $updatedUser->sp_api_token_get_date = date('Y-m-d H:i:s');
          $updatedUser->save();
        }
        return view('content.dashboard.setting', ['user' => $updatedUser]);
      } catch (\Throwable $th) {
        throw $th;
      }
    }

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
    $updatedUser->save();

    return view('content.dashboard.setting', ['user' => $updatedUser]);
  }
}
