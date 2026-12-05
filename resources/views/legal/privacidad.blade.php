@extends('layouts.app')

@section('title', __('Política de privacidad').' · '.config('restaurante.nombre'))

@section('content')
<div class="row justify-content-center">
    <article class="col-lg-9 card card-body p-4 p-md-5">
        {{-- El texto está en un archivo por idioma: legal/es/privacidad y legal/en/privacidad --}}
        @include('legal.'.(app()->getLocale() === 'en' ? 'en' : 'es').'.privacidad')
    </article>
</div>
@endsection
