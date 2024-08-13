@extends('layouts/contentNavbarLayout')

@section('title', 'YahooRaku ユーザー管理')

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
          <h5 class="card-title text-primary card-page-title">ユーザー管理</h5>
          <div class="table-responsive text-nowrap custom-horizontal-scroll">
            <table class="table table-striped">
                <thead>
                  <tr>
                    <th rowspan="1" colspan="1" style="width: 50px;">NO</th>
                    <th rowspan="1" colspan="1" style="width: 100px;">ユーザー名</th>
                    <th rowspan="1" colspan="1" style="width: 250px;">メール</th>
                    <th rowspan="1" colspan="1" style="width: 150px;">役割</th>
                    <th rowspan="1" colspan="1" style="width: 150px;">パーミッション</th>
                    <th rowspan="1" colspan="1" style="width: 50px;">操作</th>
                  </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @if ( $users->isEmpty())
                        <p></p>
                        @else
                        @foreach($users  as $index  => $user)
                            <tr data-productId="{{$user['id']}}">
                                <td rowspan="1" colspan="1">
                                    {{$index + 1}}
                                </td>
                                <td rowspan="1" colspan="1">
                                    {{$user->name}}
                                </td>
                                <td rowspan="1" colspan="1">
                                    {{$user->email}}
                                </td>
                                <td>
                                    @if ( $user->role == "admin")
                                        <span class="badge bg-label-primary me-1">
                                            管理者
                                        </span>                                        
                                    @else
                                        <span class="badge bg-label-info me-1">
                                            ユーザー
                                        </span>                                        
                                    @endif
                                </td>
                                <td>                                                                
                                    <div class="form-check form-switch mb-2">
                                        <input {{$user->role == "admin" ? "disabled" : ""}}
                                            class="form-check-input is_permitted_status" type="checkbox" id={{"is_permitted".$user->id}} name="is_permitted" {{$user->is_permitted ? "checked" : ""}}>
                                    </div>
                                </td>
                                </td>
                                <td>           
                                    @if ( $user->role == "user")
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class=" user-delete-icon bx bx-trash me-2 text-danger" style="cursor: pointer"></i>
                                            </button>
                                            <div class="dropdown-menu p-3">
                                                <div class="p-3">ユーザーを削除してもよろしいですか?</div>
                                                <div class="d-flex justify-content-end">
                                                    <button type="submit"  id={{"user_delete".$user->id}} class="btn btn-danger user_delete">削除</button>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
              </table>
              
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="{{ asset(mix('assets/vendor/libs/jquery/jquery.js')) }}"></script>
<script>
    $(document).ready(function() {
        $('.is_permitted_status').on('click', function(event) {
            let is_permitted = (event.target.checked == true) ? 1 : 0;
            $.ajax({
                url: './user-list/user-permit',
                type:'get',
                data: {
                    id: event.target.id.replace("is_permitted", ""),
                    is_permitted: is_permitted
                },
                success: function(response) {
                    if (is_permitted) {
                        toastr.success("承認しました。");                        
                    } else {
                        toastr.success("取り消されました。");                      
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    toastr.error("エラーが発生しました。");
                }
            });
        });

        $('.user_delete').on('click', function(event) {
            $.ajax({
                url: './user-list/user-delete',
                type:'get',
                data: {
                    user_id: event.target.id.replace("user_delete", ""),
                },
                success: function(response) {
                    toastr.success("削除されました。");  
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    toastr.error("エラーが発生しました。");
                }
            });
        });
    });
</script>
@endsection
