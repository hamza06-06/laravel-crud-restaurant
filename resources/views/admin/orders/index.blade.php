<x-app-layout>
    <div class="py-10 max-w-6xl mx-auto px-4">

        <h1 class="text-3xl font-bold text-white mb-8">
            📦 Commandes clients
        </h1>

        <div class="bg-gray-800 rounded-xl shadow p-6">

            <table class="w-full text-gray-300 text-sm">
                <thead class="border-b border-gray-700 text-gray-400 uppercase">
                    <tr>
                        <th class="text-left py-3">Client</th>
                        <th class="text-right py-3">Total</th>
                        <th class="text-center py-3">Date</th>
                        <th class="text-right py-3">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-700">
                    @foreach($orders as $order)
                        <tr>
                            <td class="py-3">{{ $order->customer_name }}</td>

                            <td class="py-3 text-right">
                                {{ number_format($order->total, 2) }} €
                            </td>

                            <td class="py-3 text-center">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="text-blue-400 hover:underline">
                                    Voir
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>
