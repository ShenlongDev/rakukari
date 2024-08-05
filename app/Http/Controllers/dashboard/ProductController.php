<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\YahooProduct;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Response;


class ProductController extends Controller
{
  public function product_list_view()
  {
    $user = Auth::user();
    $products = YahooProduct::where('user_id', $user->id)
                        ->where('status', 1)
                        ->orderBy('id', 'desc')
                        ->paginate(50);

		return view('content.dashboard.product-list',  compact('user', 'products'));
  }

  public function product_add()
  {
    $user = Auth::user();
    $products = YahooProduct::where('user_id', $user->id)
                        ->where('status', 1)
                        ->orderBy('id', 'desc')
                        ->paginate(50);

		return view('content.dashboard.product-add',  compact('user', 'products'));
  }

  public function change_product_register_percent(Request $request) {
		$req = $request->all();
		$user = User::find(Auth::user()->id);
		$user['product_register_percent'] = $req['product_register_percent'];
		$user->save();
		return $req['product_register_percent'];
	}

  public function get_registered_products_count(Request $request) {
		$user = User::find(Auth::user()->id);

    $registered_product_count = YahooProduct::where('user_id', $user->id)->count();
    
    return Response::json(['registered_product_count' => $registered_product_count], 200);
	}
  
  public function change_registering_status(Request $request) {
		$req = $request->all();
		$user = User::find(Auth::user()->id);
		$user['is_registering'] = $req['is_registering'];
		$user->save();
    
    return Response::json(['is_registering' => $user->is_registering], 200);
	}

  public function save_file_information_to_register_product(Request $request) {
		$req = $request->all();
		$user = User::find(Auth::user()->id);
		$user['current_registering_file_name'] = $req['csv_file_name'];
		$user['current_registering_product_count'] = $req['register_count'];
		$user->save();
	}

}
