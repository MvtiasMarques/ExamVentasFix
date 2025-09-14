<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Client;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalClients = Client::count();
        
        return view('dashboard', compact('totalUsers', 'totalProducts', 'totalClients'));
    }
}
