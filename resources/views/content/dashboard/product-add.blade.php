@extends('layouts/contentNavbarLayout')

@section('title', 'YahooRaku 商品追加')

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
            <div class="mt-3">
                <label class="setting-label" for="product-code">
                    製品コード
                </label>
                <div id="product-code" class="d-flex justify-content-start gap-3">
                    <div class="form-check">
                        <input name="product-code-kind" class="form-check-input" type="radio" value="asin" id="product-code-asin" />
                        <label class="form-check-label" for="product-code-asin">
                            ASIN
                        </label>
                    </div>
                    <div class="form-check">
                        <input name="product-code-kind" class="form-check-input" type="radio" value="jan" id="product-code-jan" />
                        <label class="form-check-label" for="product-code-jan">
                            JAN
                        </label>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <input class="form-control d-none" type="file" id="csv_file" name="csv_file" accept=".csv">
                <div class="csv-input-form">
                    <span id="current_registering_file_name">csvファイルを選択してください。</span>
                    <button class="csv-input-form-button btn btn-outline-primary">選択</button>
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
                    <div id="progress-bar" class="progress-bar progress-bar-animated" role="progressbar" aria-valuemin="0" aria-valuenow="0" aria-valuemax="100">
                        <span id="current_product_registering_percent"></span>
                    </div>
                </div>
                <div class="mt-1 d-flex justify-content-end">
                    <span id="new_registered_count">0</span> 件/ <span id="current_to_register_product_count">0</span> 件
                </div>
            </div>            
            <div class="mt-5 d-flex flex-wrap justify-content-start align-items-center gap-3">
                <button class="btn btn-outline-primary"  id="button_start_register_csv_data" onclick="onClickStartRegisterCSVDataHandle();">
                    トラッキング登録
                </button>
                <button class="btn btn-outline-primary"  id="button_pause_register_csv_data" onclick="onClickPauseOrResumeRegisterCSVDataHandle();">
                    一時停止
                </button>
                <button class="btn btn-outline-primary" id="button_end_register_csv_data" onclick="onClickEndRegisterCSVDataHandle();">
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
	var is_registering = "<?php echo $user->is_registering; ?>";
	var registered_product_count = 0;
	var new_csv_file_rows = [];
    var new_csv_file = '';
    // var site_url = "<?php echo env("APP_URL"); ?>";
    var site_url = "http://localhost:32768";
	var scanInterval = '';
	
 
	$(document).ready(function() {

        $('.csv-input-form').on('click', function(event) {
            let csv_file_input = $('#csv_file');
            csv_file_input.value = "";
            csv_file_input.click();
        });


        $('#csv_file').on('change', function(event) {

            if(event.target.files.length == 0 ) {
    			$('#current_registering_file_name').html("csvファイルを選択してください。");
                return;
            }
            
            new_csv_file = event.target.files[0];
            var file_extension = new_csv_file.name.split(".").pop().toLowerCase();
			var code_kind = $('input[name="product-code-kind"]:checked').val();

            if(! code_kind) {
				toastr.error('Select the code kind.');
				return false;
            }

			if ($.inArray(file_extension, ["csv"]) === -1) {
				toastr.error('CSVファイルを選択してください。');
				return false;
			}
			var asinCheck = /^(B[\dA-Z]{9}|\d{9}(X|\d))$/;
			var janCheck = /^(\d{13})?$/;

            new_csv_file_rows = [];
            if (new_csv_file !== undefined) {
				reader = new FileReader();
				reader.onload = function (event) {
					var csv_file_content = event.target.result.split(/\n/);
                    
					if(code_kind == "asin") {							
						for (const content_row of csv_file_content) {
							let asin_code = content_row.split('"');

							if (asinCheck.test(asin_code[1])) {
								new_csv_file_rows.push(asin_code[1]);
							} else {
								toastr.error("無効な入力値が含まれています。")
							}
						}
					} else {
						for (const content_row of csv_file_content) {
							let jan_code = parseFloat(content_row)
							if (janCheck.test(jan_code)) {
									new_csv_file_rows.push(jan_code);
							} else {
								toastr.error("無効な入力値が含まれています。")
							}
						}
					}

					if (asinCheck.test(new_csv_file_rows[0]) || janCheck.test(new_csv_file_rows[0]))  { 
                        // //////////////////////////
                    } else {
                        new_csv_file_rows.shift(); 
                    }
                    
                    if(new_csv_file_rows.length > 0) {                
                        $('#button_start_register_csv_data').attr('disabled', false);
                    }

			        $('#current_registering_file_name').html(new_csv_file.name);
					$('#current_to_register_product_count').html(new_csv_file_rows.length);
				}
				reader.readAsText(new_csv_file);
			}
        })

        $('#product_register_percent').on('change', function(event) {
            $.ajax({
                url: './change-product-register-percent',
                type: 'get',
                data: {
                    product_register_percent: $(event.target).val()
                }
            });
        });


		$('#button_start_register_csv_data').attr('disabled', true);
		$('#button_pause_register_csv_data').attr('disabled', true);
		$('#button_end_register_csv_data').attr('disabled', true);

		if (is_registering == "register") {
			checkUpdatedProductRegisterStatus();
			setInterval(checkUpdatedProductRegisterStatus, 1000);
			$('#current_registering_file_name').html(user.current_registering_file_name);
			$('#current_to_register_product_count').html(user.current_registering_product_count);
			$('.csv-input-form').attr('disabled', true);
			$('#button_start_register_csv_data').attr('disabled', true);
			$('#button_pause_register_csv_data').attr('disabled', false);
			$('#button_end_register_csv_data').attr('disabled', false);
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
 
		$('#current_to_register_product_count').html(new_register_possible_csv_data.length);

		let new_csv_file_information = {
			current_file_register_count: new_register_possible_csv_data.length,
			csv_file_name: new_csv_file.name
		};

		await $.ajax({
			url: './save-file-information',
			type: 'get',
			data: new_csv_file_information
		});

		await changeRegisteringStatus("register");

		$.ajax({
			url: `${site_url}/api/amazon/register_product`,
			type: "post",
			data: {
				user_id: user_id,
				code_kind: $('input[name="product-code-kind"]:checked').val(),
				product_codes: JSON.stringify(new_register_possible_csv_data),
			},
		});

		scanInterval = setInterval(checkUpdatedProductRegisterStatus, 1000);
        $('.csv-input-form').attr('disabled', true);
        $('#button_start_register_csv_data').attr('disabled', true);
        $('#button_pause_register_csv_data').attr('disabled', false);
        $('#button_end_register_csv_data').attr('disabled', false);
	};

    async function checkUpdatedProductRegisterStatus() {
        $.ajax({
			url: "./check-updated-product-registering-status",
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
				'Accept': 'application/json'
			},
			type: "get",
			success: function(response) {	
				let percent = '';			;
				if(response.current_file_register_count == 0) {
					clearInterval(scanInterval);
					resetProductRegister();
					percent = 100;
				} else {
					percent = Math.floor(response.current_registering_product_count / response.current_file_register_count * 100);
				}

				$('#new_registered_count').html(response.current_registering_product_count);
				$('#current_product_registering_percent').html(percent + '%');
				$('#progress-bar').css('width', percent + '%');

				if (percent == 100) {
					clearInterval(scanInterval);
					resetProductRegister();
				}
			}			
		});
    }


	async function onClickPauseOrResumeRegisterCSVDataHandle() {

		try {
			$.ajax({
				url: "./pause-resume-registering",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "post",
				success: function(_response) {
					is_registering = _response.is_registering

					if(is_registering == "pause") {
						$('#button_pause_register_csv_data').html("再開");
					} else if (is_registering == "register") {
						$('#button_pause_register_csv_data').html("一時停止");
					}
				}
			});
		} catch (error) {
			console.log(error);
		}	
	}

	async function onClickEndRegisterCSVDataHandle() {
		await changeRegisteringStatus('stop');
		await resetProductRegister();
		location.href = './product-add'; 
	}


	async function resetProductRegister() {
		try {
			$.ajax({
				url: "./reset-product-register",
				type: "get",
				success: function(_response) {
					toastr.success( `登録が完了しました。`);
					$('.csv-input-form').attr('disabled', false);
					$('#button_start_register_csv_data').attr('disabled', false);
					$('#button_pause_register_csv_data').attr('disabled', true);
					$('#button_end_register_csv_data').attr('disabled', true);
					setTimeout(function() { location.href = './product-list'; }, 2000);
				}
			});
		} catch (error) {
			console.log(error);
		}
	}

    async function changeRegisteringStatus(status) {
		await $.ajax({
			url: '/change-registering-status',
			type: 'get',
			data: {
				is_registering : status
			}
		});
    }
    
    
</script>
@endsection

