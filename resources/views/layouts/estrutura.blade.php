<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Automóveis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(120deg, #00b4d8, #9acd32);
            font-family: "Segoe UI", sans-serif;
            min-height: 100vh;
        }
        nav.navbar {
            background-color: #023e8a !important;
        }
        .navbar-brand {
            font-weight: bold;
            color: #fff !important;
        }
        .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: 500;
            transition: 0.3s;
        }
        .navbar-nav .nav-link:hover {
            color: #ffd60a !important;
        }
        footer {
            text-align: center;
            background-color: #03045e;
            color: #fff;
            padding: 15px 0;
            margin-top: 50px;
        }
        .btn-custom {
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            font-weight: bold;
            color: #fff;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 0 10px rgba(255,255,255,0.5);
        }
        .btn-azul { background-color: #00b4d8; }
        .btn-verde { background-color: #9acd32; }
        .btn-amarelo { background-color: #ffd60a; color: #000; }
        .btn-vermelho { background-color: #ff4d6d; }
    </style>
</head>
<body>

    {{-- Navbar topo --}}
    <nav class="navbar navbar-expand-lg navbar-dark shadow">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                🚗 Sistema de Automóveis
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="{{ route('home') }}" class="nav-link">Início</a></li>
                    <li class="nav-item"><a href="{{ route('automoveis.index') }}" class="nav-link">Automóveis</a></li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Conteúdo das páginas --}}
    <main class="container mt-4">
        @yield('content')
    </main>

    {{-- Rodapé --}}
    <footer>
        <p class="mb-0">Desenvolvido por <strong>Antonio Marcos</strong> © {{ date('Y') }}</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
