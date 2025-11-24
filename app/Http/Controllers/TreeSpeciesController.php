<?php

namespace App\Http\Controllers;

use App\Models\TreeSpecies;
use Illuminate\Http\Request;

class TreeSpeciesController extends Controller
{
    public function index(Request $request)
    {
        $query = TreeSpecies::orderBy('created_at', 'desc');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $species = $query->get();
        return view('tree-species.index', compact('species'));
    }

    public function create()
    {
        return view('tree-species.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tree_species',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('tree-species', 'public');
            $validated['image'] = $imagePath;
        }

        TreeSpecies::create($validated);

        return redirect()->route('tree-species.index')->with('success', 'Jenis pohon berhasil ditambahkan');
    }

    public function edit(TreeSpecies $treeSpecies)
    {
        return view('tree-species.edit', compact('treeSpecies'));
    }

    public function update(Request $request, TreeSpecies $treeSpecies)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tree_species,name,' . $treeSpecies->id,
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('tree-species', 'public');
            $validated['image'] = $imagePath;
        }

        $treeSpecies->update($validated);

        return redirect()->route('tree-species.index')->with('success', 'Jenis pohon berhasil diperbarui');
    }

    public function destroy(TreeSpecies $treeSpecies)
    {
        $treeSpecies->delete();

        return redirect()->route('tree-species.index')->with('success', 'Jenis pohon berhasil dihapus');
    }
}
