<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artwork;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminArtworkController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $query = Artwork::with('products')->latest();
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        $artworks = $query->paginate(20);
        return view('admin.artworks.index', compact('artworks', 'status'));
    }

    public function approve(Artwork $artwork)
    {
        $artwork->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Artwork approved and published.');
    }

    public function reject(Artwork $artwork)
    {
        $artwork->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Artwork rejected.');
    }
}
