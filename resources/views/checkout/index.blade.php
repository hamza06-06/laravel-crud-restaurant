<x-app-layout>
    <div class="py-10 max-w-4xl mx-auto px-4">

        <h1 class="text-3xl font-bold text-white mb-8">
            🧾 Validation de la commande
        </h1>

        @if(empty($cart))
            <div class="bg-gray-800 p-6 rounded-xl text-gray-400">
                Votre panier est vide.
            </div>
        @else

            {{-- Récapitulatif --}}
            <div class="bg-gray-800 rounded-xl p-6 shadow mb-6">
                <h2 class="text-xl font-semibold text-white mb-4">
                    Récapitulatif de la commande
                </h2>

                @php $total = 0; @endphp

                <ul class="divide-y divide-gray-700 text-gray-300">
                    @foreach($cart as $item)
                        @php
                            $itemTotal = $item['price'] * $item['quantity'];
                            $total += $itemTotal;
                        @endphp

                        <li class="py-3 flex justify-between">
                            <span>
                                {{ $item['name'] }} × {{ $item['quantity'] }}
                            </span>
                            <span>
                                {{ number_format($itemTotal, 2) }} €
                            </span>
                        </li>
                    @endforeach
                </ul>

                <div class="text-right mt-4 text-xl font-bold text-white">
                    Total : {{ number_format($total, 2) }} €
                </div>
            </div>

            {{-- Formulaire client --}}
            <div class="bg-gray-800 rounded-xl p-6 shadow">
                <h2 class="text-xl font-semibold text-white mb-4">
                    Informations client
                </h2>

                <form method="POST" action="{{ route('checkout.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <input type="text"
                               name="customer_name"
                               required
                               placeholder="Nom complet"
                               class="bg-gray-700 text-white rounded px-4 py-2 w-full">

                        <input type="text"
                               name="phone"
                               required
                               placeholder="Téléphone"
                               class="bg-gray-700 text-white rounded px-4 py-2 w-full">
                    </div>

                    <textarea name="address"
                              required
                              placeholder="Adresse de livraison"
                              class="w-full bg-gray-700 text-white rounded px-4 py-2 mb-4"></textarea>

                    <button
                        class="w-full bg-green-600 hover:bg-green-700
                               text-white py-3 rounded-lg text-lg transition">
                        Confirmer la commande
                    </button>
                </form>
            </div>

        @endif

    </div>
</x-app-layout>
