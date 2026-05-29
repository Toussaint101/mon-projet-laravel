<?php

use App\Http\Controllers\BoutiqueController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\Compte\ProfilController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ProduitController as AdminProduit;
use App\Http\Controllers\Admin\CategorieController as AdminCategorie;
use App\Http\Controllers\Admin\CommandeController as AdminCommande;
use App\Http\Controllers\Admin\ContactController as AdminContact;
use App\Http\Controllers\Admin;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MessageController;


// ====================== ROUTES PUBLIQUES ======================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');
Route::get('/produits/{produit:slug}', [ProduitController::class, 'show'])->name('produits.show');
Route::view('/a-propos', 'pages.a-propos')->name('a-propos');
Route::get('/boutique', [BoutiqueController::class, 'index'])->name('boutique');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// ====================== PANIER ======================
Route::get('/panier', [CartController::class, 'index'])->name('panier.index');
Route::post('/panier/add/{produit}', [CartController::class, 'add'])->name('panier.add');
Route::patch('/panier/update', [CartController::class, 'update'])->name('panier.update');
Route::delete('/panier/remove/{rowId}', [CartController::class, 'remove'])->name('panier.remove');
Route::delete('/panier/vider', [CartController::class, 'vider'])->name('panier.vider');

// ====================== ROUTES AUTH (Breeze) ======================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ====================== CHECKOUT (auth obligatoire) ======================
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CommandeController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CommandeController::class, 'store'])->name('checkout.store');
    Route::get('/commande/{commande}', [CommandeController::class, 'show'])->name('commande.show');
});

// ====================== ESPACE COMPTE ======================
Route::middleware('auth')->prefix('compte')->name('compte.')->group(function () {

    // Tableau de bord
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Commandes
    Route::get('/commandes', [CommandeController::class, 'historique'])->name('commandes');
    Route::get('/commandes/{commande}', [CommandeController::class, 'show'])->name('commandes.show');

    // Profil
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::patch('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

// ====================== MESSAGES (CHAT) ======================
Route::middleware('auth')->prefix('messages')->name('message.')->group(function () {
    // Afficher une conversation
    Route::get('/conversation/{contact}', [MessageController::class, 'show'])->name('show');

    // Envoyer un message (AJAX)
    Route::post('/{contact}', [MessageController::class, 'store'])->name('store');

    // Charger les messages (polling)
    Route::get('/{contact}/load', [MessageController::class, 'getMessages'])->name('load');

    // Admin : liste des conversations
    Route::get('/', [MessageController::class, 'listConversations'])->middleware('admin')->name('list');
});


Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Produits CRUD
        Route::resource('produits', Admin\ProduitController::class);

        // Catégories CRUD
        Route::resource('categories', Admin\CategorieController::class);
        // Commandes
        Route::get('commandes', [Admin\CommandeController::class, 'index'])->name('commandes.index');
        Route::patch('commandes/{commande}/statut', [Admin\CommandeController::class, 'updateStatut'])->name('commandes.statut');
        Route::get('commandes/{commande}', [Admin\CommandeController::class, 'show'])->name('commandes.show');

        // Contacts
        Route::get('contacts', [Admin\ContactController::class, 'index'])->name('contacts.index');
        Route::patch('contacts/{contact}/lu', [Admin\ContactController::class, 'marquerLu'])->name('contacts.lu');
        Route::delete('contacts/{contact}', [Admin\ContactController::class, 'destroy'])->name('contacts.destroy');
    });

Route::middleware('auth')->prefix('paiement')->name('payment.')->group(function () {
    Route::get('/{commande}',          [PaymentController::class, 'index'])->name('index');
    Route::post('/{commande}/initier', [PaymentController::class, 'initiate'])->name('initiate');
    Route::post('/{commande}/confirmer', [PaymentController::class, 'confirm'])->name('confirm');
    Route::get('/{commande}/succes',   [PaymentController::class, 'success'])->name('success');
    Route::get('/{commande}/annuler',  [PaymentController::class, 'cancel'])->name('cancel');
});


require __DIR__ . '/auth.php';
