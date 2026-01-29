<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-3xl font-bold text-white">Pagos & Suscripciones</h2>
        <a href="{{ route('admin.payments.create') }}"
            class="bg-primary hover:bg-orange-600 text-white font-semibold py-2 px-4 rounded-lg shadow-lg shadow-orange-500/20 transition-all flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                </path>
            </svg>
            Registrar Pago
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-surface p-4 rounded-xl border border-gray-800">
        <div class="relative w-full md:w-96">
            <svg class="w-5 h-5 absolute left-3 top-3 text-gray-500" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar por cliente..."
                class="w-full bg-dark border border-gray-700 text-gray-300 rounded-lg pl-10 pr-4 py-2 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all">
        </div>
    </div>

    <!-- Table -->
    <div class="bg-surface rounded-xl border border-gray-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-gray-400">
                <thead class="bg-gray-800/50 text-gray-300 uppercase text-xs font-semibold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Cliente</th>
                        <th class="px-6 py-4">Monto</th>
                        <th class="px-6 py-4">Periodo</th>
                        <th class="px-6 py-4">Método</th>
                        <th class="px-6 py-4">Fecha</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4 font-medium text-white">
                                {{ $payment->user->name ?? 'Usuario Eliminado' }}
                            </td>
                            <td class="px-6 py-4 text-green-400 font-bold">
                                ${{ number_format($payment->amount, 0) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs bg-gray-700 px-2 py-1 rounded">
                                    {{ $payment->days_purchased }} días
                                </span>
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ $payment->start_date->format('d/m') }} -
                                    {{ $payment->end_date->format('d/m/Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 capitalize">
                                {{ $payment->payment_method }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                {{ $payment->created_at->format('d M, H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                No se encontraron pagos recientes.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-800">
            {{ $payments->links() }}
        </div>
    </div>
</div>
