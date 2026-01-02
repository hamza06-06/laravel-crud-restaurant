<x-app-layout>

    {{-- Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-100">
                Liste des catégories
            </h2>

            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('categories.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700
                              text-white rounded-lg transition">
                        + Ajouter une catégorie
                    </a>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Messages --}}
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

        <div class="bg-gray-800 rounded-xl shadow p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left text-gray-300">
                    <thead class="bg-gray-700 text-gray-200 uppercase">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Image</th>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3 text-center">Produits</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-700">
                        @forelse($categories as $category)
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3">{{ $category->id }}</td>

                                <td class="px-4 py-3">
                                    @if($category->image)
                                        <img src="{{ asset('storage/'.$category->image) }}"
                                             class="w-12 h-12 object-cover rounded">
                                    @else
                                        <span class="text-gray-500 italic text-xs">—</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 font-medium">
                                    {{ $category->name }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    {{ $category->products_count }}
                                </td>

                                <td class="px-4 py-3 text-right space-x-3">
                                    @auth
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('categories.edit', $category) }}"
                                               class="text-yellow-400 hover:underline">
                                                Modifier
                                            </a>

                                            @if($category->products_count == 0)
                                                <form action="{{ route('categories.destroy', $category) }}"
                                                      method="POST"
                                                      class="inline"
                                                      onsubmit="return confirm('Supprimer cette catégorie ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-red-500 hover:underline">
                                                        Supprimer
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-500 italic text-xs">
                                                    Non supprimable
                                                </span>
                                            @endif
                                        @endif
                                    @endauth
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="px-4 py-6 text-center text-gray-400">
                                    Aucune catégorie trouvée
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
