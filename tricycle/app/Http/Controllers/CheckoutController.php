<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    /**
     * Affiche la page de checkout
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        return view('checkout.index', compact('cart', 'total'));
    }

    /**
     * Traite la commande
     */
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method' => 'required|string|in:card,paypal,kkiapay',
            'billing_address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        try {
            DB::beginTransaction();

            // Création de la commande
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_amount' => $total,
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
                'billing_address' => $request->billing_address ?? $request->shipping_address,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'notes' => $request->notes,
            ]);

            Log::info('Commande créée avec ID: ' . $order->id);

            // Ajouter les articles et décrémenter le stock
            foreach ($cart as $id => $item) {
                $product = Product::find($id);
                if (!$product) continue;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();
            session()->forget('cart');

            // Redirection selon le mode de paiement
            if ($request->payment_method === 'kkiapay') {
                return redirect()->route('checkout.kkiapay', $order->id);
            }

            return redirect()->route('checkout.success', $order->id);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la création de la commande: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors de la création de votre commande. Veuillez réessayer.');
        }
    }

    /**
     * Page de succès de la commande
     */
    public function success($id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);

        if (Auth::id() !== $order->user_id) {
            abort(403);
        }

        return view('checkout.success', compact('order'));
    }

    /**
     * Page Kkiapay pour lancer le paiement
     */
    public function kkiapay($id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);

        if (Auth::id() !== $order->user_id) {
            abort(403);
        }

        // Préparer les données pour la vue
        $kkiapayData = [
            'amount' => $order->total_amount * 100, // en centimes
            'transaction_id' => 'order_' . $order->id . '_' . time(),
            'callback_url' => route('checkout.kkiapay.callback'),
            'user_name' => Auth::user()->name,
            'user_email' => Auth::user()->email,
            'user_phone' => Auth::user()->phone ?? '22961000000',
            'metadata' => [
                'order_id' => $order->id,
                'user_id' => Auth::id(),
            ],
        ];

        return view('checkout.kkiapay', compact('order', 'kkiapayData'));
    }

    /**
     * Callback Kkiapay
     */
    public function kkiapayCallback(Request $request)
    {
        $data = $request->all();

        if (isset($data['status']) && $data['status'] === 'SUCCESS') {
            $order = Order::find($data['metadata']['order_id']);
            if ($order) {
                $order->payment_status = 'paid';
                $order->status = 'processing';
                $order->save();
            }

            return redirect()->route('checkout.success', $order->id)
                ->with('success', 'Paiement effectué avec succès !');
        }

        return redirect()->route('checkout.index')
            ->with('error', 'Le paiement a échoué.');
    }
}
