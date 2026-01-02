<x-app-layout>
    <div class="py-10 max-w-6xl mx-auto px-4">

        <h1 class="text-3xl font-bold text-white mb-8">
            🛒 Mon panier
        </h1>

        @if(empty($cart))
            <p class="text-gray-400">Votre panier est vide.</p>
        @else
            <div class="bg-gray-800 rounded-xl p-6 shadow">

                <table class="w-full text-gray-300">
                    <thead class="border-b border-gray-700">
                        <tr class="text-left text-gray-400">
                            <th class="pb-3">Produit</th>
                            <th class="pb-3">Prix</th>
                            <th class="pb-3">Qté</th>
                            <th class="pb-3">Total</th>
                            <th class="pb-3"></th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-700">
                        @php $total = 0; @endphp

                        @foreach($cart as $id => $item)
                            @php
                                $itemTotal = $item['price'] * $item['quantity'];
                                $total += $itemTotal;
                            @endphp

                            <tr>
                                <td class="py-4 flex items-center gap-3">
                                    @if(!empty($item['image']))
                                        <img src="{{ asset('storage/'.$item['image']) }}"
                                             class="w-12 h-12 object-cover rounded">
                                    @else
                                        <div class="w-12 h-12 bg-gray-700 rounded flex items-center justify-center text-xs">
                                            —
                                        </div>
                                    @endif
                                    <span class="font-medium">{{ $item['name'] }}</span>
                                </td>

                                <td>{{ number_format($item['price'], 2) }} €</td>

                                <td>
                                    <div class="flex items-center gap-2">

                                        <form method="POST" action="{{ route('cart.decrement', $id) }}">
                                            @csrf
                                            <button class="px-2 py-1 bg-gray-700 rounded hover:bg-gray-600">−</button>
                                        </form>

                                        <span class="min-w-[20px] text-center">{{ $item['quantity'] }}</span>

                                        <form method="POST" action="{{ route('cart.increment', $id) }}">
                                            @csrf
                                            <button class="px-2 py-1 bg-gray-700 rounded hover:bg-gray-600">+</button>
                                        </form>

                                    </div>
                                </td>

                                <td>{{ number_format($itemTotal, 2) }} €</td>

                                <td>
                                    <form method="POST" action="{{ route('cart.remove', $id) }}">
                                        @csrf
                                        <button class="text-red-500 hover:text-red-400">✕</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- TOTAL + ACTIONS --}}
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mt-6">

                    <form method="POST" action="{{ route('cart.clear') }}">
                        @csrf
                        <button
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                            🗑️ Vider le panier
                        </button>
                    </form>

                    <div class="text-xl font-bold text-white">
                        Total : {{ number_format($total, 2) }} €
                    </div>

                 <a href="{{ route('checkout.index') }}"
   class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg text-lg">
    Passer à la commande
</a>

                </div>

            </div>
        @endif

    </div>
</x-app-layout>
