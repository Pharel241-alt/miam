<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * 🔹 Inscription d’un utilisateur
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:100',
            'email' => 'required|email|unique:utilisateur,email',
            'mot_de_passe' => 'required|string|min:6',
            'type_utilisateur' => 'required|in:etudiant,employe,gerant,administrateur',
        ]);

        if ($validator->fails()) {
            return response()->json(['erreurs' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            // 🔹 Création utilisateur principal
            $user = User::create([
                'nom' => $request->nom,
                'email' => $request->email,
                'mot_de_passe_hash' => Hash::make($request->mot_de_passe),
                'type_utilisateur' => $request->type_utilisateur,
                'statut_compte' => 'actif',
                'date_inscription' => now(),
            ]);

            // 🔹 Création automatique du profil associé
            switch ($request->type_utilisateur) {
                case 'etudiant':
                    DB::table('etudiant')->insert([
                        'id_etudiant' => $user->id_utilisateur,
                        'points_fidelite' => 0,
                        'code_parrainage' => 'P' . str_pad($user->id_utilisateur, 3, '0', STR_PAD_LEFT),
                    ]);
                    break;
                case 'employe':
                    DB::table('employe')->insert([
                        'id_employe' => $user->id_utilisateur,
                        'poste' => 'Serveur',
                    ]);
                    break;
                case 'gerant':
                    DB::table('gerant')->insert([
                        'id_gerant' => $user->id_utilisateur,
                        'niveau_acces' => 'standard',
                    ]);
                    break;
                case 'administrateur':
                    DB::table('administrateur')->insert([
                        'id_admin' => $user->id_utilisateur,
                        'droits_complets' => true,
                    ]);
                    break;
            }

            DB::commit();

            // 🔹 Token Sanctum
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => '✅ Utilisateur créé avec succès',
                'user' => $user,
                'token' => $token,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Erreur : '.$e->getMessage()], 500);
        }
    }

    /**
     * 🔹 Connexion utilisateur
     */
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->mot_de_passe, $user->mot_de_passe_hash)) {
            return response()->json(['message' => 'Email ou mot de passe incorrect'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => '✅ Connexion réussie',
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * 🔹 Déconnexion
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Déconnecté avec succès']);
    }

 //Récupérer le profil de l’utilisateur connecté
     
    public function profile(Request $request)
    {
        $user = $request->user(); // récupère l’utilisateur via Sanctum

        return response()->json([
            'message' => 'Profil récupéré avec succès ✅',
            'user' => [
                'id_utilisateur' => $user->id_utilisateur,
                'nom' => $user->nom,
                'email' => $user->email,
                'telephone' => $user->telephone,
                'localisation' => $user->localisation,
                'type_utilisateur' => $user->type_utilisateur,
                'statut_compte' => $user->statut_compte,
                'date_inscription' => $user->date_inscription,
            ]
        ]);
    }
}










