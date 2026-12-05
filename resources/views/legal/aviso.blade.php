@extends('layouts.app')

@section('title', __('Aviso legal').' · '.config('restaurante.nombre'))

@section('content')
<div class="row justify-content-center">
    <article class="col-lg-9 card card-body p-4 p-md-5">
        {{-- El texto está en un archivo por idioma: legal/es/aviso y legal/en/aviso --}}
        @include('legal.'.(app()->getLocale() === 'en' ? 'en' : 'es').'.aviso')
    </article>
</div>
@endsection
