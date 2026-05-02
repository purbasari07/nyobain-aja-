<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerPageController extends Controller
{
    public function index()
    {
        return view('customers.index');
    }
}