@extends('layouts.app')

@section('title', 'Aviso legal · '.config('restaurante.nombre'))

@section('content')
<div class="row justify-content-center">
    <article class="col-lg-9 card card-body p-4 p-md-5">
        <h1 class="titulo-grande mb-4">Aviso legal</h1>

        <p>En cumplimiento del artículo 10 de la Ley 34/2002, de Servicios de la Sociedad de la Información y de
            Comercio Electrónico (LSSI), se informa de los datos del titular de este sitio web.</p>

        <h2 class="h5 mt-4">Titular</h2>
        <ul>
            <li><strong>Nombre comercial:</strong> {{ config('restaurante.nombre_completo') }}</li>
            <li><strong>Titular:</strong> {{ config('restaurante.titular') }}</li>
            <li><strong>NIF:</strong> {{ config('restaurante.nif') }}</li>
            <li><strong>Domicilio:</strong> {{ config('restaurante.direccion') }}</li>
            <li><strong>Email:</strong> <a href="mailto:{{ config('restaurante.email') }}">{{ config('restaurante.email') }}</a></li>
            <li><strong>Teléfono:</strong> {{ config('restaurante.telefono') }}</li>
        </ul>

        <h2 class="h5 mt-4">Objeto</h2>
        <p>Este sitio web permite consultar información del restaurante y gestionar reservas de mesa online.
            Al usarlo, aceptas estas condiciones.</p>

        <h2 class="h5 mt-4">Condiciones de uso</h2>
        <p>Te comprometes a usar el sitio de forma lícita y a facilitar datos veraces al registrarte y reservar.
            El restaurante puede rechazar o cancelar reservas que incumplan sus condiciones o hechas con datos falsos.</p>

        <h2 class="h5 mt-4">Propiedad intelectual</h2>
        <p>Los textos, imágenes, logotipos y el diseño de este sitio pertenecen al titular o se usan con permiso.
            No se pueden reproducir sin autorización.</p>

        <h2 class="h5 mt-4">Responsabilidad</h2>
        <p>El titular procura que la información sea correcta y que el servicio funcione sin interrupciones,
            pero no garantiza la ausencia de errores técnicos. Una reserva solo es firme cuando el restaurante la confirma.</p>

        <h2 class="h5 mt-4">Legislación aplicable</h2>
        <p>Este aviso legal se rige por la legislación española.</p>

        <p class="small text-muted mt-4 mb-0">Texto elaborado para el proyecto de fin de grado. Antes de publicar el sitio,
            el titular debe completar sus datos y revisarlo.</p>
    </article>
</div>
@endsection
