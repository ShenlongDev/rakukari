@extends('layouts/contentNavbarLayout')

@section('title', 'YahooRaku')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/dashboards-analytics.js')}}"></script>
@endsection


<?php 
	if(empty($_GET['sort'])){
		$sort = "asc";
	}else if($_GET['sort'] == "asc") {
		$sort = "desc";
	}else {
		$sort = "asc";
	}

	if(empty($_GET['type'])) {
		$type = 'updated_at';
	} else {
		$type = $_GET['type'];
	}
	
?>


@section('content')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="card-body">
          <div>
            <h5 class="card-title text-primary card-page-title">商品リスト</h5>
            <div class="d-flex justify-content-end gap-3">
              <form action="{{route('product_list')}}" method="get">
                <div class="d-flex justify-content-end gap-3">
                  <input type="text" class="form-control" placeholder="検索" name="keyword" />
                  <button type="submit" style="width:50px;" class="btn btn-primary">
                    <i class="bx bx-search"></i>
                  </button>
                </div>
              </form>
            </div>
            <div class="mt-3 d-flex justify-content-between gap-3">
              <button type="submit" style="width:80px;" class="btn btn-danger" onclick="delete_selected_products()">
                削除
              </button>
              <div>
                <button style="width:230px;" class="btn btn-primary" onclick="onOpenBatchMailedModal()">全ての通知をオンにする</button>
                <button type="submit" style="width:180px;" class="btn btn-info" onclick="onOpenBatchPriceUpdateModal()">
                  トラッキング更新
                </button>
              </div>
            </div>
          </div>

          <div class="table-responsive text-nowrap custom-horizontal-scroll">
            @if ( $products->isEmpty())
              <p class="mt-3 text-center">表示する商品がありません。</p>
            @else  
            <table class="table">
              <thead class="table-light">
                <tr>
                  <th style="width: 20px;" >
                    <div class="form-check">
                      <input class="form-check-input" style="width:20px; height:20px" type="checkbox" id="select-all" name="select-all" >
                    </div>
                  </th>
                  <th style="width: 20px; text-align: center;">No</th>
                  <th style="width: 100px; text-align: center;">商品画像</th>
                  <th style="width: 250px; text-align: center;"><a href="{{ url('/product-list?type=product_name&sort=') . $sort }}" >商品名</a></th>
                  <th style="width: 100px; text-align: center;">ASIN</th>
                  <th style="width: 100px; text-align: center;">JAN</th>
                  <th style="width: 35px; text-align: center;"><a href="{{ url('/product-list?type=register_price&sort=') . $sort }}" >登録時<br/>価格</a></th>
                  <th style="width: 35px; text-align: center;"><a href="{{ url('/product-list?type=target_price&sort=') . $sort }}" >目標価格</a></th>
                  <th style="width: 35px; text-align: center;">価格 <br> YAHOO<br>RAKUTEN</th>
                  <th style="width: 35px; text-align: center;">下落率 <br> YAHOO<br>RAKUTEN</th>
                  <th style="width: 35px; text-align: center;">メール<br>通知</th>
                  <th style="width: 100px; text-align: center;"><a href="{{ url('/product-list?type=updated_at&sort=') . $sort }}" >更新時間</a></th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0 product-text-size">
                  @foreach($products as $idx => $product)
                    <tr data-productId="{{$product['id']}}">
                      <td>
                        <div class="i check-info d-inline">
                          <input type="checkbox" class="form-check-input" id="{{ 'select-'.$product['id'] }}" name="{{ 'select-'.$product['id'] }}" />
                        </div>
                      </td>
                      <td style="text-align: center;">
                        {{($products->currentPage() - 1)* 50 + $idx + 1}}
                      </td>
                      <td>
                        <img src="{{$product['product_img_url']}}" alt="{{$product['product_name']}}" style="width: 100px; height:100px" >
                      </td>
                      <td>
                        <p style="width: 200px; white-space: normal; text-align: center;">
                          {{$product['product_name']}}
                        </p>
                      </td>
                      <td style="text-align: center;">
                        {{$product['asin']}}
                      </td>
                      <td style="text-align: center;">
                        {{$product['jan']}}
                      </td>
                      <td style="text-align: center;">
                        ￥{{ (int)$product['register_price']}}
                      </td>
                      <td style="text-align: center;" onclick="onClickEditProductTargetPrice(event)">
                        ￥{{ (int)$product['target_price']}}
                      </td>
                      <td style="text-align: center;">
                        <a href="{{$product['yahoo_shop_url']}}" target="_blank" rel="noopener noreferrer">
                          ￥{{ (int)$product['yahoo_price'] ?? 'NA' }}
                        </a>
                        <br>
                        <a href="{{$product['rakuten_shop_url']}}" target="_blank" rel="noopener noreferrer">
                          ￥{{ (int)$product['rakuten_price'] ?? 'NA' }}
                        </a>
                      </td>
                      <td style="text-align: center;">
                        @if((int)$product['register_price'] != 0)
                          @if((int)$product['yahoo_price'] != 0)
                            {{round((((int)$product['register_price'] - (int)$product['yahoo_price']) / (int)$product['register_price'] * 100), 2)}}%
                          @else
                            NA
                          @endif
                          <br>
                          @if((int)$product['rakuten_price'] != 0)
                            {{round((((int)$product['register_price'] - (int)$product['rakuten_price']) / (int)$product['register_price'] * 100), 2)}}%
                          @else
                            NA
                          @endif
                        @else
                          NA
                        @endif
                      </td>
                      <td>                                                                
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input is_mailed_status" type="checkbox" id="is_mailed{{$product->id}}" name="is_mailed" {{$product->is_mailed ? "checked" : ""}}>
                        </div>
                      </td>
                      <td style="text-align: center;">
                          {{ \Carbon\Carbon::parse($product['updated_at'])->format('Y-m-d') }} <br>
                          {{ \Carbon\Carbon::parse($product['updated_at'])->format('H:i:s') }}  
                      </td>
                    </tr>
                  @endforeach
              </tbody>
            </table>
            @endif
            @if (count($products)) {{ $products->onEachSide(1)->links('content.dashboard.pagination')->with(['type' => $type, 'sort' => $sort]) }} @endif
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="modal fade " id="product_delete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalFullTitle">本当にデータを削除しますか?</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>                    
        <div class="modal-body">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">いいえ</button>
          <button type="button" class="btn btn-primary" id="product-delete-submit">はい</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade " id="product_batch_mailed_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalFullTitle">全ての通知をオンにしますか?</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>                    
        <div class="modal-body">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">いいえ</button>
          <button type="button" class="btn btn-primary" id="product-batch-mailed-submit">はい</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade " id="product_price_batch_update_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalFullTitle">トラッキング更新</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>                    
        <div class="modal-body d-flex justify-content-start align-items-center gap-2">
          <label for="product_register_percent" >現在価格の</label>
          <select id="product_register_percent" class="form-select" style="width: 100px" name="product_register_percent" >
              <option @if ($user->product_register_percent == 100) selected @endif value='100'>100%</option>
              <option @if ($user->product_register_percent == 95) selected @endif value='95'>95%</option>
              <option @if ($user->product_register_percent == 90) selected @endif value='90'>90%</option>
              <option @if ($user->product_register_percent == 85) selected @endif value='85'>85%</option>
              <option @if ($user->product_register_percent == 80) selected @endif value='80'>80%</option>
              <option @if ($user->product_register_percent == 75) selected @endif value='75'>75%</option>
              <option @if ($user->product_register_percent == 70) selected @endif value='70'>70%</option>
              <option @if ($user->product_register_percent == 65) selected @endif value='65'>65%</option>
              <option @if ($user->product_register_percent == 60) selected @endif value='60'>60%</option>
              <option @if ($user->product_register_percent == 55) selected @endif value='55'>55%</option>
              <option @if ($user->product_register_percent == 50) selected @endif value='50'>50%</option>
              <option @if ($user->product_register_percent == 45) selected @endif value='45'>45%</option>
              <option @if ($user->product_register_percent == 40) selected @endif value='40'>40%</option>
              <option @if ($user->product_register_percent == 35) selected @endif value='35'>35%</option>
              <option @if ($user->product_register_percent == 30) selected @endif value='30'>30%</option>
              <option @if ($user->product_register_percent == 25) selected @endif value='25'>25%</option>
              <option @if ($user->product_register_percent == 20) selected @endif value='20'>20%</option>
              <option @if ($user->product_register_percent == 15) selected @endif value='15'>15%</option>
              <option @if ($user->product_register_percent == 10) selected @endif value='10'>10%</option>
              <option @if ($user->product_register_percent == 5) selected @endif value='5'>5%</option>
          </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">いいえ</button>
          <button type="button" class="btn btn-primary" id="product-price-batch-update-submit">更新</button>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="{{ asset(mix('assets/vendor/libs/jquery/jquery.js')) }}"></script>
