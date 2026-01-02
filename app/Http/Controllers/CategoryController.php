<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

use Illuminate\Support\Facades\Storage;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $categories = Category::withCount('products')
        ->orderBy('id', 'desc')
        ->paginate(5); // pagination

    return view('categories.index', compact('categories'));
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    /** @var \App\Models\User $user */
    $user = auth()->user();

    if (!$user || !$user->isAdmin()) {
        return redirect()->back()
            ->with('error', "Action non autorisée. Seul l'administrateur peut effectuer cette action.");
    }

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')
            ->store('categories', 'public');
    }

    Category::create($validated);

    return redirect()
        ->route('categories.index')
        ->with('success', 'Catégorie créée avec succès.');
}



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
         $category = Category::findOrFail($id);

         return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, Category $category)
{
    /** @var \App\Models\User $user */
    $user = auth()->user();

    if (!$user || !$user->isAdmin()) {
        return redirect()->back()
            ->with('error', "Action non autorisée. Seul l'administrateur peut effectuer cette action.");
    }

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255', 'unique:categories,name,' . $category->id],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    if ($request->hasFile('image')) {

        // supprimer ancienne image
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $validated['image'] = $request->file('image')
            ->store('categories', 'public');
    }

    $category->update($validated);

    return redirect()
        ->route('categories.index')
        ->with('success', 'Catégorie modifiée avec succès.');
}



    /**
     * Remove the specified resource from storage.
     */
  public function destroy(Category $category)
{
    /** @var \App\Models\User $user */
    $user = auth()->user();

    if (!$user || !$user->isAdmin()) {
        return redirect()->back()
            ->with('error', "Action non autorisée. Seul l'administrateur peut effectuer cette action.");
    }

    if ($category->products()->count() > 0) {
        return redirect()
            ->route('categories.index')
            ->with('error', 'Impossible de supprimer cette catégorie : des produits y sont associés.');
    }

    if ($category->image) {
        Storage::disk('public')->delete($category->image);
    }

    $category->delete();

    return redirect()
        ->route('categories.index')
        ->with('success', 'Catégorie supprimée avec succès.');
}

}
