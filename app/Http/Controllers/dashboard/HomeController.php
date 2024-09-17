<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
  public function home_view()
  {
    $user = Auth::user();
    return redirect()->route('product_list');
  }
}
