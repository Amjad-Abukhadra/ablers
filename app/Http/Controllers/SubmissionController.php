<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function create()
    {
        return view('submissions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'creator_name' => 'required|string|max:255',
            'submitter_name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'description' => 'nullable|string|max:2000',
        ]);

        if (!$request->hasFile('image')) {
            return back()->withErrors(['image' => 'No file was uploaded.']);
        }

        $file = $request->file('image');
        $pathname = $file->getPathname();
        $realpath = $file->getRealPath();
        $errorCode = $file->getError();
        $isValid = $file->isValid();

        \Log::debug("Artwork Upload Debug:", [
            'isValid' => $isValid,
            'errorCode' => $errorCode,
            'pathname' => $pathname,
            'realpath' => $realpath,
            'clientName' => $file->getClientOriginalName(),
        ]);

        if (!$isValid) {
            return back()->withErrors(['image' => 'Upload failed (Code: ' . $errorCode . '): ' . $file->getErrorMessage()]);
        }

        if (empty($realpath)) {
            return back()->withErrors(['image' => 'Upload error: temporary real path is empty. Pathname: ' . $pathname]);
        }

        $path = $file->store('artworks', 'public');

        Artwork::create([
            'creator_name' => $validated['creator_name'],
            'submitter_name' => $validated['submitter_name'],
            'image_path' => $path,
            'description' => $validated['description'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('home')->with('success', 'Thank you! Your artwork has been submitted and is awaiting review.');
    }
}
