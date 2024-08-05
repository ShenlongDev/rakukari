<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\YahooProduct;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class UserManagementController extends Controller
{

  public function user_list_view()
  {
    $users = User::all();
    return view('content.dashboard.user-list', ['users' => $users]);
  }

  public function user_permit(Request $request)
  {
    $id = $request['id'];
    $user = User::find($id);
    $user->is_permitted = $request['is_permitted'];
    $user->save();
  }

  public function user_delete(Request $request)
  {
    User::destroy($request['user_id']) ;
    $product_ids = YahooProduct::where('user_id', $request['userId'])->pluck('id');
    YahooProduct::destroy($product_ids);
    
    $users = User::all();
    return view('content.dashboard.user-list', ['users' => $users]);
  }
}
