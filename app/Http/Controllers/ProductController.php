<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

use Illuminate\Support\Facades\Storage;



class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $query = Product::with('category');

    // 🔍 Recherche par nom
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // 🗂️ Filtre par catégorie
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    $products = $query
        ->orderBy('id', 'desc')
        ->paginate(5)
        ->withQueryString(); // garde search + category_id

    $categories = Category::orderBy('name')->get();

    return view('products.index', compact('products', 'categories'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $categories = Category::all();
    return view('products.create', compact('categories'));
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
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // 📸 Upload image
    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')
            ->store('products', 'public');
    }

    Product::create($validated);

    return redirect()->route('products.index')
        ->with('success', 'Produit créé avec succès');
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
   public function edit(Product $product)
{
    $categories = Category::all();
    return view('products.edit', compact('product', 'categories'));
}

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, Product $product)
{
    /** @var \App\Models\User $user */
    $user = auth()->user();

    if (!$user || !$user->isAdmin()) {
        return redirect()->back()
            ->with('error', "Action non autorisée. Seul l'administrateur peut effectuer cette action.");
    }

    // ✅ VALIDATION
    $validated = $request->validate([
        'name'        => 'required|string|max:255',
        'price'       => 'required|numeric|min:0',
        'category_id' => 'required|exists:categories,id',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // ✅ SI NOUVELLE IMAGE
    if ($request->hasFile('image')) {

        // Supprimer l’ancienne image si elle existe
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Stocker la nouvelle image
        $validated['image'] = $request->file('image')
            ->store('products', 'public');
    }

    // ✅ UPDATE
    $product->update($validated);

    return redirect()->route('products.index')
        ->with('success', 'Produit modifié avec succès');
}



    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Product $product)
{

    /** @var \App\Models\User $user */
$user = auth()->user();


if (!$user || !$user->isAdmin()) {
     return redirect()->back()
        ->with('error', "Action non autorisée. Seul l'administrateur peut effectuer cette action.");
}

    $product->delete();

    return redirect()->route('products.index')
        ->with('success', 'Produit supprimé');
}

}
