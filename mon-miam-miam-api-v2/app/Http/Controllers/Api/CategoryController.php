<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 🟢 Liste toutes les catégories
    public function index()
    {
        return response()->json(Category::all());
    }

    // 🟡 Crée une nouvelle catégorie
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::create($validated);

        return response()->json($category, 201);
    }

    // 🟣 Affiche une catégorie spécifique
    public function show(Category $category)
    {
        return response()->json($category);
    }

    // 🟠 Met à jour une catégorie
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
        ]);

        $category->update($validated);

        return response()->json($category);
    }

    // 🔴 Supprime une catégorie
    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json(null, 204);
    }
}
