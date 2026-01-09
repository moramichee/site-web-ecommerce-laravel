<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * Affiche la liste des produits.
     */
    public function index(Request $request)
    {
        // Récupérer les filtres
        $priceMin = $request->input('price_min');
        $priceMax = $request->input('price_max');
        $inStock = $request->input('in_stock');
        $sort = $request->input('sort', 'newest');
        
        // Construire la requête
        $query = Product::query();
        
        // Appliquer les filtres
        if ($priceMin) {
            $query->where('price', '>=', $priceMin);
        }
        
        if ($priceMax) {
            $query->where('price', '<=', $priceMax);
        }
        
        if ($inStock) {
            $query->where('stock', '>', 0);
        }
        
        // Appliquer le tri
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        // Récupérer les produits avec pagination
        $products = $query->paginate(12);
        
        // Récupérer les catégories pour le filtre latéral
        $categories = Category::all();
        
        return view('products.index', compact('products', 'categories'));
    }
    
    /**
     * Affiche les détails d'un produit.
     */
    public function show(Product $product)
{
    $relatedProducts = Product::where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->latest()
        ->take(4)
        ->get();

    return view('products.show', compact('product', 'relatedProducts'));
}

    
    /**
     * Affiche les produits d'une catégorie.
     */
    public function category(Category $category)
    {
        $products = $category->products()->paginate(12);
        $categories = Category::all();
        
        return view('products.index', compact('products', 'categories', 'category'));
    }
    
    /**
     * Recherche des produits.
     */
    public function search(Request $request)
    {
        $query = $request->input('query');
        
        $products = Product::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->paginate(12);
        
        $categories = Category::all();
        
        return view('products.index', compact('products', 'categories', 'query'));
    }
}