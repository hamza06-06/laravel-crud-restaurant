<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('menu')
                ->with('error', 'Votre panier est vide.');
        }

        return view('checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('menu')
                ->with('error', 'Panier vide.');
        }

        // ✅ Validation
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone'         => 'required|string|max:30',
            'address'       => 'required|string',
        ]);

        // 🔢 Calcul du total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // 🧾 Création de la commande
        $order = Order::create([
            'customer_name' => $validated['customer_name'],
            'phone'         => $validated['phone'],
            'address'       => $validated['address'],
            'total'         => $total,
            'user_id'       => auth()->id(), // null si non connecté
        ]);

        // 📦 Création des items
        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $productId,
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        // 🧹 Vider le panier
        session()->forget('cart');

        // ✅ Redirection avec message clair
        return redirect()
            ->route('menu')
            ->with('success', '✅ Votre commande a été confirmée avec succès !');
    }
}
