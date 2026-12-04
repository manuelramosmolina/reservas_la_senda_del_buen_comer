@extends('layouts.app')

@section('title', 'Política de privacidad · '.config('restaurante.nombre'))

@section('content')
<div class="row justify-content-center">
    <article class="col-lg-9 card card-body p-4 p-md-5">
        <h1 class="titulo-grande mb-4">Política de privacidad</h1>

        <p>Esta política explica cómo tratamos tus datos personales, según el Reglamento (UE) 2016/679 (RGPD)
            y la Ley Orgánica 3/2018 de Protección de Datos Personales y garantía de los derechos digitales.</p>

        <h2 class="h5 mt-4">Responsable del tratamiento</h2>
        <p>{{ config('restaurante.nombre_completo') }} ({{ config('restaurante.titular') }}, NIF {{ config('restaurante.nif') }}), {{ config('restaurante.direccion') }}.
            Email: <a href="mailto:{{ config('restaurante.email') }}">{{ config('restaurante.email') }}</a>.</p>

        <h2 class="h5 mt-4">Qué datos tratamos</h2>
        <ul>
            <li><strong>Datos de tu cuenta:</strong> nombre, email, teléfono (opcional) y contraseña, que se guarda cifrada.</li>
            <li><strong>Datos de tus reservas:</strong> fecha, turno, hora, número de comensales, zona, estado y notas.</li>
            <li><strong>Alergias o intolerancias:</strong> solo si las escribes en las notas. Son datos de salud y los
                tratamos únicamente para preparar tu servicio.</li>
        </ul>

        <h2 class="h5 mt-4">Para qué y con qué base legal</h2>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>Finalidad</th><th>Base legal</th></tr></thead>
                <tbody>
                    <tr><td>Crear y gestionar tu cuenta</td><td>Ejecución de la relación que solicitas (art. 6.1.b RGPD)</td></tr>
                    <tr><td>Gestionar tus reservas y avisarte de cambios</td><td>Ejecución de la relación que solicitas (art. 6.1.b RGPD)</td></tr>
                    <tr><td>Tener en cuenta alergias e intolerancias</td><td>Tu consentimiento explícito al indicarlas (art. 9.2.a RGPD)</td></tr>
                </tbody>
            </table>
        </div>
        <p>No usamos tus datos para publicidad ni tomamos decisiones automatizadas sobre ti.</p>

        <h2 class="h5 mt-4">Cuánto tiempo los guardamos</h2>
        <p>Mientras tu cuenta esté activa. Al borrar tu cuenta desde Mi perfil, se suprimen tu cuenta y tus reservas,
            salvo los datos que debamos conservar bloqueados durante los plazos que marque la ley.</p>

        <h2 class="h5 mt-4">Quién puede verlos</h2>
        <p>Solo el personal del restaurante que gestiona las reservas. No cedemos tus datos a terceros, salvo
            obligación legal. El proveedor del servidor donde se aloja la web actúa como encargado del tratamiento,
            con un contrato que le obliga a protegerlos.</p>

        <h2 class="h5 mt-4">Tus derechos</h2>
        <p>Puedes pedir el acceso, la rectificación o la supresión de tus datos, y oponerte o limitar su tratamiento,
            así como solicitar su portabilidad. Desde <strong>Mi perfil</strong> puedes corregir tus datos, descargarlos y borrar
            tu cuenta. Para lo demás, o si lo prefieres, escríbenos a
            <a href="mailto:{{ config('restaurante.email') }}">{{ config('restaurante.email') }}</a>
            indicando tu nombre y el email de tu cuenta. Si crees que no hemos atendido bien tu solicitud, puedes
            reclamar ante la <a href="https://www.aepd.es" target="_blank" rel="noopener">Agencia Española de Protección de Datos</a>.</p>

        <h2 class="h5 mt-4">Seguridad</h2>
        <p>Las contraseñas se guardan cifradas, la conexión va cifrada (HTTPS) y solo el personal autorizado accede
            al panel de gestión.</p>

        <p class="small text-muted mt-4 mb-0">Texto elaborado para el proyecto de fin de grado. Antes de publicar el sitio,
            el titular debe completar sus datos y revisarlo.</p>
    </article>
</div>
@endsection
