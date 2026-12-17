<?php

namespace App\Http\Controllers;

class FoodDetailController extends Controller
{
    public function index()
    {
        return view('landing.single-food-menu');
    }
}
