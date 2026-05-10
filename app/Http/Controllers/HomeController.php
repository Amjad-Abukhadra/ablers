<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $artworks = Artwork::approved()->with('products')->latest()->get();
        $featuredProducts = Product::with('artwork')->where('featured', true)->latest()->take(8)->get();
        return view('home.index', compact('artworks', 'featuredProducts'));
    }
}
