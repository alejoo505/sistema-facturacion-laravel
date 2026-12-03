<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGFI - Sistema de Facturación e Inventarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="d-flex">
        <!-- Menú Lateral Institucional -->
        <nav class="bg-dark text-white p-3 min-vh-100 d-flex flex-column" style="width: 265px; flex-shrink: 0;">
            <div class="border-bottom border-secondary pb-3 mb-3">
                <h5 class="fw-bold mb-0 text-info">
                    <i class="bi bi-box-seam me-2"></i>SIGFI Empresarial
                </h5>
                <small class="text-secondary">IESTP "Pedro P. Díaz"</small>
            </div>
            <ul class="nav nav-pills flex-column gap-1 mb-auto">
                <li class="nav-item">
                    <a href="{{ route('consultas.index') }}" class="nav-link text-white {{ request()->routeIs('consultas.*') || request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i>Consultas y Reportes
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('facturas.create') }}" class="nav-link text-white {{ request()->routeIs('facturas.create') ? 'active' : '' }}">
                        <i class="bi bi-cart-check me-2"></i>Realizar Venta (Facturar)
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('facturas.index') }}" class="nav-link text-white {{ request()->routeIs('facturas.index') ? 'active' : '' }}">
                        <i class="bi bi-receipt me-2"></i>Historial de Facturas
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('articulos.index') }}" class="nav-link text-white {{ request()->routeIs('articulos.*') ? 'active' : '' }}">
                        <i class="bi bi-boxes me-2"></i>Artículos y Stock
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('clientes.index') }}" class="nav-link text-white {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i>Clientes
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('proveedores.index') }}" class="nav-link text-white {{ request()->routeIs('proveedores.*') ? 'active' : '' }}">
                        <i class="bi bi-truck me-2"></i>Proveedores
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('devoluciones.index') }}" class="nav-link text-white {{ request()->routeIs('devoluciones.*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-return-left me-2"></i>Devoluciones
                    </a>
                </li>
            </ul>
            <div class="border-top border-secondary pt-2 text-secondary small">
                Desarrollo Web Integrado
            </div>
        </nav>

        <!-- Área de Contenido -->
        <main class="flex-grow-1 p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                    <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Se encontraron observaciones:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>