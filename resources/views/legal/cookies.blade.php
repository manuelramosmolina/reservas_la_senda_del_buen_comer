@extends('layouts.app')

@section('title', 'Política de cookies · '.config('restaurante.nombre'))

@section('content')
<div class="row justify-content-center">
    <article class="col-lg-9 card card-body p-4 p-md-5">
        <h1 class="titulo-grande mb-4">Política de cookies</h1>

        <p>Este sitio solo usa <strong>cookies técnicas</strong>, imprescindibles para que funcione. No usamos cookies
            de análisis, publicidad ni redes sociales. Las cookies técnicas no necesitan tu consentimiento
            (artículo 22.2 de la LSSI), por eso no mostramos un aviso para aceptarlas.</p>

        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>Cookie</th><th>Para qué sirve</th><th>Duración</th></tr></thead>
                <tbody>
                    <tr><td>Sesión de la aplicación</td><td>Mantener tu sesión iniciada mientras navegas</td>
                        <td>{{ config('session.lifetime') }} minutos sin actividad</td></tr>
                    <tr><td>XSRF-TOKEN</td><td>Proteger los formularios frente a envíos fraudulentos</td>
                        <td>La misma que la sesión</td></tr>
                    <tr><td>remember_web_…</td><td>Recordar tu sesión si marcas «Recordarme» al entrar</td>
                        <td>Hasta que cierres sesión</td></tr>
                </tbody>
            </table>
        </div>

        <p>Puedes borrar o bloquear las cookies desde la configuración de tu navegador. Si las bloqueas,
            no podrás iniciar sesión ni reservar.</p>
    </article>
</div>
@endsection
