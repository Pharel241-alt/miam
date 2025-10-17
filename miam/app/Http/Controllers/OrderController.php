<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json(DB::table('commande')->get());
    }

    public function show($id)
    {
        $cmd = DB::table('commande')->where('id_commande', $id)->first();
        return $cmd ? response()->json($cmd) : response()->json(['message' => 'Commande non trouvée'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_utilisateur' => 'required|integer|exists:utilisateur,id_utilisateur',
            'date_commande' => 'required|date',
            'statut' => 'required|string|max:50',
        ]);
        $id = DB::table('commande')->insertGetId($data);
        return response()->json(['id' => $id, 'message' => 'Commande créée ✅'], 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'statut' => 'sometimes|string|max:50',
        ]);
        $updated = DB::table('commande')->where('id_commande', $id)->update($data);
        return $updated ? response()->json(['message' => 'Commande mise à jour ✅']) : response()->json(['message' => 'Commande non trouvée'], 404);
    }

    public function destroy($id)
    {
        $deleted = DB::table('commande')->where('id_commande', $id)->delete();
        return $deleted ? response()->json(['message' => 'Commande supprimée ✅']) : response()->json(['message' => 'Commande non trouvée'], 404);
    }
}
