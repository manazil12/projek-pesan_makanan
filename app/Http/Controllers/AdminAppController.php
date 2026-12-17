<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAppController extends Controller
{
    public function appProfile()
    {
        return view('admin.app-profile');
    }
}