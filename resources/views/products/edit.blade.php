<x-app-layout>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <h1 class="text-2xl font-bold text-white mb-6">
            Modifier le produit
        </h1>

        <div class="bg-gray-800 p-6 rounded-lg shadow max-w-xl">

            {{-- Erreurs --}}
            @if ($errors->any())
                <div class="mb-4 bg-red-600 text-white px-4 py-3 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.update', $product) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Image actuelle --}}
                @if($product->image)
                    <div class="mb-4">
                        <p class="text-gray-300 mb-1">Image actuelle :</p>
                        <img src="{{ asset('storage/'.$product->image) }}"
                             class="w-32 h-32 object-cover rounded">
                    </div>
                @endif

                {{-- Nouvelle image --}}
                <div class="mb-4">
                    <label class="block text-gray-300 mb-1">Nouvelle image</label>
                    <input type="file"
                           name="image"
                           accept="image/*"
                           class="w-full text-sm text-gray-300
                                  file:bg-gray-700 file:border-0
                                  file:px-4 file:py-2 file:rounded-lg
                                  file:text-white hover:file:bg-gray-600">
                </div>

                {{-- Nom --}}
                <div class="mb-4">
                    <label class="block text-gray-300 mb-1">Nom</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $product->name) }}"
                           required
                           class="w-full rounded bg-gray-700 text-white border-gray-600 focus:ring focus:ring-blue-500">
                </div>

                {{-- Prix --}}
                <div class="mb-4">
                    <label class="block text-gray-300 mb-1">Prix (€)</label>
                    <input type="number"
                           step="0.01"
                           name="price"
                           value="{{ old('price', $product->price) }}"
                           required
                           class="w-full rounded bg-gray-700 text-white border-gray-600 focus:ring focus:ring-blue-500">
                </div>

                {{-- Catégorie --}}
                <div class="mb-6">
                    <label class="block text-gray-300 mb-1">Catégorie</label>
                    <select name="category_id"
                            required
                            class="w-full rounded bg-gray-700 text-white border-gray-600 focus:ring focus:ring-blue-500">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected($category->id === $product->category_id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Actions --}}
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('products.index') }}"
                       class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                        Annuler
                    </a>

                    <button
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Mettre à jour
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
