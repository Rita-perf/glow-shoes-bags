<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function welcome()
    {
        return view('welcome', [
            'products' => Product::latest()->take(6)->get(),
        ]);
    }

    public function dashboard()
    {
        $userId = Auth::id();

        return view('dashboard', [
            'userProducts'  => Product::where('user_id', $userId)->paginate(8),
            'totalProducts' => Product::where('user_id', $userId)->count(),
        ]);
    }
}
