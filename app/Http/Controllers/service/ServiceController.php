<?php

namespace App\Http\Controllers\service;

use App\Http\Controllers\Controller;


class ServiceController extends Controller
{
  public function terms_of_service_view()
  {
    return view("content.service.terms");
  }
}
