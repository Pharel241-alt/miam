<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ==================== AUTHENTIFICATION ====================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
    return response()->json($request->user());
});


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
});


// ==================== UTILISATEURS ====================
Route::get('/utilisateurs', [UtilisateurController::class, 'index']);
Route::get('/utilisateurs/{id}', [UtilisateurController::class, 'show']);
Route::post('/utilisateurs', [UtilisateurController::class, 'store']);
Route::put('/utilisateurs/{id}', [UtilisateurController::class, 'update']);
Route::delete('/utilisateurs/{id}', [UtilisateurController::class, 'destroy']);

// ==================== MENUS ====================
Route::get('/menus', [MenuController::class, 'index']);
Route::get('/menus/{id}', [MenuController::class, 'show']);
Route::post('/menus', [MenuController::class, 'store']);
Route::put('/menus/{id}', [MenuController::class, 'update']);
Route::delete('/menus/{id}', [MenuController::class, 'destroy']);

// ==================== PRODUITS ====================
Route::get('/produits', [ProductController::class, 'index']);
Route::get('/produits/{id}', [ProductController::class, 'show']);
Route::post('/produits', [ProductController::class, 'store']);
Route::put('/produits/{id}', [ProductController::class, 'update']);
Route::delete('/produits/{id}', [ProductController::class, 'destroy']);

// ==================== CATÉGORIES ====================
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);
Route::post('/categories', [CategoryController::class, 'store']);
Route::put('/categories/{id}', [CategoryController::class, 'update']);
Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

// ==================== COMMANDES ====================
Route::get('/commandes', [OrderController::class, 'index']);
Route::get('/commandes/{id}', [OrderController::class, 'show']);
Route::post('/commandes', [OrderController::class, 'store']);
Route::put('/commandes/{id}', [OrderController::class, 'update']);
Route::delete('/commandes/{id}', [OrderController::class, 'destroy']);



// ==================== TEST ACCÈS PAR RÔLE ====================


// Accessible à admin OU gérant
Route::middleware(['auth:sanctum', 'role:administrateur,gerant'])->get('/gestion', function () {
    return response()->json([
        'message' => 'Bienvenue dans la gestion 👑',
        'user' => auth()->user(),
    ]);
});

Route::middleware(['auth:sanctum', 'role:etudiant'])->get('/etudiant/test', function () {
    return response()->json([
        'message' => 'Bienvenue étudiant 🎓',
        'user' => auth()->user()
    ]);
});


Route::middleware(['auth:sanctum', 'role:gerant'])->get('/gerant/test', function () {
    return response()->json([
        'message' => 'Bienvenue gérant 👨‍🍳',
        'user' => auth()->user()
    ]);
});


Route::middleware(['auth:sanctum', 'role:employe'])->get('/employe/test', function () {
    return response()->json([
        'message' => 'Bienvenue employé 👨‍💼',
        'user' => auth()->user()
    ]);
});

