@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <a href="{{ route('urnas.index') }}" class="text-xs font-bold text-[#162E4D] hover:underline flex items-center gap-1 mb-2">
                <i class="fa-solid fa-arrow-left"></i> Volver a Inventario de Urnas
            </a>
            <div class="flex items-center gap-2">
                <span class="font-mono font-bold text-xs bg-slate-100 text-[#162E4D] px-2.5 py-1 rounded-md">
                    {{ $urna->codigo_unico }}
                </span>
                <h1 class="text-2xl font-bold text-[#162E4D] font-serif-title">
                    {{ $urna->nombre_modelo }}
                </h1>
            </div>
            <p class="text-xs text-slate-500 mt-1">Ficha técnica detallada, historial de preórdenes y especificaciones para panteonero.</p>
        </div>

        @php $color = $urna->semaforo_color; @endphp
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold {{ $color['bg'] }} {{ $color['text'] }} border {{ $color['border'] }}">
            <span class="w-2.5 h-2.5 rounded-full {{ $color['dot'] }}"></span>
            {{ $color['label'] }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- FOTOS Y QR -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-[#162E4D] text-sm flex items-center gap-2">
                <i class="fa-solid fa-camera text-slate-400"></i> Registro Fotográfico (3 Ángulos)
            </h3>

            @php $fotos = $urna->fotos; @endphp
            <div class="space-y-3">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase">1. Vista Completa</span>
                    <img src="{{ $fotos['front'] }}" alt="Vista Completa" class="w-full h-36 object-cover rounded-xl border border-slate-200 mt-1">
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase">2. Vista Lateral</span>
                    <img src="{{ $fotos['side'] }}" alt="Vista Lateral" class="w-full h-36 object-cover rounded-xl border border-slate-200 mt-1">
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase">3. Vista Abierta</span>
                    <img src="{{ $fotos['open'] }}" alt="Vista Abierta" class="w-full h-36 object-cover rounded-xl border border-slate-200 mt-1">
                </div>
            </div>

            @if($urna->qr_code)
                <div class="pt-4 border-t border-slate-100 text-center">
                    <span class="text-[10px] font-bold text-slate-400 uppercase block mb-2">Código QR Escaneable</span>
                    <img src="{{ $urna->qr_code }}" alt="QR" class="w-32 h-32 mx-auto p-2 border border-slate-200 rounded-xl bg-white shadow-xs">
                </div>
            @endif
        </div>

        <!-- ESPECIFICACIONES TÉCNICAS Y MEDIDAS -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h3 class="font-bold text-[#162E4D] text-sm flex items-center gap-2">
                    <i class="fa-solid fa-ruler-combined text-amber-600"></i> Dimensiones y Ficha de Cementerio (Fosa)
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-slate-400 font-bold block text-[10px]">PRECIO</span>
                        <span class="text-lg font-black text-[#162E4D]">${{ number_format($urna->precio, 0, ',', '.') }}</span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-slate-400 font-bold block text-[10px]">LARGO</span>
                        <span class="text-base font-bold text-slate-800">{{ $urna->largo_cm ?: 200 }} cm</span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-slate-400 font-bold block text-[10px]">ANCHO</span>
                        <span class="text-base font-bold text-slate-800">{{ $urna->ancho_cm ?: 65 }} cm</span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-slate-400 font-bold block text-[10px]">PROFUNDIDAD</span>
                        <span class="text-base font-bold text-slate-800">{{ $urna->fondo_cm ?: 55 }} cm</span>
                    </div>
                </div>

                @php $fosa = $urna->fosa_recomendada; @endphp
                <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-200 text-xs text-emerald-900 space-y-1">
                    <span class="font-bold flex items-center gap-1.5 text-emerald-800">
                        <i class="fa-solid fa-person-digging"></i> Medidas Recomendadas para Panteonero (Fosa):
                    </span>
                    <p>Largo Mínimo: <strong>{{ $fosa['largo_minimo_cm'] }} cm</strong> · Ancho Mínimo: <strong>{{ $fosa['ancho_minimo_cm'] }} cm</strong> · Profundidad Seremi: <strong>{{ $fosa['profundidad_minima_cm'] }} cm (1.40m min)</strong></p>
                </div>
            </div>

            <!-- HISTORIAL DE PREÓRDENES / ABONOS DE ESTA URNA -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="font-bold text-[#162E4D] text-sm mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-slate-400"></i> Historial de Preórdenes y Abonos
                </h3>

                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[10px]">
                            <th class="p-2.5">Fecha</th>
                            <th class="p-2.5">Cliente</th>
                            <th class="p-2.5">Monto Abono</th>
                            <th class="p-2.5">Método</th>
                            <th class="p-2.5">Estado Pago</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($urna->preordenes as $po)
                            <tr>
                                <td class="p-2.5">{{ $po->created_at->format('d/m/Y H:i') }}</td>
                                <td class="p-2.5 font-bold text-slate-800">{{ $po->cliente ? $po->cliente->nombre_completo : '-' }}</td>
                                <td class="p-2.5 font-bold text-emerald-700">${{ number_format($po->monto, 0, ',', '.') }}</td>
                                <td class="p-2.5 uppercase text-[10px]">{{ str_replace('_', ' ', $po->metodo_pago) }}</td>
                                <td class="p-2.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $po->estado_pago === 'pagado' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ ucfirst($po->estado_pago) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-slate-400">Sin preórdenes registradas para este ataúd.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
