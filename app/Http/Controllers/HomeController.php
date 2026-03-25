<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $artworks = Artwork::approved()->with('products')->latest()->get();
        return view('home.index', compact('artworks'));
    }
}
