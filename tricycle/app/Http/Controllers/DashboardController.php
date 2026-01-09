<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord utilisateur
     */
    public function index()
    {
        $user = Auth::user();
        
        // Si l'utilisateur est admin, rediriger vers l'admin
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        
        // Récupérer les commandes de l'utilisateur
        $orders = $user->orders()->with('orderItems.product')->latest()->take(5)->get();
        $totalOrders = $user->orders()->count();
        $totalSpent = $user->orders()->where('status', 'completed')->sum('total_amount');
        
        return view('dashboard', compact('user', 'orders', 'totalOrders', 'totalSpent'));
    }
}