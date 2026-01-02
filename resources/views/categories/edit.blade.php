<x-app-layout>

    {{-- Header --}}
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-100">
            Modifier la catégorie
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="max-w-xl bg-gray-800 rounded-xl shadow p-6">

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

            <form action="{{ route('categories.update', $category) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Nom --}}
                <div class="mb-6">
                    <label class="block text-gray-300 mb-1">
                        Nom de la catégorie
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $category->name) }}"
                           required
                           class="w-full rounded bg-gray-700 text-white border-gray-600
                                  focus:ring focus:ring-blue-500">
                </div>

                {{-- Image --}}
                <div class="mb-6">
                    <label class="block text-gray-300 mb-1">
                        Image de la catégorie
                    </label>

                    @if($category->image)
                        <img src="{{ asset('storage/'.$category->image) }}"
                             class="w-20 h-20 object-cover rounded mb-3">
                    @endif

                    <input type="file"
                           name="image"
                           accept="image/*"
                           class="w-full text-sm text-gray-300
                                  file:bg-gray-700 file:border-0
                                  file:px-4 file:py-2 file:rounded-lg
                                  file:text-white hover:file:bg-gray-600">
                </div>

                {{-- Actions --}}
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('categories.index') }}"
                       class="px-4 py-2 bg-gray-600 hover:bg-gray-700
                              text-white rounded transition">
                        Annuler
                    </a>

                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700
                                   text-white rounded transition">
                        Mettre à jour
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
