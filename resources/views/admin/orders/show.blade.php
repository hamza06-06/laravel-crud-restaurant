<x-app-layout>
    <div class="py-10 max-w-6xl mx-auto px-4">

        <h1 class="text-3xl font-bold text-white mb-6">
            🧾 Commande #{{ $order->id }}
        </h1>

        {{-- Infos client --}}
        <div class="bg-gray-800 rounded-xl p-6 mb-6 text-gray-300">
            <p><strong>Client :</strong> {{ $order->customer_name }}</p>
            <p><strong>Téléphone :</strong> {{ $order->phone }}</p>
            <p><strong>Adresse :</strong> {{ $order->address }}</p>
        </div>

        {{-- Produits --}}
        <div class="bg-gray-800 rounded-xl p-6 shadow">

            <table class="w-full text-gray-300 text-sm">
                <thead class="border-b border-gray-700 text-gray-400 uppercase">
                    <tr>
                        <th class="text-left py-3">Produit</th>
                        <th class="text-center py-3">Qté</th>
                        <th class="text-right py-3">Prix</th>
                        <th class="text-right py-3">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-700">
                    @foreach($order->orderItems as $item)
                        <tr>
                            <td class="py-3">
                                {{ $item->product->name }}
                            </td>

                            <td class="py-3 text-center">
                                {{ $item->quantity }}
                            </td>

                            <td class="py-3 text-right">
                                {{ number_format($item->price, 2) }} €
                            </td>

                            <td class="py-3 text-right">
                                {{ number_format($item->price * $item->quantity, 2) }} €
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-right mt-6 text-xl font-bold text-white">
                Total : {{ number_format($order->total, 2) }} €
            </div>

        </div>
    </div>
</x-app-layout>
