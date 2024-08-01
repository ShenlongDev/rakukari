@extends('layouts/contentNavbarLayout')

@section('title', 'Yahoo_Rakukari 商品追加')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/dashboards-analytics.js')}}"></script>
@endsection


@section('content')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="card-body">
            <h5 class="card-title text-primary card-page-title">商品追加</h5>
            <div class="mb-3">
                <input class="form-control d-none" type="file" id="csv_file" name="csv_file" accept=".csv">
                <div class="csv-input-form">
                    <span id="current_registering_file_name">csvファイルを選択してください。</span>
                    <button class="csv-input-form-button btn btn-outline-primary">選択</button>
                </div>
            </div>
            <div class="mt-3">
                <label class="setting-label" for="product-code">
                    製品コード
                </label>
                <div id="product-code" class="d-flex justify-content-start gap-3">
                    <div class="form-check">
                        <input name="product-code-type" class="form-check-input" type="radio" value="asin" id="product-code-asin" />
                        <label class="form-check-label" for="product-code-asin">
                            ASIN
                        </label>
                    </div>
                    <div class="form-check">
                        <input name="product-code-type" class="form-check-input" type="radio" value="jan" id="product-code-jan" />
                        <label class="form-check-label" for="product-code-jan">
                            JAN
                        </label>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <div class="d-flex flex-wrap justify-content-start align-items-center gap-3">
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
                    <label for="product_register_percent">で登録する</label>
                </div>
            </div>
            <div class="my-3">
                <div class="progress">
                    <div class="progress-bar progress-bar-animated" role="progressbar" aria-valuemin="0" aria-valuenow="0" aria-valuemax="100">
                        <span id="current_product_registering_percent"></span>
                    </div>
                </div>
                <div class="mt-1 d-flex justify-content-end">
                    <span id="new_registering_count">0</span> 件/ <span id="current_registering_product_count">0</span> 件
                </div>
            </div>            
            <div class="mt-5 d-flex flex-wrap justify-content-start align-items-center gap-3">
                <button class="btn btn-outline-primary"  id="button_start_reigster_csv_data" onclick="onClickStartRegisterCSVDataHandle();">
                    トラッキング登録
                </button>
                <button class="btn btn-outline-primary"  id="button_stop_register_csv_data" onclick="onClickStopRegisterCSVDataHandle();">
                    一時停止
                </button>
                <button class="btn btn-outline-primary" id="button_end_reigster_csv_data" onclick="onClickEndRegisterCSVDataHandle();">
                    処理終了
                </button>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="{{ asset(mix('assets/vendor/libs/jquery/jquery.js')) }}"></script>
<script>
    

    var user = <?php echo $user; ?>;
    var user_id = <?php echo $user->id; ?>;
	var is_permitted = <?php echo $user["is_permitted"]; ?>;
	var is_registering = <?php echo $user->is_registering; ?>;
	var registered_product_count = 0;
	var new_csv_file_rows = [];
    var new_csv_file = '';
    var site_url = "<?php echo env("APP_URL"); ?>";

 
	$(document).ready(function() {
        $('.csv-input-form').on('click', function(event) {
            let csv_file_input = $('#csv_file');
            csv_file_input.click();
        });

        $('#product_register_percent').on('change', function(event) {
            $.ajax({
                url: './change-product-register-percent',
                type: 'get',
                data: {
                    product_register_percent: $(event.target).val()
                }
            });
        });


		$('#button_start_reigster_csv_data').attr('disabled', true);
		$('#button_stop_register_csv_data').attr('disabled', true);
		$('#button_end_reigster_csv_data').attr('disabled', true);

		if (is_registering == 1) {
			scanRefreshDatabase();
			setInterval(scanRefreshDatabase, 5000);
			$('#current_registering_file_name').html(user.current_registering_file_name);
			$('#current_registering_product_count').html(user.current_registering_product_count);
			$('.csv-input-form').attr('disabled', true);
			$('#button_start_reigster_csv_data').attr('disabled', true);
			$('#button_stop_register_csv_data').attr('disabled', false);
			$('#button_end_reigster_csv_data').attr('disabled', false);
		}
	});

    
	async function onClickStartRegisterCSVDataHandle() {
		if (!is_permitted) {
			toastr.error('管理者の承認をお待ちください。');
			return;
		}

		if (!new_csv_file_rows.length) return;

		await $.ajax({
			url: './get-registered-products-count',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			type: 'post',
			success: function(response) {
				registered_product_count = response.registered_product_count;
			}
		});
		
		if (Number(registered_product_count) > 4999) {
			toastr.error('5000件（登録上限数）登録しております。登録済みの商品を削除して再度お試しください。');
			return;
		}

		if (Number(registered_product_count) + Number(new_csv_file_rows.length) > 5000) {
			var register_possible_count = 5000 - Number(registered_product_count);
			toastr.info(registered_product_count + '件登録していますので' + register_possible_count + '件登録を開始します。');
			var new_register_possible_csv_data = new_csv_file_rows.slice(0, register_possible_count);
		} else {
			toastr.info(registered_product_count + '件登録していますので' + new_csv_file_rows.length + '件登録を開始します。');
			var new_register_possible_csv_data = new_csv_file_rows;
		}
 
		$('#current_registering_product_count').html(new_register_possible_csv_data.length);

		let new_csv_file_information = {
			register_count: new_register_possible_csv_data.length,
			csv_file_name: new_csv_file.name
		};

		await $.ajax({
			url: './save-file-information',
			type: 'get',
			data: new_csv_file_information
		});

		await changeRegisteringStatus(1);

		$.ajax({
			url: `${site_url}/fmproxy/api/get_info`,
			type: "post",
			data: {
				user_id: user_id,
				code_kind: $('input[name="product-code-type"]:checked').val(),
				product_codes: JSON.stringify(new_register_possible_csv_data),
			},
		});


		scanInterval = setInterval(scanRefreshDatabase, 500);
        $('.csv-input-form').attr('disabled', true);
        $('#button_start_reigster_csv_data').attr('disabled', true);
        $('#button_stop_register_csv_data').attr('disabled', false);
        $('#button_end_reigster_csv_data').attr('disabled', false);
	};

    async function scanRefreshDatabase() {
        $.ajax({
			url: "./scan-database",
			type: "get",
			success: function(response) {
				$('#progress-num').html(response.register_number);
				
				let percent = Math.floor(response.register_number / response.len * 100);
				$('#percent-num').html(percent + '%');
				$('#progress').attr('aria-valuenow', percent);
				$('#progress').css('width', percent + '%');

				if (percent == 100) {
					clearInterval(scanInterval);
					$.ajax({
						url: "./reset_register",
						type: "get",
						success: function(_response) {
							console.log(_response.successCount, _response.allCount);
							toastr.success( `${_response.successCount - existingNumber}/${_response.allCount} 正常に登録されました。`);
							$('#csv_load').attr('disabled', false);
							$('#add_csv').attr('disabled', false);
							$('#stop_add_csv').attr('disabled', true);
							$('#end_add_csv').attr('disabled', true);
							setTimeout(function() { location.href = './item_list'; }, 2000);
						}
					});

				}
			}
		});
    }

    async function changeRegisteringStatus(status) {
		$.ajax({
			url: '/change-registering-status',
			type: 'get',
			data: {
				is_registering : status
			}
		});

    }
    
    
</script>
@endsection

