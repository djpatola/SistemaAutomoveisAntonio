@extends('layouts.estrutura')

@section('content')
<div class="card shadow p-4 border-0" style="background-color:#f9fbfc;">
    <h2 class="mb-4 text-success">
        <i class="bi bi-plus-circle"></i> Cadastrar Automóvel
    </h2>

    <form method="POST" action="{{ route('automoveis.store') }}">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-primary">Nome</label>
                <input type="text" name="nome" class="form-control" placeholder="Ex: Corolla" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-primary">Marca</label>
                <input type="text" name="marca" class="form-control" placeholder="Ex: Toyota" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-primary">Modelo</label>
                <input type="text" name="modelo" class="form-control" placeholder="Ex: XEi 2.0 Flex" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold text-primary">Ano</label>
                <input type="number" name="ano" class="form-control" placeholder="Ex: 2024" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold text-primary">Cor</label>
                <input type="text" name="cor" class="form-control" placeholder="Ex: Prata" required>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label fw-bold text-primary">Descrição</label>
                <textarea name="descricao" class="form-control" rows="3" placeholder="Ex: Sedan automático, ótimo estado..." required></textarea>
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-success px-4 me-2">
                <i class="bi bi-check-circle"></i> Cadastrar
            </button>
            <a href="{{ route('automoveis.index') }}" class="btn btn-secondary px-4">
                <i class="bi bi-arrow-left-circle"></i> Voltar
            </a>
        </div>
    </form>
</div>
@endsection
