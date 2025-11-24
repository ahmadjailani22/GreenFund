<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tree;
use Illuminate\Http\Request;

class TreeController extends Controller
{
    // SHOW A SINGLE TREE
    public function show(Tree $tree)
    {
        return response()->json([
            'tree' => $tree->load(['photos', 'project'])
        ]);
    }

    // UPLOAD TREE PHOTO
    public function uploadPhoto(Request $request, Tree $tree)
    {
        $request->validate([
            'photo' => 'required|image|max:5120'
        ]);

        // simpan file
        $path = $request->file('photo')->store('tree_photos', 'public');

        // simpan ke database
        $photo = $tree->photos()->create([
            'photo_path'   => $path,
            'uploaded_by'  => $request->user()->id ?? null,
        ]);

        return response()->json([
            'photo' => asset('storage/' . $path)
        ], 201);
    }
}
