@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <a href="{{ route('urnas.index') }}" class="text-xs font-bold text-[#162E4D] hover:underline flex items-center gap-1 mb-2">
                <i class="fa-solid fa-arrow-left"></i> Volver a Inventario de Urnas
            </a>
            <h1 class="text-2xl font-bold text-red-800 font-serif-title flex items-center gap-2">
                <i class="fa-solid fa-trash-can"></i> Papelera de Urnas (Historial de Bajas)
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Ataúdes dados de baja por daño o retirados. Puedes restaurarlos en cualquier momento para volver al stock activo.
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[10px]">
                    <th class="p-3.5">Código Único</th>
                    <th class="p-3.5">Modelo</th>
                    <th class="p-3.5">Categoría</th>
                    <th class="p-3.5">Motivo de Baja</th>
                    <th class="p-3.5">Fecha Baja</th>
                    <th class="p-3.5 text-right">Acción</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($urnas as $urna)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-3.5 font-mono font-bold text-[#162E4D]">{{ $urna->codigo_unico }}</td>
                        <td class="p-3.5 font-bold text-slate-800">{{ $urna->nombre_modelo }}</td>
                        <td class="p-3.5 text-slate-600">{{ $urna->categoria }}</td>
                        <td class="p-3.5 text-red-700 italic">{{ $urna->motivo_baja ?? 'Sin motivo especificado' }}</td>
                        <td class="p-3.5 text-slate-500">{{ $urna->deleted_at ? $urna->deleted_at->format('d/m/Y H:i') : '-' }}</td>
                        <td class="p-3.5 text-right">
                            <form method="POST" action="{{ route('urnas.restaurar', $urna->id) }}" class="inline-block">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-xs shadow-sm transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-rotate-left"></i> Restaurar al Stock
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-500">
                            <i class="fa-regular fa-trash-can text-3xl text-slate-300 mb-2"></i>
                            <p class="font-bold">La papelera está vacía.</p>
                            <p class="text-[11px] text-slate-400">No hay urnas dadas de baja en este momento.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
