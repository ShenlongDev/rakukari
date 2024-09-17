<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Response;
use ZipArchive;
use Illuminate\Support\Facades\Mail;


class ProductController extends Controller
{
  public function product_list_view(Request $request)
  {
    $user = Auth::user();
    $products = Product::where('user_id', $user->id)
                        ->where('status', 1)
                        ->orderBy('id', 'desc')
                        ->paginate(50);

    $sort = $request->sort ?? "";
    $type = $request->type ?? "";

    $keyword = $request->keyword ?? "";

    if($keyword != "") {
      $k = explode(' ', $request->keyword);
		
      for ($i = 0; $i < count($k); $i++) {
        $GLOBALS['pattern'] = '%'.$k[$i].'%';
        $products = Product::where('user_id', $user->id)
                ->where('status', 1)
                ->where(function($query) {
                  $query->where('product_name', 'like', $GLOBALS['pattern'])
                        ->orWhere('jan', 'like', $GLOBALS['pattern'])
                        ->orWhere('asin', 'like', $GLOBALS['pattern']);
                })
                ->paginate(50);
      }
  		return view('content.dashboard.product-list',  ['user' => $user, 'products' => $products,  ]);
    }
    
    if($sort == ""){
      $products = Product::where('user_id', $user->id)
        ->where('status', 1)
        ->orderBy('id', 'desc')
        ->paginate(50);

    }else {			
      $products = Product::where('user_id', $user->id)
        ->where('status', 1)
        ->orderBy($type, $sort)
        ->paginate(50);
    }

		return view('content.dashboard.product-list',  ['user' => $user, 'products' => $products,'sort' => $sort, 'type' => $type ]);
  }

  public function get_all_products() {
		$user = Auth::user();
		$products = Product::select('id')->where('user_id', $user->id)->where('status', 1)->get();
		
    return Response::json(['products' => $products], 200);
	}

  public function delete_products(Request $request) {
		$product_ids = json_decode($request['product_ids']);

    foreach(array_chunk($product_ids, 500) as $chunked_array) {
			Product::whereIn('id', $chunked_array)->delete();
		};
    
    return Response::json(200);
	}

  public function product_add()
  {
    $user = Auth::user();
		return view('content.dashboard.product-add',  compact('user'));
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

    $registered_product_count = Product::where('user_id', $user->id)->where('status', true)->count();
    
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

    $yahoo_affiliate = "&affiliate_type=vc&affiliate_id=https%3A%2F%2Fck.jp.ap.valuecommerce.com%2Fservlet%2Freferral%3Fsid%3D3546031%26pid%3D889465342%26vc_url%3D";
    $rakuten_affiliate = "";

    $details = [
        'email' => $user->email,
        'name' => $user->name,
        'product_name' => $product->product_name,
        'register_price' => $product->register_price,
        'target_price' => $product->target_price,
        'yahoo_price' => intval(str_replace(",", "", $product->yahoo_price)),
        'rakuten_price' => intval(str_replace(",", "", $product->rakuten_price)),
        'yahoo_shop_url' => $product->yahoo_shop_url . $yahoo_affiliate,
        'rakuten_shop_url' => $product->rakuten_shop_url . $rakuten_affiliate,
        'asin' => $product->asin,
    ];

    Mail::to($details['email'])
        ->send(new \App\Mail\AlertMail($details));

    $new_register_price = min($product->yahoo_price, $product->rakuten_price);

    $product->register_price = $new_register_price;
    $product->target_price = round($new_register_price * $user->product_register_percent / 100);
    $product->save();

    return response()->json(['success' => 'Email sent and product updated successfully']);
  }

