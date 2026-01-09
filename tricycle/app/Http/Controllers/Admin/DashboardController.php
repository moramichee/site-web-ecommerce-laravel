<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Contact;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Vider le cache pour cette requête
        DB::connection()->getPdo()->exec('SET SESSION query_cache_type = OFF');
        
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalMessages = Contact::count();
        $unreadMessages = Contact::whereNull('read_at')->count();
        
        // Forcer les requêtes sans cache
        $totalOrders = DB::table('orders')->count();
        $totalRevenue = DB::table('orders')->sum('total_amount');
        
        // Debug direct dans la vue
        $debug = [
            'orders_raw' => DB::select('SELECT COUNT(*) as count FROM orders')[0]->count,
            'revenue_raw' => DB::select('SELECT SUM(total_amount) as total FROM orders')[0]->total
        ];

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalProducts' => $totalProducts,
            'totalMessages' => $totalMessages,
            'unreadMessages' => $unreadMessages,
            'totalOrders' => $debug['orders_raw'],
            'totalRevenue' => $debug['revenue_raw'],
        ]);
    }
}