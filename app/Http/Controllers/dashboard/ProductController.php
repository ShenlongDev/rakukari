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
use Symfony\Component\Mailer\Transport\Dsn;

class ProductController extends Controller
{
  public function product_list_view(Request $request) {
    $user = Auth::user();
    $ngKeywords = explode(' ', $user->ng_keyword); // NGワードを取得し、配列に変換
    $ngKeywords = array_filter($ngKeywords); // 空のワードを削除

    $sort = $request->sort ?? "desc";
    $type = $request->type ?? "id";
    $keyword = $request->keyword ?? "";

    // 商品取得クエリ
    $products = Product::where('user_id', $user->id)
                        ->where('status', 1);

    // NGワードフィルタリング
    if (!empty($ngKeywords)) {
        $products->where(function ($query) use ($ngKeywords) {
            foreach ($ngKeywords as $ngWord) {
                $query->where('product_name', 'NOT LIKE', "%{$ngWord}%");
            }
        });
    }

    // キーワード検索
    if (!empty($keyword)) {
        $keywords = explode(' ', $keyword);
        $products->where(function ($query) use ($keywords) {
            foreach ($keywords as $word) {
                $query->orWhere('product_name', 'LIKE', "%{$word}%")
                      ->orWhere('jan', 'LIKE', "%{$word}%")
                      ->orWhere('asin', 'LIKE', "%{$word}%");
            }
        });
    }

    // ソート条件
    $products->orderBy($type, $sort);

    // ページネーション
    $products = $products->paginate(50);

    return view('content.dashboard.product-list', [
        'user' => $user,
        'products' => $products,
        'sort' => $sort,
        'type' => $type
    ]);
  }


  public function search_product(Request $request) {
    $user = Auth::user();
    $ngKeywords = explode(' ', $user->ng_keyword);
    $ngKeywords = array_filter($ngKeywords);

    $keyword = $request->input('keyword', '');

    // 商品取得クエリ
    $products = Product::where('user_id', $user->id)
                        ->where('status', 1);

    // NGワードフィルタリング
    if (!empty($ngKeywords)) {
        $products->where(function ($query) use ($ngKeywords) {
            foreach ($ngKeywords as $ngWord) {
                $query->where('product_name', 'NOT LIKE', "%{$ngWord}%");
            }
        });
    }

    // キーワード検索
    if (!empty($keyword)) {
        $keywords = explode(' ', $keyword);
        $products->where(function ($query) use ($keywords) {
            foreach ($keywords as $word) {
                $query->orWhere('product_name', 'LIKE', "%{$word}%")
                      ->orWhere('jan', 'LIKE', "%{$word}%")
                      ->orWhere('asin', 'LIKE', "%{$word}%");
            }
        });
    }

    $products = $products->get();

    return response()->json(['products' => $products], 200);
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

  public function change_product_mail_notification_status(Request $request) {
		$req = $request->all();
    $product = Product::find($req['product_id']);
    $product->is_mailed = $req['is_mailed'];
		$product->save();
		return $req['is_mailed'];
	}

  public function batch_mailed(Request $request) {
    $user = User::find(Auth::user()->id);
    Product::where('user_id', $user->id)->update(['is_mailed' => 1]);
    return Response::json(200);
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
                      ->where('asin', $res['asin_code'])
                      ->where('jan', $res['jan_code'])
                      ->first();   


    if(!$product || (int)($product->target_price) == 0) {
      return response()->json(['success' => "Target Price is 0, Don't need to sent mail."]);
    }
    
    if(!($product->is_mailed)) {
      return response()->json(['success' => "Mail Notification setting is disabled, Don't need to sent mail."]);
    } 

    $product->is_mailed = false;
    $product->save();

    $details = [
        'email' => $user->email,
        'name' => $user->name,
        'product_name' => $product->product_name,
        'register_price' => $product->register_price,
        'target_price' => $product->target_price,
        'yahoo_price' => $product->yahoo_price,
        'rakuten_price' => $product->rakuten_price,
        'yahoo_shop_url' => "https://ck.jp.ap.valuecommerce.com/servlet/referral?sid=3546031&pid=888145296&vc_url=" . urlencode($product->yahoo_shop_url),
        'rakuten_shop_url' => "https://hb.afl.rakuten.co.jp/hgc/1ea3487c.07ad4d19.1ea3487d.65af85e4/?pc=" . urlencode($product->rakuten_shop_url),
        'asin' => $product->asin,
        'jan' => $product->jan,
    ];

    Mail::to($details['email'])
        ->send(new \App\Mail\AlertMail($details));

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

  public function update_product_target_price_direct(Request $request) {
    $user = Auth::user();
    $product = Product::where('id', $request['product_id'])->first(); // Use first() to get a single record
    $product->target_price = $request['product_target_price']; // Correct property access
    $product->save(); // Save the changes
    
  }

  
  public function direct_price_update(Request $request) {
    $user = User::where('email', $request['email'])->first();
    if (!$user || $user->is_permitted == 0) {
        return redirect()->route('login');
    }

    // JANコードのフォーマットチェック（8桁または13桁の数字）
    if (!preg_match('/^\d{8}$|^\d{13}$/', $request['jan'])) {
        return "JANコードの形式が正しくありません。";
    }

    $product = Product::where('user_id', $user['id'])->where('jan', $request['jan'])->first();
    if (!$product) {
        return "該当する商品が見つかりません。";
    }

    // NGワードチェック（マルチバイト対応）
    $ngKeywords = array_filter(explode(' ', $user->ng_keyword)); // 無効なワードを除外
    foreach ($ngKeywords as $ngWord) {
        if (mb_strpos($product->product_name, $ngWord) !== false) {
            return "この商品はNGワードに該当するため登録できません。";
        }
    }

    // 価格のバリデーション（数値かどうか）
    if (!is_numeric($request['register_price']) || !is_numeric($request['target_price'])) {
        return "価格が無効です。";
    }

    // 価格が 0 の場合の処理
    if ($request['register_price'] == 0 || $request['target_price'] == 0) {
        \Log::warning("商品 ({$product->asin}) の価格が 0 で更新されようとしました。");
        return "価格が0円のため、更新できません。";
    }

    $product->user_id = $user['id'];
    $product->register_price = $request['register_price'];
    $product->target_price = $request['target_price'];

    // Yahoo!ショッピングのURLをセット
    if ($request['shop_type'] == "yahoo") {
        $product->yahoo_shop_url = "https://ck.jp.ap.valuecommerce.com/servlet/referral?sid=3546031&pid=888145296&vc_url=" . urlencode($request['yahoo_shop_url']);
    } 

    // 楽天市場のURLをセット
    if ($request['shop_type'] == "rakuten") {
        $product->rakuten_shop_url = "https://hb.afl.rakuten.co.jp/hgc/1ea3487c.07ad4d19.1ea3487d.65af85e4/?pc=" . urlencode($request['rakuten_shop_url']);
    } 

    $product->save();

    return redirect()->route('product_list')->with('success', '商品情報を更新しました');
  }



  public function download_extension() {
		$zip = new ZipArchive();
		$file = 'google_extension/content.js';
		$current = file_get_contents($file);
    
    $current = '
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
      openYahooRakuExtension();
    ';

		file_put_contents($file, $current);

		$tmp_file = 'assets/google_extension.zip';
		if ($zip->open($tmp_file,  ZipArchive::CREATE)) {
			$zip->addFile('google_extension/content.js', 'content.js');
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

