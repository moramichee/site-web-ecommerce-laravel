<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;

// Importation des contrôleurs d'administration avec des alias pour éviter les conflits de nom
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ChatbotController;

// --- Routes du site ElectroShop (Frontend) ---

// Route d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Routes pour l'affichage des produits
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/search', [ProductController::class, 'search'])->name('products.search');

// Routes pour l'affichage des catégories
Route::get('/categories', [CategoriesController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoriesController::class, 'show'])->name('categories.show');

// Routes pour le panier
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', fn() => view('cart.index'))->name('cart.index');

// NOUVELLES ROUTES POUR LE PANIER
Route::post('/cart/clear', function() {
    session()->forget('cart');
    return redirect()->route('cart.index')->with('success', 'Panier vidé avec succès !');
})->name('cart.clear');

Route::post('/cart/remove', function() {
    $productId = request('product_id');
    $cart = session('cart', []);
    
    if (isset($cart[$productId])) {
        unset($cart[$productId]);
        session(['cart' => $cart]);
    }
    
    return redirect()->route('cart.index')->with('success', 'Article supprimé du panier !');
})->name('cart.remove');

Route::post('/cart/update', function() {
    $productId = request('product_id');
    $quantity = request('quantity');
    $cart = session('cart', []);
    
    if (isset($cart[$productId])) {
        if ($quantity > 0) {
            $cart[$productId]['quantity'] = $quantity;
        } else {
            unset($cart[$productId]);
        }
        session(['cart' => $cart]);
    }
    
    return redirect()->route('cart.index')->with('success', 'Panier mis à jour !');
})->name('cart.update');

Route::view('/a-propos', 'pages.about')->name('about');

// Routes pour le contact
Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Routes pour le checkout (nécessitent une authentification)
Route::middleware(['auth'])->group(function () {
    // Page du checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');

    // Traitement du formulaire de commande
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Page de succès après paiement
    Route::get('/checkout/success/{id}', [CheckoutController::class, 'success'])->name('checkout.success');

    // Kkiapay
    // Page affichant le bouton Kkiapay pour lancer le paiement
    Route::get('/checkout/kkiapay/{id}', [CheckoutController::class, 'kkiapay'])->name('checkout.kkiapay');

    // Callback Kkiapay (POST depuis Kkiapay)
    Route::post('/checkout/kkiapay/callback', [CheckoutController::class, 'kkiapayCallback'])->name('checkout.kkiapay.callback');
});

// Route pour le tableau de bord utilisateur (après connexion)
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Routes pour la gestion du profil utilisateur
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- Routes du panneau d'administration ---
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    
    // Dashboard admin
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.alt');

    // Gestion des produits
    Route::resource('products', AdminProductController::class);
    
    // Gestion des catégories
    Route::resource('categories', AdminCategoryController::class);
    
    // Gestion des utilisateurs
    Route::resource('users', AdminUserController::class);
    
    // Gestion des commandes
    Route::resource('orders', AdminOrderController::class)->except(['create', 'store', 'edit', 'update']);
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('orders/export/csv', [AdminOrderController::class, 'export'])->name('orders.export');
    Route::get('orders/{order}/invoice', [AdminOrderController::class, 'generateInvoice'])->name('orders.invoice');
    Route::get('orders-statistics', [AdminOrderController::class, 'statistics'])->name('orders.statistics');

    // Gestion des messages de contact
    Route::prefix('contacts')->name('contacts.')->group(function () {
        Route::get('/', [AdminContactController::class, 'index'])->name('index');
        Route::get('/{contact}', [AdminContactController::class, 'show'])->name('show');
        Route::delete('/{contact}', [AdminContactController::class, 'destroy'])->name('destroy');
        Route::patch('/{contact}/mark-read', [AdminContactController::class, 'markAsRead'])->name('mark-read');
        Route::patch('/{contact}/mark-unread', [AdminContactController::class, 'markAsUnread'])->name('mark-unread');
    });
});

// Route de debug pour les commandes
Route::get('/debug-orders', function() {
    $ordersCount = DB::table('orders')->count();
    $ordersData = DB::table('orders')->get();
    
    return response()->json([
        'count' => $ordersCount,
        'data' => $ordersData
    ]);
});

// Routes Chatbot
Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
Route::post('/chatbot/chat', [ChatbotController::class, 'chat'])->name('chatbot.chat');

// Inclut les routes d'authentification complètes
require __DIR__.'/auth.php';