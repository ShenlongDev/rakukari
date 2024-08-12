<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Response;


class ProductController extends Controller
{
  public function product_list_view()
  {
    $user = Auth::user();
    $products = Product::where('user_id', $user->id)
                        ->where('status', 1)
                        ->orderBy('id', 'desc')
                        ->paginate(50);

		return view('content.dashboard.product-list',  compact('user', 'products'));
  }

  public function product_add()
  {
    $user = Auth::user();
    $products = Product::where('user_id', $user->id)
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

    $registered_product_count = Product::where('user_id', $user->id)->count();
    
    return Response::json(['registered_product_count' => $registered_product_count], 200);
	}
  
  public function change_registering_status(Request $request) {
		$req = $request->all();
		$user = User::find(Auth::user()->id);
		$user['is_registering'] = $req['is_registering'];
		$user->save();
    
    return Response::json(['is_registering' => $user->is_registering], 200);
	}

  public function pause_resume_registering(Request $request) {
		$req = $request->all();
		$user = User::find(Auth::user()->id);
    if($user['is_registering'] == "register") {
      $user['is_registering'] = "pause";
    } elseif($user['is_registering'] == "pause") {
      $user['is_registering'] = "register";
    } else {
      $user['is_registering'] = "stop";
    }
		$user->save();
    
    return Response::json(['is_registering' => $user->is_registering], 200);
	}

  public function save_file_information_to_register_product(Request $request) {
		$req = $request->all();
		$user = User::find(Auth::user()->id);
		$user['current_registering_file_name'] = $req['csv_file_name'];
		$user['current_file_register_count'] = $req['current_file_register_count'];
		$user['current_registering_product_count'] = 0;
		$user->save();
	}
  
  public function check_updated_product_registering_status(Request $request) {
		$user = User::find(Auth::user()->id);
    return Response::json([
      'current_file_register_count' => $user->current_file_register_count,
      'current_registering_product_count' => $user->current_registering_product_count,
    ], 200);
	}


  public function reset_product_register(Request $request) {
		$req = $request->all();
		$user = User::find(Auth::user()->id);
		$user['current_registering_file_name'] = "";
		$user['current_registering_product_count'] = 0;
		$user['current_file_register_count'] = 0;
		$user->save();
	}




  public function alert_with_mail(Request $request) {
    $res = $request->all();
    $user = User::find($res['user_id']);
    
    if (!$user) {
      return response()->json(['error' => 'User not found'], 404);
    }
    
    $product = Product::where('user_id', $user->id)
                      ->where('jan', $res['product_code'])
                      ->first();
    
    if (!$product) {
        return response()->json(['error' => 'Product not found'], 404);
    }
    
    $product->is_mailed = 1;

    $details = [
        'email' => $user->email,
        'name' => $user->name,
        'product_name' => $product->product_name,
        'register_price' => $product->register_price,
        'target_price' => $product->target_price,
        'yahoo_price' => $product->yahoo_price,
        'rakuten_price' => $product->rakuten_price,
        'product_price_with_shipping_fee' => $product->product_price_with_shipping_fee,
        'yahoo_shop_url' => $product->yahoo_shop_url,
        'rakuten_shop_url' => $product->rakuten_shop_url,
        'asin' => $product->asin,
    ];

    // Mail::to($details['email'])
    //     ->send(new \App\Mail\AlertMail($details));

    if ($product->product_price_with_shipping_fee == 0) {
        $new_register_price = $product->rakuten_price;
    } else {
        $new_register_price = min($product->product_price_with_shipping_fee, $product->rakuten_price);
    }

    $product->register_price = $new_register_price;
    $product->target_price = round($new_register_price * $user->product_register_percent / 100);
    
    // Save the updated product
    $product->save();

    return response()->json(['success' => 'Email sent and product updated successfully']);
  }

}
