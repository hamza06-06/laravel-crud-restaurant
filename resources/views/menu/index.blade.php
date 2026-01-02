<x-app-layout>
    <div class="py-10 max-w-7xl mx-auto px-4">

        {{-- TITRE --}}
        <h1 class="text-3xl font-bold text-white mb-6 text-center">
            🍽️ Menu du restaurant
        </h1>

        {{-- MESSAGES FLASH --}}
        @if(session('success'))
            <div class="max-w-4xl mx-auto mb-6 bg-green-600 text-white px-6 py-4 rounded-lg shadow">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-4xl mx-auto mb-6 bg-red-600 text-white px-6 py-4 rounded-lg shadow">
                {{ session('error') }}
            </div>
        @endif

        {{-- FILTRES --}}
        <form method="GET" class="flex flex-wrap justify-center gap-4 mb-12">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Rechercher un plat..."
                   class="w-64 bg-gray-800 text-gray-200 rounded-lg px-4 py-2
                          border border-gray-700 focus:ring focus:ring-blue-500">

            <select name="category_id"
                    class="w-56 bg-gray-800 text-gray-200 rounded-lg px-4 py-2
                           border border-gray-700">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button class="bg-blue-600 px-6 py-2 text-white rounded-lg
                           hover:bg-blue-700 transition">
                Filtrer
            </button>
        </form>

        {{-- PRODUITS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            @forelse($products as $product)
                <div class="bg-gray-800 rounded-2xl overflow-hidden shadow-lg
                            flex flex-col hover:scale-[1.02] transition">

                    {{-- IMAGE --}}
                    <div class="h-56 w-full overflow-hidden bg-gray-700">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center
                                        text-gray-400 text-sm">
                                Aucune image
                            </div>
                        @endif
                    </div>

                    {{-- CONTENU --}}
                    <div class="p-5 flex flex-col flex-grow">

                        <h3 class="text-lg font-semibold text-white mb-1">
                            {{ $product->name }}
                        </h3>

                        <p class="text-sm text-gray-400 mb-4">
                            {{ $product->category->name ?? 'Sans catégorie' }}
                        </p>

                        <p class="text-blue-400 font-bold text-lg mb-4">
                            {{ number_format($product->price, 2) }} €
                        </p>

                        {{-- AJOUT AU PANIER --}}
                        <form method="POST"
                              action="{{ route('cart.add', $product) }}"
                              class="mt-auto">
                            @csrf
                            <button
                                class="w-full bg-green-600 hover:bg-green-700
                                       text-white py-2 rounded-lg transition">
                                Ajouter au panier
                            </button>
                        </form>

                    </div>
                </div>
            @empty
                <p class="text-gray-400 text-center col-span-full">
                    Aucun produit trouvé.
                </p>
            @endforelse

        </div>

    </div>
</x-app-layout>
