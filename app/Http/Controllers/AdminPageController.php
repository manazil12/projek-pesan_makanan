<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminPageController extends Controller
{
     public function pageLogin()
    {
        return view('admin.page-login');
    }
    public function pageLockScreen()
    {
        return view('admin.page-lock-screen');
    }
}
