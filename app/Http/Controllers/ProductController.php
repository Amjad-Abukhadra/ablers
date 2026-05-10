<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $artworks = Artwork::approved()
            ->has('products')
            ->with('products')
            ->latest()
            ->paginate(12);

        return view('products.index', compact('artworks'));
    }

    public function show(Product $product)
    {
        $product->load('artwork');
        $relatedProducts = Product::with('artwork')
            ->where('id', '!=', $product->id)
            ->where('artwork_id', $product->artwork_id)
            ->take(4)
            ->get();
            
        return view('products.show', compact('product', 'relatedProducts'));
    }
}