  public function product_error_view()  {
    $user = Auth::user();
    $products = Product::where('user_id', $user->id)
                        ->where('status', 0)
                        ->orderBy('id', 'desc')
                        ->paginate(50);

		return view('content.dashboard.product-error',  compact('products'));
  }


  
	public function direct_price_update(Request $request) {
		$user = User::where('email', $request['email'])->first();
		if ($user->is_permitted == 0) {
			return redirect()->route('login');
		}

		$product = Product::where('user_id', $user['id'])->where('jan', $request['jan'])->first();
		if ($product == null) {
      return;
		}

		$product->user_id = $user['id'];
		// $product->product_img_url = $request['product_img_url'];
		// $product->product_name = $request['product_name'];
		// $product->asin = null;
		// $product->jan = $request['jan'];
		$product->register_price = $request['register_price'];
		$product->target_price = $request['target_price'];

    if($request['shop_type'] == "yahoo") {
      $product->yahoo_shop_url = "https://ck.jp.ap.valuecommerce.com/servlet/referral?sid=3546031&pid=888145296&vc_url='" . urlencode($request['yahoo_shop_url']);
    } 
    if($request['shop_type'] == "rakuten") {
      $product->yahoo_shop_url = $request['rakuten_shop_url'];
    } 

		$product->save();

		return redirect()->route('product_list');
	}