<script>
   
  let selected_products = [];
  let all_products = [];
  // var site_url = "http://localhost:32768";
  var site_url = "https://yahooraku.xyz/fmproxy";
  var user = <?php echo $user; ?>;
  var user_id = <?php echo $user->id; ?>;

  $(document).ready(function() {
			
			$.ajax({
				url: './get-all-products',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: 'post',
				success: function(response) {
					for (let product of response.products) {
						all_products.push(product.id);
					}
				}
			});

			if (localStorage.getItem('is_all') == 1) {
				let products = $('input[id^=select-]');
				for (let i = 1; i < products.length; i++) {
					products[i].checked = true;
				}
				$('input[id="select-all"]').prop('checked', true);
				selected_products = all_products;
			}

			$('#select-all').on('click', function(event) {
				if (event.target.checked) {
					selected_products = all_products;
					let items = $('input[id^=select-]');
					for (let i = 1; i < items.length;  i++) {
						items[i].checked = true;
					}
					localStorage.setItem('is_all', 1);
				} else {
					selected_products = [];
					$('input[id ^= select-]').prop('checked', false);
					localStorage.setItem('is_all', 0);
				}
			});

			$('input[id ^= select-]').on('click', event => {
				if (event.target.id != 'select-all') {
					let _id = parseInt(event.target.id.replace('select-', ''));
					let pos = selected_products.indexOf(_id);
					if (pos == -1) {
						selected_products.push(_id);
					} else {
						selected_products.splice(pos, 1);
					}
				}
			});

      $('.is_mailed_status').on('click', function(event) {
          let is_mailed = (event.target.checked == true) ? 1 : 0;
          $.ajax({
              url: './product-list/is-mailed',
              type:'get',
              data: {
                  product_id: event.target.id.replace("is_mailed", ""),
                  is_mailed: is_mailed
              },
              success: function(response) {
                  if (is_mailed) {
                      toastr.success("メール通知機能が有効になりました。");                        
                  } else {
                      toastr.success("メール通知機能が無効になりました。");                      
                  }
              },
              error: function (xhr, ajaxOptions, thrownError) {
                  toastr.error("エラーが発生しました。");
              }
          });
      });

      
		});


  function  delete_selected_products() {
    if (selected_products.length == 0) {
      toastr.error('削除するデータを選択してください！');
      return;
    }

    $("#product_delete").modal('show');
  };

  function  onOpenBatchPriceUpdateModal() {
    $("#product_price_batch_update_modal").modal('show');
  };

  function  onOpenBatchMailedModal() {
    $("#product_batch_mailed_modal").modal('show');
  };
  
  const onClickEditProductTargetPrice = (e) => {
			if (e.target.nodeName != "TD") {
				return;
			}
			let oldInput = $('input[name="edit_price"]');
			if (oldInput.length) {
				oldInput[0].parentElement.innerHTML = oldInput[0].value;
			}
			let _td = e.target;
			_td.innerHTML = '<input name="edit_price" type="text" style="width: ' + (_td.offsetWidth - 10) + 'px;" value="' + _td.innerText + '" onchange="onUpdateProductTargetPriceDirectly(event);" />';
		};

  const onUpdateProductTargetPriceDirectly = (e) => {
    let newPrice = e.target.value;
    $.ajax({
      url: './update-product-target-price-direct',
      type: 'get',
      data: {
        product_id: e.target.parentElement.parentElement.dataset.productid,
        product_target_price: newPrice.replace('￥', '')
      },
      success: function(response) {
        console.log(response)
      }
    })
    e.target.parentElement.innerHTML = newPrice;
  };
  

  $('#product_register_percent').on('change', function(event) {
    $.ajax({
        url: './change-product-register-percent',
        type: 'get',
        data: {
            product_register_percent: $(event.target).val()
        }
    });
  });

  document.getElementById('product-price-batch-update-submit').addEventListener('click', function(event) {
    toastr.info('トラッキング更新中です。少々お待ちください。');
    
    $.ajax({
			url: `${site_url}/api/amazon/update_target_price_direct`,
			type: "post",
			data: {
				user_id: user_id,
			},
		});
    $("#product_price_batch_update_modal").modal('hide');

  });

  document.getElementById('product-delete-submit').addEventListener('click', function(event) {
    toastr.info('削除操作が進行中です。少々お待ちください。');
    $.ajax({
      url: './delete-products',
      type: 'post',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      data: {
        product_ids: JSON.stringify(selected_products)
      },
      success: function(response) {
        localStorage.setItem('is_all', 0);
        $('input[id="select-all"]').prop('checked', false);
        location.href = './product-list';
        toastr.success('データは正常に削除されました。');
      }
    });
  });

  document.getElementById('product-batch-mailed-submit').addEventListener('click', function(event) {    
    $.ajax({
			url: `./product-list/batch-mailed`,
			type: "get",
      success: function(response) {
        location.href = './product-list';
        toastr.success('全ての通知をオンにしました。');
      },
      error: function(response) {
        toastr.error('エラーが発生しました。');
      }
		});

    $("#product_batch_mailed_modal").modal('hide');
  });
</script>
@endsection
