<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    /**
     * 🔹 Lister tous les menus
     */
    public function index()

    
    {
     //   {
    //dd('MenuController atteint');
    //}
        $menus = Menu::with('gerant:id_utilisateur,nom,email')->get();

        return response()->json([
            'message' => 'Liste des menus récupérée avec succès ✅',
            'menus' => $menus,
            
        ]);
    }

    /**
     * 🔹 Afficher un menu spécifique
     */
    public function show($id)
    {
        $menu = Menu::with('gerant:id_utilisateur,nom,email')->find($id);

        if (!$menu) {
            return response()->json(['message' => 'Menu introuvable ❌'], 404);
        }

        return response()->json([
            'message' => 'Menu trouvé ✅',
            'menu' => $menu,
        ]);
    }

    /**
     * 🔹 Créer un nouveau menu (réservé aux gérants et admins)
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // ✅ Vérifie si l’utilisateur est bien authentifié
        if (!$user) {
            return response()->json(['message' => 'Utilisateur non authentifié ❌'], 401);
        }

        // ✅ Vérifie si l’utilisateur a le bon rôle
        if (!in_array($user->type_utilisateur, ['gerant', 'administrateur'])) {
            return response()->json([
                'message' => 'Accès refusé 🚫 — seuls les gérants ou administrateurs peuvent créer un menu.'
            ], 403);
        }

        // ✅ Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'categorie' => 'required|string|in:entree,plat,dessert,boisson',
            'image' => 'nullable|string|max:255',
        ]);

        // ✅ Création du menu
        $menu = Menu::create([
    'nom_plat' => $validated['nom'],
    'description' => $validated['description'],
    'prix' => $validated['prix'],
    'categorie' => $validated['categorie'],
    'image' => $validated['image'] ?? null,
    'id_gerant' => $user->id_utilisateur,
]);


        return response()->json([
            'message' => 'Menu créé avec succès ✅',
            'menu' => $menu,
        ], 201);
    }

    /**
     * 🔹 Modifier un menu existant
     */
    public function update(Request $request, $id)
    {
        $menu = Menu::find($id);
        $user = Auth::user();

        if (!$menu) {
            return response()->json(['message' => 'Menu introuvable ❌'], 404);
        }

        if (!$user) {
            return response()->json(['message' => 'Utilisateur non authentifié ❌'], 401);
        }

        // Seul le gérant propriétaire ou un administrateur peut modifier
        if ($user->id_utilisateur !== $menu->id_gerant && $user->type_utilisateur !== 'administrateur') {
            return response()->json(['message' => 'Accès refusé 🚫'], 403);
        }

        $validated = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'sometimes|required|numeric|min:0',
            'categorie' => 'sometimes|required|string|in:entree,plat,dessert,boisson',
            'image' => 'nullable|string|max:255',
        ]);

        $menu->update($validated);

        return response()->json([
            'message' => 'Menu mis à jour avec succès ✅',
            'menu' => $menu,
        ]);
    }

    /**
     * 🔹 Supprimer un menu
     */
    public function destroy($id)
    {
        $menu = Menu::find($id);
        $user = Auth::user();

        if (!$menu) {
            return response()->json(['message' => 'Menu introuvable ❌'], 404);
        }

        if (!$user) {
            return response()->json(['message' => 'Utilisateur non authentifié ❌'], 401);
        }

        if ($user->id_utilisateur !== $menu->id_gerant && $user->type_utilisateur !== 'administrateur') {
            return response()->json(['message' => 'Accès refusé 🚫'], 403);
        }

        $menu->delete();

        return response()->json(['message' => 'Menu supprimé avec succès 🗑️']);
    }
}
