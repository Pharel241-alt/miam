<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $produits = DB::table('produit')->get();
        return response()->json($produits);
    }

    public function show($id)
    {
        $produit = DB::table('produit')->where('id_produit', $id)->first();

        if (!$produit) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        return response()->json($produit);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom_produit' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric',
            'id_categorie' => 'required|integer|exists:categorie,id_categorie',
        ]);

        $id = DB::table('produit')->insertGetId($data);

        return response()->json(['message' => 'Produit créé avec succès', 'id' => $id], 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nom_produit' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|nullable',
            'prix' => 'sometimes|numeric',
            'id_categorie' => 'sometimes|integer|exists:categorie,id_categorie',
        ]);

        $updated = DB::table('produit')->where('id_produit', $id)->update($data);

        if (!$updated) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        return response()->json(['message' => 'Produit mis à jour avec succès']);
    }

    public function destroy($id)
    {
        $deleted = DB::table('produit')->where('id_produit', $id)->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        return response()->json(['message' => 'Produit supprimé avec succès']);
    }
}
