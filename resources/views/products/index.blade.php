<x-app-layout>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-white">
                Liste des produits
            </h1>

            @if(auth()->user()?->isAdmin())
                <a href="{{ route('products.create') }}"
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                    + Ajouter un produit
                </a>
            @endif
        </div>

        {{-- MESSAGES --}}
        @if(session('success'))
            <div class="mb-6 px-4 py-3 rounded-lg bg-green-600 text-white">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 px-4 py-3 rounded-lg bg-red-600 text-white">
                {{ session('error') }}
            </div>
        @endif

        {{-- FILTRES --}}
        <form method="GET"
              action="{{ route('products.index') }}"
              class="mb-6 flex flex-wrap gap-4">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Rechercher..."
                   class="bg-gray-800 text-gray-200 rounded px-4 py-2 border border-gray-700">

            <select name="category_id"
                    class="bg-gray-800 text-gray-200 rounded px-4 py-2 border border-gray-700">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button class="bg-blue-600 px-4 py-2 text-white rounded hover:bg-blue-700">
                Filtrer
            </button>
        </form>

        {{-- TABLE --}}
        <div class="bg-gray-800 rounded-xl shadow overflow-x-auto">
            <table class="min-w-full text-sm text-gray-200">
                <thead class="bg-gray-700 text-gray-300 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-center">ID</th>
                        <th class="px-4 py-3 text-center">Image</th>
                        <th class="px-4 py-3 text-left">Nom</th>
                        <th class="px-4 py-3 text-center">Prix</th>
                        <th class="px-4 py-3 text-left">Catégorie</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-700">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-700 transition">
                        <td class="px-4 py-3 text-center">{{ $product->id }}</td>

                        <td class="px-4 py-3 text-center">
                            @if($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}"
                                     class="w-12 h-12 object-cover rounded mx-auto">
                            @else
                                <span class="text-gray-500 italic">—</span>
                            @endif
                        </td>

                        <td class="px-4 py-3 font-medium">
                            {{ $product->name }}
                        </td>

                        <td class="px-4 py-3 text-center">
                            {{ number_format($product->price, 2) }} €
                        </td>

                        <td class="px-4 py-3">
                            {{ $product->category->name }}
                        </td>

                        <td class="px-4 py-3 text-center space-x-3">
                            @if(auth()->user()?->isAdmin())
                                <a href="{{ route('products.edit', $product) }}"
                                   class="text-yellow-400 hover:underline">
                                    Modifier
                                </a>

                                <form action="{{ route('products.destroy', $product) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Supprimer ce produit ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-500 hover:underline">
                                        Supprimer
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-500 italic text-xs">
                                    Lecture seule
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"
                            class="px-4 py-6 text-center text-gray-400">
                            Aucun produit trouvé
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-6">
            {{ $products->links() }}
        </div>

    </div>
</x-app-layout>
