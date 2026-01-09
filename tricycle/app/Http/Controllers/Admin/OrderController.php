<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Affiche la liste des commandes
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupérer toutes les commandes avec leurs relations
        // Ordonner par date de création (plus récentes en premier)
        $orders = Order::with(['user', 'orderItems.product'])
                      ->orderBy('created_at', 'desc')
                      ->get();
        
        // Log pour débogage
        Log::info('Commandes récupérées: ' . $orders->count());
        
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Affiche les détails d'une commande spécifique
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Récupérer la commande avec ses relations
        $order = Order::with(['user', 'orderItems.product'])
                     ->findOrFail($id);
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Met à jour le statut d'une commande
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        // Mise à jour du statut de la commande
        if ($request->has('status')) {
            $request->validate([
                'status' => 'required|in:pending,processing,completed,cancelled',
            ]);
            
            $order->status = $request->status;
            Log::info('Statut de la commande #' . $id . ' mis à jour: ' . $request->status);
        }
        
        // Mise à jour du statut de paiement
        if ($request->has('payment_status')) {
            $request->validate([
                'payment_status' => 'required|in:pending,paid,failed',
            ]);
            
            $order->payment_status = $request->payment_status;
            Log::info('Statut de paiement de la commande #' . $id . ' mis à jour: ' . $request->payment_status);
        }
        
        $order->save();
        
        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Statut de la commande mis à jour avec succès');
    }

    /**
     * Supprime une commande
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        
        // Enregistrer les informations avant suppression pour le log
        $orderInfo = [
            'id' => $order->id,
            'user_id' => $order->user_id,
            'total' => $order->total_amount,
            'created_at' => $order->created_at->format('Y-m-d H:i:s')
        ];
        
        try {
            // Supprimer la commande (les order_items seront supprimés automatiquement grâce à la cascade)
            $order->delete();
            
            Log::info('Commande supprimée: ', $orderInfo);
            
            return redirect()->route('admin.orders.index')
                ->with('success', 'Commande supprimée avec succès');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression de la commande #' . $id . ': ' . $e->getMessage());
            
            return redirect()->route('admin.orders.index')
                ->with('error', 'Erreur lors de la suppression de la commande: ' . $e->getMessage());
        }
    }

    /**
     * Exporte les commandes au format CSV
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export()
    {
        $fileName = 'commandes_' . date('Y-m-d') . '.csv';
        $orders = Order::with(['user', 'orderItems'])->get();

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = [
            'ID', 'Client', 'Email', 'Montant', 'Statut', 'Paiement', 
            'Méthode de paiement', 'Date', 'Adresse de livraison'
        ];

        $callback = function() use($orders, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($orders as $order) {
                $row['ID'] = $order->id;
                $row['Client'] = $order->user->name ?? 'Client inconnu';
                $row['Email'] = $order->user->email ?? 'Email inconnu';
                $row['Montant'] = $order->total_amount;
                $row['Statut'] = $order->status;
                $row['Paiement'] = $order->payment_status;
                $row['Méthode de paiement'] = $order->payment_method;
                $row['Date'] = $order->created_at->format('d/m/Y H:i');
                $row['Adresse de livraison'] = $order->shipping_address;

                fputcsv($file, array_values($row));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Génère une facture PDF pour une commande
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function generateInvoice($id)
    {
        $order = Order::with(['user', 'orderItems.product'])->findOrFail($id);
        
        // Ici, vous pouvez utiliser une bibliothèque comme dompdf, barryvdh/laravel-dompdf, 
        // ou snappy pour générer le PDF
        
        // Exemple avec barryvdh/laravel-dompdf (nécessite d'installer le package)
        // return PDF::loadView('admin.orders.invoice', compact('order'))
        //     ->download('facture-' . $order->id . '.pdf');
        
        // Pour l'instant, redirigeons simplement vers la page de détails
        return redirect()->route('admin.orders.show', $order->id)
            ->with('info', 'La génération de facture PDF sera disponible prochainement.');
    }

    /**
     * Affiche les statistiques des commandes
     *
     * @return \Illuminate\View\View
     */
    public function statistics()
    {
        // Nombre total de commandes
        $totalOrders = Order::count();
        
        // Montant total des ventes
        $totalSales = Order::where('payment_status', 'paid')->sum('total_amount');
        
        // Commandes par statut
        $ordersByStatus = [
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];
        
        // Commandes par mois (pour les 6 derniers mois)
        $ordersByMonth = [];
        for ($i = 0; $i < 6; $i++) {
            $month = now()->subMonths($i);
            $count = Order::whereYear('created_at', $month->year)
                         ->whereMonth('created_at', $month->month)
                         ->count();
            $ordersByMonth[$month->format('M Y')] = $count;
        }
        // Inverser pour avoir l'ordre chronologique
        $ordersByMonth = array_reverse($ordersByMonth);
        
        return view('admin.orders.statistics', compact(
            'totalOrders', 
            'totalSales', 
            'ordersByStatus', 
            'ordersByMonth'
        ));
    }
}