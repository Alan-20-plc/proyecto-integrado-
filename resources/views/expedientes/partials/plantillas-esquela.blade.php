@php
    $plantillaActual = old('plantilla_esquela', $plantillaActual ?? 'clasico_palomas');
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
    @foreach($plantillasEsquela as $plantilla)
        @php
            $clasesPlantilla = match ($plantilla['clave']) {
                'solemne_dorado' => 'hover:border-amber-500 has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50/60 has-[:checked]:ring-amber-500',
                'cruz_tradicional' => 'hover:border-blue-900 has-[:checked]:border-blue-900 has-[:checked]:bg-slate-50 has-[:checked]:ring-blue-900',
                'sobrio_laico' => 'hover:border-stone-700 has-[:checked]:border-stone-700 has-[:checked]:bg-stone-50 has-[:checked]:ring-stone-700',
                default => 'hover:border-[#162E4D] has-[:checked]:border-[#162E4D] has-[:checked]:bg-blue-50/50 has-[:checked]:ring-[#162E4D]',
            };
        @endphp
        <label class="p-3 rounded-2xl border-2 border-slate-200 bg-white cursor-pointer flex items-start gap-2.5 transition has-[:checked]:ring-1 {{ $clasesPlantilla }}">
            <input type="radio" name="plantilla_esquela" value="{{ $plantilla['clave'] }}" @checked($plantillaActual === $plantilla['clave']) class="mt-1 accent-[#162E4D]">
            @if($plantilla['imagen_fondo_url'])
                <img src="{{ $plantilla['imagen_fondo_url'] }}" alt="" class="w-12 h-16 shrink-0 rounded-lg object-cover border border-slate-200">
            @else
                <span class="w-12 h-12 shrink-0 rounded-lg bg-slate-100 flex items-center justify-center text-xl">{{ $plantilla['adorno'] }}</span>
            @endif
            <span class="min-w-0">
                <span class="block font-bold text-[#162E4D]">{{ $plantilla['nombre'] }}</span>
                <span class="mt-0.5 block text-[9px] font-bold uppercase tracking-wide text-slate-400">{{ $plantilla['tipo'] }}</span>
                <span class="mt-1 block text-[10.5px] leading-snug text-slate-500 line-clamp-3">{{ $plantilla['descripcion'] }}</span>
            </span>
        </label>
    @endforeach
</div>
