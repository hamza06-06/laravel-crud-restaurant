<x-app-layout>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <h1 class="text-3xl font-bold text-white mb-8">
            Dashboard administrateur
        </h1>

        {{-- STATS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">

            <div class="bg-gray-800 rounded-xl p-6 shadow">
                <p class="text-gray-400 text-sm">Catégories</p>
                <p class="text-3xl font-bold text-white">
                    {{ $categoriesCount }}
                </p>
            </div>

            <div class="bg-gray-800 rounded-xl p-6 shadow">
                <p class="text-gray-400 text-sm">Produits</p>
                <p class="text-3xl font-bold text-white">
                    {{ $productsCount }}
                </p>
            </div>

            <div class="bg-gray-800 rounded-xl p-6 shadow">
                <p class="text-gray-400 text-sm">Produits avec image</p>
                <p class="text-3xl font-bold text-white">
                    {{ $productsWithImageCount }}
                </p>
            </div>

            {{-- NOUVEAU : COMMANDES --}}
            <div class="bg-gray-800 rounded-xl p-6 shadow">
                <p class="text-gray-400 text-sm">Commandes</p>
                <p class="text-3xl font-bold text-white">
                    {{ \App\Models\Order::count() }}
                </p>
            </div>

        </div>

        {{-- ACTIONS RAPIDES --}}
        <div class="flex flex-wrap gap-4 mb-10">

            <a href="{{ route('categories.create') }}"
               class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">
                + Ajouter une catégorie
            </a>

            <a href="{{ route('products.create') }}"
               class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded">
                + Ajouter un produit
            </a>

            <a href="{{ route('products.index') }}"
               class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded">
                Voir les produits
            </a>

            {{-- NOUVEAU : VOIR COMMANDES --}}
            <a href="{{ route('admin.orders.index') }}"
               class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded">
                📦 Voir les commandes
            </a>

        </div>

        {{-- DERNIERS PRODUITS --}}
        <div class="bg-gray-800 rounded-xl shadow p-6">
            <h2 class="text-xl font-semibold text-white mb-4">
                Derniers produits ajoutés
            </h2>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-gray-300">
                    <thead class="bg-gray-700 text-gray-200 uppercase">
                        <tr>
                            <th class="px-4 py-2">Image</th>
                            <th class="px-4 py-2">Nom</th>
                            <th class="px-4 py-2">Catégorie</th>
                            <th class="px-4 py-2 text-right">Prix</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-700">
                        @forelse($latestProducts as $product)
                            <tr>
                                <td class="px-4 py-2">
                                    @if($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}"
                                             class="w-10 h-10 object-cover rounded">
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="px-4 py-2">
                                    {{ $product->name }}
                                </td>

                                <td class="px-4 py-2">
                                    {{ $product->category?->name ?? '—' }}
                                </td>

                                <td class="px-4 py-2 text-right">
                                    {{ number_format($product->price, 2) }} €
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    class="px-4 py-4 text-center text-gray-400">
                                    Aucun produit
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
