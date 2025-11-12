@extends('layouts.estrutura')

@section('content')
<div class="text-center py-5">
    <h1 class="fw-bold text-white mb-3">Bem-vindo ao Sistema de Automóveis 🚗</h1>
    <p class="lead text-light mb-5">
        Gerencie seu catálogo de automóveis de forma prática e moderna.<br>
        Cadastre, edite, exclua e visualize carros conectados à sua API.
    </p>
    <a href="{{ route('automoveis.index') }}" class="btn btn-custom btn-azul me-2">
        <i class="bi bi-car-front"></i> Entrar no Catálogo
    </a>
    <a href="#" class="btn btn-custom btn-amarelo">
        <i class="bi bi-info-circle"></i> Sobre o Sistema
    </a>
</div>
@endsection
