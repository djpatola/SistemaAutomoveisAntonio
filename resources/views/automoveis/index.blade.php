@extends('layouts.estrutura')

@section('content')
<div class="container py-4">

    {{-- Mensagens de sucesso e erro --}}
    @if(session('success'))
        <div class="alert alert-success text-center fw-bold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger text-center fw-bold">{{ session('error') }}</div>
    @endif

    {{-- Cabeçalho e botão novo --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary fw-bold">
            <i class="bi bi-car-front-fill"></i> Catálogo de Automóveis
        </h2>
        <a href="{{ route('automoveis.create') }}" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle"></i> Novo Automóvel
        </a>
    </div>

    {{-- Barra de pesquisa --}}
    <form method="GET" action="{{ route('automoveis.index') }}" class="d-flex mb-3" role="search">
    <input type="text" name="busca" value="{{ $busca ?? '' }}" class="form-control me-2" placeholder="Buscar por nome, marca ou modelo...">
    <button class="btn btn-primary" type="submit">
        <i class="bi bi-search"></i> Buscar
    </button>
</form>


    {{-- Tabela de automóveis --}}
    <div class="card shadow border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color:#00b4d8; color:white;">
                    <tr class="text-center">
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Ano</th>
                        <th>Cor</th>
                        <th>Descrição</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($automoveis as $auto)
                        <tr>
                            <td class="text-center fw-bold">{{ $auto['id'] }}</td>
                            <td>{{ $auto['nome'] }}</td>
                            <td>{{ $auto['marca'] }}</td>
                            <td>{{ $auto['modelo'] ?? '-' }}</td>
                            <td class="text-center">{{ $auto['ano'] ?? '-' }}</td>
                            <td>
                                <span class="badge" style="background-color: {{ strtolower($auto['cor']) == 'vermelho' ? '#ff4d6d' :
                                                                                     (strtolower($auto['cor']) == 'azul' ? '#00b4d8' :
                                                                                     (strtolower($auto['cor']) == 'verde' ? '#9acd32' : '#adb5bd')) }}">
                                    {{ $auto['cor'] ?? '-' }}
                                </span>
                            </td>
                            <td>{{ $auto['descricao'] ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('automoveis.edit', $auto['id']) }}" class="btn btn-warning btn-sm me-2" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('automoveis.destroy', $auto['id']) }}" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Excluir este automóvel?')" title="Excluir">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Nenhum automóvel encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
