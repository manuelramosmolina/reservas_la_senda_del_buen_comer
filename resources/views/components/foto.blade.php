{{--
    Foto del restaurante con su pie opcional.
    Uso: <x-foto foto="bodega" alt="Bodega con botelleros" titulo="La bodega" clase="foto-casa" />
    Carga la versión pequeña (-800) en el móvil y la grande en pantallas anchas.
--}}
@props(['foto', 'alt' => '', 'titulo' => null, 'clase' => '', 'tamanos' => '(min-width: 768px) 33vw, 100vw'])

@php
    // Ancho real de la versión grande de cada foto (las demás son verticales de 896 px)
    $anchos = ['portada' => 1408, 'mesa-compartir' => 1376, 'chuleton-pizarra' => 1376, 'sala' => 768];
    $ancho = $anchos[$foto] ?? 896;
@endphp

<figure {{ $attributes->merge(['class' => 'mb-0']) }}>
    <img src="{{ asset('img/'.$foto.'.jpg') }}"
         srcset="{{ asset('img/'.$foto.'-800.jpg') }} 800w, {{ asset('img/'.$foto.'.jpg') }} {{ $ancho }}w"
         sizes="{{ $tamanos }}" alt="{{ $alt }}" loading="lazy" decoding="async" class="foto {{ $clase }}">
    @if ($titulo)
        <figcaption class="foto-pie">{{ $titulo }}</figcaption>
    @endif
</figure>
