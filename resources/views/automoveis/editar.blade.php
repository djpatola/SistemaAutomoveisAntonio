@extends('layouts.estrutura')

@section('content')
<div class="card shadow p-4 border-0" style="background-color:#fdfaf6;">
    <h2 class="mb-4 text-warning">
        <i class="bi bi-pencil-square"></i> Editar Automóvel
    </h2>

    <form method="POST" action="{{ route('automoveis.update', $automovel['id']) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-primary">Nome</label>
                <input type="text" name="nome" class="form-control" value="{{ $automovel['nome'] }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-primary">Marca</label>
                <input type="text" name="marca" class="form-control" value="{{ $automovel['marca'] }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-primary">Modelo</label>
                <input type="text" name="modelo" class="form-control" value="{{ $automovel['modelo'] ?? '' }}" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold text-primary">Ano</label>
                <input type="number" name="ano" class="form-control" value="{{ $automovel['ano'] ?? '' }}" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold text-primary">Cor</label>
                <input type="text" name="cor" class="form-control" value="{{ $automovel['cor'] ?? '' }}" required>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label fw-bold text-primary">Descrição</label>
                <textarea name="descricao" class="form-control" rows="3" required>{{ $automovel['descricao'] ?? '' }}</textarea>
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-warning px-4 me-2">
                <i class="bi bi-check-circle"></i> Salvar Alterações
            </button>
            <a href="{{ route('automoveis.index') }}" class="btn btn-secondary px-4">
                <i class="bi bi-arrow-left-circle"></i> Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
