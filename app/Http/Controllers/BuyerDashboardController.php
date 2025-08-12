<?php

namespace App\Http\Controllers;

class BuyerDashboardController extends Controller
{
    public function index()
    {
        return view('buyer.dashboard');
    }
}
