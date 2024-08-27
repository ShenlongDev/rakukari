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
            <div class="d-flex justify-content-between gap-3">
              <button type="submit" style="width:80px;" class="btn btn-danger" onclick="delete_selected_products()">
                削除
              </button>
              <form action="{{route('product_list')}}" method="get">
                <div class="d-flex justify-content-end gap-3">
                  <input type="text" class="form-control" placeholder="検索" name="keyword" />
                  <button type="submit" style="width:50px;" class="btn btn-primary">
                    <i class="bx bx-search"></i>
                  </button>
                </div>
              </form>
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
                  <th style="width: 50px; text-align: center;"><a href="{{ url('/product-list?type=register_price&sort=') . $sort }}" >登録時<br/>価格</a></th>
                  <th style="width: 50px; text-align: center;"><a href="{{ url('/product-list?type=target_price&sort=') . $sort }}" >目標価格</a></th>
                  <th style="width: 50px; text-align: center;">価格 <br> YAHOO<br>RAKUTEN</th>
                  <th style="width: 50px; text-align: center;">下落率 <br> YAHOO<br>RAKUTEN</th>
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
                      <td style="text-align: center;">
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
                        @if($product['register_price'] != 0)
                          @if($product['yahoo_price'] != 0)
                            {{round((($product['register_price'] - $product['yahoo_price']) / $product['register_price'] * 100), 2)}}%
                          @else
                            NA
                          @endif
                          <br>
                          @if($product['rakuten_price'] != 0)
                            {{round((($product['register_price'] - $product['rakuten_price']) / $product['register_price'] * 100), 2)}}%
                          @else
                            NA
                          @endif
                        @else
                          NA
                        @endif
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
</div>
<script src="{{ asset(mix('assets/vendor/libs/jquery/jquery.js')) }}"></script>
<script>
   
  let selected_products = [];
  let all_products = [];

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

		});


  function  delete_selected_products() {
    if (selected_products.length == 0) {
      toastr.error('削除するデータを選択してください！');
      return;
    }

    $("#product_delete").modal('show');
  };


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
</script>
@endsection
