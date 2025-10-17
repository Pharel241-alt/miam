<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * 🔹 Lister tous les produits
     */
    public function index()
    {
        $produits = DB::table('products')->get();
        return response()->json($produits);
    }

    /**
     * 🔹 Afficher un produit spécifique
     */
    public function show($id)
    {
        $produit = DB::table('products')->where('id', $id)->first();

        if (!$produit) {
            return response()->json(['message' => 'Produit non trouvé ❌'], 404);
        }

        return response()->json($produit);
    }

    /**
     * 🔹 Créer un nouveau produit
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric',
            'id_menu' => 'required|integer|exists:menu,id_menu',
            'id_categorie' => 'required|integer|exists:categories,id',
        ]);

        $id = DB::table('products')->insertGetId([
            'nom_produit' => $data['nom'],
            'description' => $data['description'] ?? null,
            'prix' => $data['prix'],
            'id_menu' => $data['id_menu'],
            'id_categorie' => $data['id_categorie'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Produit créé avec succès ✅',
            'id' => $id,
        ], 201);
    }

    /**
     * 🔹 Mettre à jour un produit existant
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'sometimes|required|numeric',
            'id_menu' => 'nullable|integer|exists:menu,id_menu',
            'id_categorie' => 'nullable|integer|exists:categories,id',
        ]);

        $updated = DB::table('products')->where('id', $id)->update(array_merge($data, [
            'updated_at' => now(),
        ]));

        if (!$updated) {
            return response()->json(['message' => 'Produit non trouvé ❌'], 404);
        }

        return response()->json(['message' => 'Produit mis à jour avec succès ✅']);
    }

    /**
     * 🔹 Supprimer un produit
     */
    public function destroy($id)
    {
        $deleted = DB::table('products')->where('id', $id)->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Produit non trouvé ❌'], 404);
        }

        return response()->json(['message' => 'Produit supprimé avec succès 🗑️']);
    }
}