  public function download_extension() {
		$zip = new ZipArchive();
		$file = 'google_extension/background.js';
		$current = file_get_contents($file);
    
    $current = '

      chrome.action.onClicked.addListener((tab) => {
        chrome.scripting.executeScript({
          target: {tabId: tab.id},
          function: openYahooRakuExtension
        });
      });

      function openYahooRakuExtension() {
          yahoo_product_information_register();
          rakuten_product_information_register();

          // Function to handle Yahoo product registration
          function yahoo_product_information_register() {
              const email = "' . Auth::user()->email . '";


              // Attempt to retrieve Yahoo product details
              const janElement = document.getElementById("itm_cat");
              const priceElement = document.querySelector(`.styles_price__7WGwS[itemprop="price"]`);
              const urlElement = document.querySelector(`meta[property="og:url"]`);

              if (janElement && priceElement && urlElement) {
                  let priceText = priceElement.textContent;
                  let price = priceText.replace(/[^\d]/g, ""); 
                  let yahoo_price = parseInt(price, 10);

                  const jan = janElement.innerHTML.match(/\d{13}/)?.[0];

                  const yahoo_shop_url = urlElement.content;

                  // Inject the form into the target element
                  const inject = 
                      `<form target="_blank" method="get" style="width:400px; height:150px; background:lightblue; z-index:99; position:relative; padding:20px" action="https://yahooraku.xyz/direct-price-update">
                          <div class="form-group">
                              <label for="titles">${email}</label>
                              <div style="margin-top: 10px;">
                                  <label for="target_price">目標価格</label>
                                  <input type="number" class="form-control" id="target_price" name="target_price" placeholder="1000" style="width: 150px !important; border:1px solid black;" />
                                  円になったら通知する
                              </div>
                              <input type="hidden" name="shop_type" value="yahoo" />
                              <input type="hidden" name="email" value="${email}" />
                              <input type="hidden" name="jan" value="${jan}" />
                              <input type="hidden" name="register_price" value="${yahoo_price}" />
                              <input type="hidden" name="yahoo_shop_url" value="${yahoo_shop_url}" />
                              <div style="margin-top: 10px;">
                                  <button type="submit" style="background:#3630a3;color:white; padding:5px; border-radius: 4px">トラッキング登録</button>
                              </div>
                          </div>
                      </form>`;

                  const target = document.getElementById("prcdsp");
                  if (target) {
                      target.innerHTML += inject;
                  } else {
                      console.error("Target element for injection not found.");
                  }
              } else {
                  console.error("Required elements for Yahoo product registration not found.");
              }
          }

          // Function to handle Rakuten product registration
          function rakuten_product_information_register() {
              const email = "' . Auth::user()->email . '";

              // Attempt to retrieve Rakuten product details
              const productDetailElement = document.getElementsByClassName("product-details--1NZnP")[0];
              const productDescriptionElement = document.getElementsByClassName("product-description--3QgVB")[0];

              if (productDetailElement && productDescriptionElement) {
                  const jan = productDescriptionElement.getElementsByClassName("text-display--1Iony")[4]?.innerHTML.match(/\d{13}/)?.[0];
                  let rakuten_price = productDetailElement.getElementsByClassName("value--3Z7Nj")[0]?.innerHTML;
                  const rakuten_shop_url = window.location.href;

                  console.log(jan, rakuten_price, rakuten_shop_url)

                  if (jan && rakuten_price && rakuten_shop_url) {
                      rakuten_price = rakuten_price.replace(/,/g, "");

                      // Inject the form into the product detail element
                      const inject = 
                          `<form target="_blank" method="get" style="width:400px; height:150px; background:lightblue; z-index:99; position:relative; padding:20px" action="https://yahooraku.xyz/direct-price-update">
                              <div class="form-group">
                                  <label for="titles">${email}</label>
                                  <div style="margin-top: 10px;">
                                      <label for="target_price">目標価格</label>
                                      <input type="number" class="form-control" id="target_price" name="target_price" placeholder="1000" style="width: 150px !important;" />
                                      円になったら通知する
                                  </div>
                                  <input type="hidden" name="shop_type" value="rakuten" />
                                  <input type="hidden" name="email" value="${email}" />
                                  <input type="hidden" name="jan" value="${jan}" />
                                  <input type="hidden" name="register_price" value="${rakuten_price}" />
                                  <input type="hidden" name="rakuten_shop_url" value="${rakuten_shop_url}" />
                                  <div style="margin-top: 10px;">
                                      <button type="submit" style="background:#3630a3;color:white;">トラッキング登録</button>
                                  </div>
                              </div>
                          </form>`;

                      productDetailElement.innerHTML += inject;
                  } else {
                      console.error("Required elements for Rakuten product registration not found.");
                  }
              } else {                  
                    const rakuten_shop_url = window.location.href;
                    const priceCalculationConfig = document.getElementById("priceCalculationConfig");
                    let rakuten_price = priceCalculationConfig.getAttribute("data-price");
                    const jan = document.getElementsByClassName("normal_reserve_item_number")[0].innerHTML;

                    const elementToInject = document.getElementsByClassName("normal-reserve-icon-39-shop")[0];

                    if (jan && rakuten_price && rakuten_shop_url && elementToInject) {
                        rakuten_price = rakuten_price.replace(/,/g, "");

                        // Inject the form into the product detail element
                        const inject = 
                            `<form target="_blank" method="get" style="width:400px; height:150px; background:lightblue; z-index:99; position:relative; padding:20px"  action="https://yahooraku.xyz/direct-price-update">
                                <div class="form-group">
                                    <label for="titles">${email}</label>
                                    <div style="margin-top: 10px;">
                                        <label for="target_price">目標価格</label>
                                        <input type="number" class="form-control" id="target_price" name="target_price" placeholder="1000" style="width: 150px !important;" />
                                        円になったら通知する
                                    </div>
                                    <input type="hidden" name="shop_type" value="rakuten" />
                                    <input type="hidden" name="email" value="${email}" />
                                    <input type="hidden" name="jan" value="${jan}" />
                                    <input type="hidden" name="register_price" value="${rakuten_price}" />
                                    <input type="hidden" name="rakuten_shop_url" value="${rakuten_shop_url}" />
                                    <div style="margin-top: 10px;">
                                        <button type="submit" style="background:#3630a3;color:white;">トラッキング登録</button>
                                    </div>
                                </div>
                            </form>`;
                            elementToInject.innerHTML += inject;
                    } else {
                        console.error("Required elements for Rakuten product registration not found.");
                    }
              }
          }
        
      }
    ';

		file_put_contents($file, $current);

		$tmp_file = 'assets/google_extension.zip';
		if ($zip->open($tmp_file,  ZipArchive::CREATE)) {
			$zip->addFile('google_extension/background.js', 'background.js');
			$zip->addFile('google_extension/manifest.json', 'manifest.json');
			$zip->addFile('google_extension/default.png', 'default.png');
			$zip->close();
			header('Content-disposition: attachment; filename=yahoo_raku_tracking_ext.zip');
			header('Content-type: application/zip');
			header('Encoding: UTF-8');
			readfile($tmp_file);
		} else {
			echo 'Failed!';
		}
	}


}
