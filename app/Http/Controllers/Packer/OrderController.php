<?php

namespace App\Http\Controllers\Packer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index() { return view('packer.orders.index'); }
}
