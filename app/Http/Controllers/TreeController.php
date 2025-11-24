<?php

namespace App\Http\Controllers;

use App\Models\Tree;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TreeController extends Controller
{
    public function adminIndex()
    {
        $trees = Tree::with(['planter'])->latest('created_at')->get();
        return view('admin.trees', compact('trees'));
    }

    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'tree_type' => 'required|string|max:255',
            'tree_code' => 'required|string|unique:trees,tree_code|max:255',
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'status' => 'required|in:planted,approved',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('trees', 'public');
            $validated['image'] = $imagePath;
        }

        $validated['planted_by'] = Auth::id();

        Tree::create($validated);

        return redirect()->route('admin.trees.index')->with('success', 'Pohon berhasil ditambahkan!');
    }

    public function create()
    {
        return view('trees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tree_type' => 'required|string|max:255',
            'tree_code' => 'required|string|unique:trees,tree_code|max:255',
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'status' => 'required|in:planted,approved',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('trees', 'public');
            $validated['image'] = $imagePath;
        }

        $validated['planted_by'] = Auth::id();

        Tree::create($validated);

        return redirect()->route('trees.index')->with('success', 'Pohon berhasil ditambahkan!');
    }

    public function index(Request $request)
    {
        $query = Tree::where('status', 'planted')
            ->with(['donation', 'planter']);

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('tree_type', 'like', '%' . $search . '%')
                  ->orWhere('tree_code', 'like', '%' . $search . '%')
                  ->orWhere('species', 'like', '%' . $search . '%')
                  ->orWhereHas('donation', function($dq) use ($search) {
                      $dq->where('donor_name', 'like', '%' . $search . '%');
                  });
            });
        }

        $trees = $query->orderBy('sapling_date', 'desc')->get();

        return view('trees.index', compact('trees'));
    }

    public function show(Tree $tree)
    {
        if ($tree->planted_by !== Auth::id()) {
            abort(403);
        }

        $tree->load(['donation', 'planter']);

        return view('trees.show', compact('tree'));
    }

    public function edit(Tree $tree)
    {
        if ($tree->planted_by !== Auth::id()) {
            abort(403);
        }

        return view('trees.edit', compact('tree'));
    }

    public function update(Request $request, Tree $tree)
    {
        if ($tree->planted_by !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($tree->image) {
                Storage::disk('public')->delete($tree->image);
            }

            $imagePath = $request->file('image')->store('trees', 'public');
            $validated['image'] = $imagePath;
        }

        $tree->update($validated);

        return redirect()->route('trees.show', $tree)->with('success', 'Pohon berhasil diperbarui');
    }

    public function destroy(Tree $tree)
    {
        if ($tree->image) {
            Storage::disk('public')->delete($tree->image);
        }

        $tree->delete();

        return redirect()->back()->with('success', 'Pohon berhasil dihapus!');
    }

    public function adminEdit(Tree $tree)
    {
        return view('admin.trees-edit', compact('tree'));
    }

    public function adminUpdate(Request $request, Tree $tree)
    {
        $validated = $request->validate([
            'tree_type' => 'required|string|max:255',
            'tree_code' => 'required|string|max:255|unique:trees,tree_code,' . $tree->id,
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'species' => 'nullable|string|max:255',
            'sapling_date' => 'nullable|date',
            'status' => 'required|in:planted,approved,growing,dead,harvested',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($tree->image) {
                Storage::disk('public')->delete($tree->image);
            }
            $imagePath = $request->file('image')->store('trees', 'public');
            $validated['image'] = $imagePath;
        }

        $tree->update($validated);

        return redirect()->route('admin.trees.index')->with('success', 'Pohon berhasil diperbarui!');
    }
}
