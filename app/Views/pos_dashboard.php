<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RetailPOS Pro | Sistema Punto de Venta & Inventario</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --pos-dark: #0f172a;
            --pos-slate: #1e293b;
            --pos-emerald: #059669;
            --pos-emerald-light: #ecfdf5;
            --pos-amber: #d97706;
            --pos-bg: #f1f5f9;
            --pos-border: #e2e8f0;
        }

        body {
            background-color: var(--pos-bg);
            color: #0f172a;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .navbar-pos {
            background-color: var(--pos-dark);
            border-bottom: 3px solid var(--pos-emerald);
        }

        .brand-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(16, 185, 129, 0.16);
            border: 1px solid rgba(16, 185, 129, 0.45);
            color: #34d399;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .kpi-card {
            background: #ffffff;
            border: 1px solid var(--pos-border);
            border-radius: 12px;
            padding: 1rem 1.2rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
            height: 100%;
        }

        .nav-pos .nav-link {
            color: #475569;
            font-weight: 600;
            border-radius: 8px;
            padding: 0.55rem 1rem;
        }

        .nav-pos .nav-link.active {
            background-color: var(--pos-dark);
            color: #ffffff;
        }

        .card-panel {
            background: #ffffff;
            border: 1px solid var(--pos-border);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .scanner-box {
            background: #f8fafc;
            border: 2px dashed #94a3b8;
            border-radius: 10px;
            padding: 0.85rem;
            transition: border-color 0.2s;
        }

        .scanner-box:focus-within {
            border-color: var(--pos-emerald);
            background: #ffffff;
        }

        .product-tile {
            border: 1px solid var(--pos-border);
            border-radius: 10px;
            padding: 0.85rem;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.16s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-tile:hover:not(.out-of-stock) {
            border-color: var(--pos-emerald);
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(5, 150, 105, 0.1);
        }

        .product-tile.out-of-stock {
            opacity: 0.55;
            cursor: not-allowed;
            background: #f8fafc;
        }

        .ticket-panel {
            background: #ffffff;
            border: 1px solid var(--pos-border);
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
            position: sticky;
            top: 1rem;
        }

        .ticket-header {
            background: var(--pos-dark);
            color: #ffffff;
            padding: 1rem 1.25rem;
            border-radius: 11px 11px 0 0;
        }

        .btn-emerald {
            background-color: var(--pos-emerald);
            border-color: var(--pos-emerald);
            color: #ffffff;
            font-weight: 700;
        }

        .btn-emerald:hover {
            background-color: #047857;
            border-color: #047857;
            color: #ffffff;
        }

        .receipt-paper {
            background: #fffbeb;
            border: 1px dashed #cbd5e1;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.82rem;
            color: #1e293b;
        }

        footer {
            margin-top: auto;
            background: #ffffff;
            border-top: 1px solid var(--pos-border);
            font-size: 0.84rem;
            color: #64748b;
        }

        @media print {
            body * { visibility: hidden; }
            #printableReceipt, #printableReceipt * { visibility: visible; }
            #printableReceipt { position: fixed; left: 0; top: 0; width: 100%; border: none; background: #fff; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-pos py-2.5">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <span class="brand-badge"><i class="bi bi-upc-scan"></i></span>
            <div>
                <div class="fw-bold lh-1">RetailPOS <span class="text-success">Pro</span></div>
                <small class="text-white-50" style="font-size: 0.72rem;">CODEIGNITER 4 &bull; TERMINAL DE CAJA E INVENTARIO</small>
            </div>
        </a>

        <div class="d-flex align-items-center gap-2 ms-auto">
            <a href="/api/productos" target="_blank" class="btn btn-sm btn-outline-light">
                <i class="bi bi-filetype-json me-1"></i>API JSON
            </a>
            <a href="https://github.com/bcontrerasnb-cmd/php-codeigniter-pos" target="_blank" class="btn btn-sm btn-outline-light">
                <i class="bi bi-github me-1"></i>Código
            </a>
            <a id="btnVolverPortafolio" href="https://bcontrerasnb-cmd.github.io/" class="btn btn-sm btn-success">
                <i class="bi bi-arrow-left-circle me-1"></i>Portafolio
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid px-3 px-lg-4 py-3">

    <!-- Barra de Indicadores KPI -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="kpi-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Catálogo Activo</div>
                    <div class="fs-4 fw-bold" id="kpiProductos">0</div>
                    <div class="small text-muted" id="kpiUnidades">0 unidades en sala</div>
                </div>
                <div class="fs-3 text-primary"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Valorización Stock</div>
                    <div class="fs-4 fw-bold mono" id="kpiValorStock">$0</div>
                    <div class="small text-muted">Inventario disponible</div>
                </div>
                <div class="fs-3 text-success"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Alertas Stock Crítico</div>
                    <div class="fs-4 fw-bold text-warning" id="kpiStockBajo">0</div>
                    <div class="small text-muted">Bajo stock mínimo</div>
                </div>
                <div class="fs-3 text-warning"><i class="bi bi-exclamation-triangle-fill"></i></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Ventas Registradas</div>
                    <div class="fs-4 fw-bold mono text-success" id="kpiIngresos">$0</div>
                    <div class="small text-muted" id="kpiTotalVentas">0 boletas emitidas</div>
                </div>
                <div class="fs-3 text-dark"><i class="bi bi-receipt-cutoff"></i></div>
            </div>
        </div>
    </div>

    <!-- Navegación de Módulos -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <ul class="nav nav-pills nav-pos bg-white p-1 rounded-3 border" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="tab-caja-btn" data-bs-toggle="pill" data-bs-target="#pane-caja" type="button">
                    <i class="bi bi-cart-check me-1"></i>Terminal Punto de Venta
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="tab-inventario-btn" data-bs-toggle="pill" data-bs-target="#pane-inventario" type="button">
                    <i class="bi bi-boxes me-1"></i>Inventario y Bodega
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="tab-ventas-btn" data-bs-toggle="pill" data-bs-target="#pane-ventas" type="button">
                    <i class="bi bi-clock-history me-1"></i>Historial de Ventas
                </button>
            </li>
        </ul>

        <button class="btn btn-sm btn-outline-secondary bg-white" onclick="cargarDatos()">
            <i class="bi bi-arrow-clockwise me-1"></i>Actualizar Datos
        </button>
    </div>

    <div class="tab-content">

        <!-- MÓDULO 1: TERMINAL DE CAJA (POS) -->
        <div class="tab-pane fade show active" id="pane-caja" role="tabpanel">
            <div class="row g-3">
                <!-- Catálogo y Lector de Código de Barras -->
                <div class="col-lg-7 col-xl-8">
                    <div class="card-panel p-3">
                        <div class="scanner-box mb-3">
                            <label class="form-label small fw-bold text-uppercase text-muted mb-1">
                                <i class="bi bi-upc me-1 text-success"></i>Lector de Código de Barras / Buscador Rápido (Presiona Enter para escanear)
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-qr-code-scan"></i></span>
                                <input type="text" id="scannerInput" class="form-control form-control-lg mono"
                                    placeholder="Escanea código (ej. 7801001000015) o escribe nombre del producto..."
                                    oninput="filtrarGridPos()" onkeydown="manejarEnterScanner(event)" autofocus>
                                <button class="btn btn-outline-secondary" type="button" onclick="limpiarScanner()">Limpiar</button>
                            </div>
                        </div>

                        <div class="row g-2" id="gridProductosPos">
                            <div class="col-12 text-center py-5 text-muted">Cargando productos...</div>
                        </div>
                    </div>
                </div>

                <!-- Ticket / Carrito de Venta -->
                <div class="col-lg-5 col-xl-4">
                    <div class="ticket-panel">
                        <div class="ticket-header d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold"><i class="bi bi-receipt me-2 text-success"></i>Ticket de Venta</div>
                                <small class="text-white-50">Transacción ACID con descuento de stock</small>
                            </div>
                            <button class="btn btn-sm btn-outline-light" onclick="vaciarCarrito()" title="Vaciar carrito">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>

                        <div class="p-3">
                            <div id="carritoLista" style="max-height: 290px; overflow-y: auto;" class="mb-3">
                                <div class="text-center text-muted py-4 small">
                                    Escanea o selecciona productos del catálogo para iniciar la venta.
                                </div>
                            </div>

                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>Neto (sin IVA):</span>
                                    <span class="mono" id="ticketNeto">$0</span>
                                </div>
                                <div class="d-flex justify-content-between small text-muted mb-2">
                                    <span>IVA (19%):</span>
                                    <span class="mono" id="ticketIva">$0</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded border mb-3">
                                    <span class="fw-bold">TOTAL A PAGAR:</span>
                                    <span class="fs-4 fw-bold mono text-success" id="ticketTotal">$0</span>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold text-muted mb-1">Medio de Pago</label>
                                        <select id="metodoPago" class="form-select form-select-sm" onchange="toggleEfectivo()">
                                            <option value="Efectivo">Efectivo</option>
                                            <option value="Débito">Tarjeta Débito</option>
                                            <option value="Crédito">Tarjeta Crédito</option>
                                            <option value="Transferencia">Transferencia</option>
                                        </select>
                                    </div>
                                    <div class="col-6" id="colMontoRecibido">
                                        <label class="form-label small fw-bold text-muted mb-1">Efectivo Recibido</label>
                                        <input type="number" id="montoRecibido" class="form-control form-control-sm mono" placeholder="0" oninput="calcularVuelto()">
                                    </div>
                                </div>

                                <div id="boxVuelto" class="d-flex justify-content-between small fw-bold text-primary mb-3 px-1">
                                    <span>Vuelto cliente:</span>
                                    <span class="mono" id="ticketVuelto">$0</span>
                                </div>

                                <button id="btnProcesarVenta" class="btn btn-emerald w-100 py-2 fs-6" onclick="procesarVenta()">
                                    <i class="bi bi-check-circle-fill me-2"></i>Emitir Venta y Descontar Stock
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MÓDULO 2: INVENTARIO Y BODEGA -->
        <div class="tab-pane fade" id="pane-inventario" role="tabpanel">
            <div class="row g-3">
                <div class="col-lg-4">
                    <div class="card-panel p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h6 class="fw-bold mb-0" id="formProdTitulo">Nuevo Producto</h6>
                            <button type="button" id="btnCancelarProd" class="btn btn-sm btn-outline-secondary d-none" onclick="resetFormProducto()">Cancelar</button>
                        </div>
                        <form id="formProducto">
                            <input type="hidden" id="prodId">
                            <div class="mb-2">
                                <label class="form-label small fw-bold text-muted">Código de Barras (EAN)</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" id="prodCodigo" class="form-control mono" placeholder="7801001000999" required>
                                    <button type="button" class="btn btn-outline-secondary" onclick="generarCodigoBarras()" title="Generar código EAN">
                                        <i class="bi bi-magic"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-bold text-muted">Nombre del Producto</label>
                                <input type="text" id="prodNombre" class="form-control form-control-sm" placeholder="Ej. Yerba Mate Orgánica 500g" required>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-4">
                                    <label class="form-label small fw-bold text-muted">Precio ($)</label>
                                    <input type="number" id="prodPrecio" class="form-control form-control-sm mono" min="1" step="1" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label small fw-bold text-muted">Stock Actual</label>
                                    <input type="number" id="prodStock" class="form-control form-control-sm mono" min="0" value="10" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label small fw-bold text-muted">Stock Mín.</label>
                                    <input type="number" id="prodStockMin" class="form-control form-control-sm mono" min="1" value="5" required>
                                </div>
                            </div>
                            <button type="submit" id="btnGuardarProd" class="btn btn-dark btn-sm w-100 py-2 fw-semibold">
                                <i class="bi bi-save me-1"></i>Guardar Producto
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card-panel">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0">Maestro de Productos</h6>
                            <input type="text" id="filtroTablaInventario" class="form-control form-control-sm" style="max-width: 240px;" placeholder="Filtrar inventario..." oninput="renderTablaInventario()">
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Código</th>
                                        <th>Producto</th>
                                        <th class="text-end">Precio</th>
                                        <th class="text-center">Stock</th>
                                        <th>Estado</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaInventarioBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MÓDULO 3: HISTORIAL DE VENTAS -->
        <div class="tab-pane fade" id="pane-ventas" role="tabpanel">
            <div class="card-panel">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Registro Histórico de Boletas y Transacciones</h6>
                    <span class="badge bg-dark" id="badgeCountVentas">0 ventas</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>N° Boleta</th>
                                <th>Fecha y Hora</th>
                                <th>Medio de Pago</th>
                                <th>Detalle Productos</th>
                                <th class="text-end">Total Venta</th>
                                <th class="text-end">Comprobante</th>
                            </tr>
                        </thead>
                        <tbody id="tablaVentasBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Modal Boleta / Comprobante -->
<div class="modal fade" id="modalBoleta" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title fw-bold">Comprobante de Venta</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="printableReceipt">
                <div class="receipt-paper p-3 rounded" id="contenidoBoleta"></div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-sm btn-dark" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Imprimir Ticket
                </button>
            </div>
        </div>
    </div>
</div>

<footer class="py-3 px-4 mt-4">
    <div class="container-fluid d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
        <div><strong>RetailPOS Pro</strong> &bull; PHP 8.2, CodeIgniter 4, Transacciones ACID & SQLite3</div>
        <div>Desarrollado por <strong>Bastián Contreras</strong></div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let productos = [];
    let ventas = [];
    let carrito = [];
    let editandoProd = false;

    (function initPortfolioBackLink() {
        const params = new URLSearchParams(window.location.search);
        const url = params.get('portfolio');
        if (url) document.getElementById('btnVolverPortafolio').href = url;
    })();

    const clp = new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', maximumFractionDigits: 0 });

    async function cargarDatos() {
        try {
            const [resProd, resVentas] = await Promise.all([
                fetch('/api/productos'),
                fetch('/api/ventas')
            ]);
            productos = await resProd.json();
            ventas = await resVentas.json();

            actualizarKPIs();
            filtrarGridPos();
            renderTablaInventario();
            renderTablaVentas();
        } catch (err) {
            console.error(err);
            Swal.fire('Error de conexión', 'No se pudo sincronizar con la API de CodeIgniter.', 'error');
        }
    }

    function actualizarKPIs() {
        const totalProd = productos.length;
        const unidades = productos.reduce((acc, p) => acc + Number(p.stock || 0), 0);
        const valorStock = productos.reduce((acc, p) => acc + (Number(p.precio || 0) * Number(p.stock || 0)), 0);
        const stockBajo = productos.filter(p => Number(p.stock) <= Number(p.stock_minimo)).length;
        const ingresos = ventas.reduce((acc, v) => acc + Number(v.total || 0), 0);

        document.getElementById('kpiProductos').textContent = totalProd;
        document.getElementById('kpiUnidades').textContent = `${unidades} unidades en sala`;
        document.getElementById('kpiValorStock').textContent = clp.format(valorStock);
        document.getElementById('kpiStockBajo').textContent = stockBajo;
        document.getElementById('kpiIngresos').textContent = clp.format(ingresos);
        document.getElementById('kpiTotalVentas').textContent = `${ventas.length} boletas emitidas`;
    }

    // --- POS TERMINAL ---
    function filtrarGridPos() {
        const q = (document.getElementById('scannerInput').value || '').toLowerCase().trim();
        const filtrados = productos.filter(p =>
            p.nombre.toLowerCase().includes(q) || p.codigo_barra.toLowerCase().includes(q)
        );

        const grid = document.getElementById('gridProductosPos');
        if (filtrados.length === 0) {
            grid.innerHTML = `<div class="col-12 text-center py-4 text-muted">No hay productos que coincidan con "${escapeHtml(q)}".</div>`;
            return;
        }

        grid.innerHTML = filtrados.map(p => {
            const stock = Number(p.stock);
            const sinStock = stock <= 0;
            const bajo = stock > 0 && stock <= Number(p.stock_minimo);
            const badgeClass = sinStock ? 'bg-danger' : (bajo ? 'bg-warning text-dark' : 'bg-success bg-opacity-10 text-success border border-success border-opacity-25');

            return `
                <div class="col-6 col-md-4 col-xl-3">
                    <div class="product-tile ${sinStock ? 'out-of-stock' : ''}" onclick="${sinStock ? '' : `agregarAlCarrito(${p.id})`}">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="mono text-muted" style="font-size: 0.7rem;">${escapeHtml(p.codigo_barra)}</span>
                                <span class="badge ${badgeClass}" style="font-size: 0.68rem;">${sinStock ? 'Agotado' : `${stock} un.`}</span>
                            </div>
                            <div class="fw-semibold small text-dark mb-2">${escapeHtml(p.nombre)}</div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="fw-bold mono text-dark">${clp.format(p.precio)}</span>
                            <span class="text-success small fw-semibold"><i class="bi bi-plus-circle-fill"></i></span>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function manejarEnterScanner(e) {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const code = e.target.value.trim();
        if (!code) return;

        const exacto = productos.find(p => p.codigo_barra === code);
        if (exacto) {
            if (Number(exacto.stock) <= 0) {
                Swal.fire('Sin Stock', `El producto "${exacto.nombre}" está agotado.`, 'warning');
            } else {
                agregarAlCarrito(exacto.id);
                e.target.value = '';
                filtrarGridPos();
            }
        }
    }

    function limpiarScanner() {
        const input = document.getElementById('scannerInput');
        input.value = '';
        input.focus();
        filtrarGridPos();
    }

    function agregarAlCarrito(productoId) {
        const prod = productos.find(p => Number(p.id) === Number(productoId));
        if (!prod) return;

        const existente = carrito.find(item => Number(item.id) === Number(productoId));
        if (existente) {
            if (existente.cantidad + 1 > Number(prod.stock)) {
                Swal.fire('Límite de Stock', `Solo quedan ${prod.stock} unidades disponibles.`, 'warning');
                return;
            }
            existente.cantidad += 1;
        } else {
            carrito.push({
                id: Number(prod.id),
                codigo_barra: prod.codigo_barra,
                nombre: prod.nombre,
                precio: Number(prod.precio),
                cantidad: 1
            });
        }
        renderCarrito();
    }

    function cambiarCantidad(productoId, delta) {
        const idx = carrito.findIndex(i => i.id === productoId);
        if (idx === -1) return;

        const prod = productos.find(p => Number(p.id) === productoId);
        const nuevaCant = carrito[idx].cantidad + delta;

        if (nuevaCant <= 0) {
            carrito.splice(idx, 1);
        } else if (prod && nuevaCant > Number(prod.stock)) {
            Swal.fire('Stock Máximo', `Disponibilidad máxima: ${prod.stock} unidades.`, 'warning');
            return;
        } else {
            carrito[idx].cantidad = nuevaCant;
        }
        renderCarrito();
    }

    function vaciarCarrito() {
        carrito = [];
        document.getElementById('montoRecibido').value = '';
        renderCarrito();
    }

    function renderCarrito() {
        const cont = document.getElementById('carritoLista');
        if (carrito.length === 0) {
            cont.innerHTML = `<div class="text-center text-muted py-4 small">Escanea o selecciona productos del catálogo para iniciar la venta.</div>`;
            actualizarTotalesTicket(0);
            return;
        }

        let total = 0;
        cont.innerHTML = carrito.map(item => {
            const sub = item.precio * item.cantidad;
            total += sub;
            return `
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div class="pe-2" style="max-width: 55%;">
                        <div class="fw-semibold small text-truncate">${escapeHtml(item.nombre)}</div>
                        <div class="mono text-muted" style="font-size: 0.75rem;">${clp.format(item.precio)} c/u</div>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <button class="btn btn-xs btn-outline-secondary px-2 py-0" onclick="cambiarCantidad(${item.id}, -1)">-</button>
                        <span class="mono fw-bold px-1 small">${item.cantidad}</span>
                        <button class="btn btn-xs btn-outline-secondary px-2 py-0" onclick="cambiarCantidad(${item.id}, 1)">+</button>
                    </div>
                    <div class="mono fw-bold small text-end" style="min-width: 72px;">${clp.format(sub)}</div>
                </div>
            `;
        }).join('');

        actualizarTotalesTicket(total);
    }

    function actualizarTotalesTicket(total) {
        const neto = Math.round(total / 1.19);
        const iva = total - neto;
        document.getElementById('ticketNeto').textContent = clp.format(neto);
        document.getElementById('ticketIva').textContent = clp.format(iva);
        document.getElementById('ticketTotal').textContent = clp.format(total);
        calcularVuelto();
    }

    function toggleEfectivo() {
        const esEfectivo = document.getElementById('metodoPago').value === 'Efectivo';
        document.getElementById('colMontoRecibido').style.visibility = esEfectivo ? 'visible' : 'hidden';
        document.getElementById('boxVuelto').style.visibility = esEfectivo ? 'visible' : 'hidden';
    }

    function calcularVuelto() {
        const total = carrito.reduce((acc, i) => acc + (i.precio * i.cantidad), 0);
        const recibido = Number(document.getElementById('montoRecibido').value || 0);
        const vuelto = Math.max(0, recibido - total);
        document.getElementById('ticketVuelto').textContent = clp.format(vuelto);
    }

    async function procesarVenta() {
        if (carrito.length === 0) {
            Swal.fire('Carrito Vacío', 'Agrega al menos un producto antes de emitir la venta.', 'info');
            return;
        }

        const total = carrito.reduce((acc, i) => acc + (i.precio * i.cantidad), 0);
        const metodoPago = document.getElementById('metodoPago').value;

        if (metodoPago === 'Efectivo') {
            const recibido = Number(document.getElementById('montoRecibido').value || 0);
            if (recibido > 0 && recibido < total) {
                Swal.fire('Monto Insuficiente', 'El efectivo recibido es menor al total de la boleta.', 'warning');
                return;
            }
        }

        const itemsSnapshot = [...carrito];

        try {
            const res = await fetch('/api/ventas/procesar', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    items: carrito,
                    total: total,
                    metodo_pago: metodoPago
                })
            });

            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.messages?.error || 'Error al procesar la venta');
            }

            mostrarBoletaModal({
                id: data.venta_id,
                fecha: data.fecha,
                metodo_pago: metodoPago,
                total: total,
                items: itemsSnapshot
            });

            vaciarCarrito();
            await cargarDatos();
        } catch (err) {
            Swal.fire('Error Transaccional', err.message, 'error');
        }
    }

    function mostrarBoletaModal(venta) {
        const neto = Math.round(venta.total / 1.19);
        const iva = venta.total - neto;
        const lineas = venta.items.map(i => `
            <div class="d-flex justify-content-between mb-1">
                <span>${i.cantidad}x ${escapeHtml(i.nombre)}</span>
                <span>${clp.format((i.precio || i.precio_unitario) * i.cantidad)}</span>
            </div>
        `).join('');

        document.getElementById('contenidoBoleta').innerHTML = `
            <div class="text-center border-bottom border-secondary pb-2 mb-2">
                <div class="fw-bold">RETAILPOS PRO SPA</div>
                <div>BOLETA ELECTRÓNICA N° ${String(venta.id).padStart(6, '0')}</div>
                <div class="small text-muted">${escapeHtml(venta.fecha)}</div>
            </div>
            <div class="border-bottom border-secondary pb-2 mb-2">${lineas}</div>
            <div class="d-flex justify-content-between"><span>NETO:</span><span>${clp.format(neto)}</span></div>
            <div class="d-flex justify-content-between"><span>IVA (19%):</span><span>${clp.format(iva)}</span></div>
            <div class="d-flex justify-content-between fw-bold fs-6 mt-1 pt-1 border-top border-secondary">
                <span>TOTAL:</span><span>${clp.format(venta.total)}</span>
            </div>
            <div class="mt-2 small">PAGO: <strong>${escapeHtml(venta.metodo_pago || 'Efectivo')}</strong></div>
            <div class="text-center mt-3 small text-muted">¡Gracias por su preferencia!</div>
        `;

        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalBoleta')).show();
    }

    // --- INVENTARIO CRUD ---
    function renderTablaInventario() {
        const q = (document.getElementById('filtroTablaInventario').value || '').toLowerCase().trim();
        const lista = productos.filter(p =>
            p.nombre.toLowerCase().includes(q) || p.codigo_barra.toLowerCase().includes(q)
        );

        const tbody = document.getElementById('tablaInventarioBody');
        tbody.innerHTML = lista.map(p => {
            const stock = Number(p.stock);
            const min = Number(p.stock_minimo);
            let badge = '<span class="badge bg-success-subtle text-success border border-success-subtle">Óptimo</span>';
            if (stock === 0) badge = '<span class="badge bg-danger">Agotado</span>';
            else if (stock <= min) badge = '<span class="badge bg-warning text-dark">Stock Crítico</span>';

            return `
                <tr>
                    <td class="mono text-muted">${escapeHtml(p.codigo_barra)}</td>
                    <td class="fw-semibold">${escapeHtml(p.nombre)}</td>
                    <td class="text-end mono fw-bold">${clp.format(p.precio)}</td>
                    <td class="text-center mono">${stock} <span class="text-muted">(mín. ${min})</span></td>
                    <td>${badge}</td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-outline-primary me-1" onclick="editarProducto(${p.id})"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-outline-danger" onclick="eliminarProducto(${p.id})"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    document.getElementById('formProducto').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('prodId').value;
        const payload = {
            codigo_barra: document.getElementById('prodCodigo').value.trim(),
            nombre: document.getElementById('prodNombre').value.trim(),
            precio: Number(document.getElementById('prodPrecio').value),
            stock: Number(document.getElementById('prodStock').value),
            stock_minimo: Number(document.getElementById('prodStockMin').value)
        };

        try {
            const url = editandoProd ? `/api/productos/${id}` : '/api/productos';
            const method = editandoProd ? 'PUT' : 'POST';
            const res = await fetch(url, {
                method,
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const data = await res.json();
            if (!res.ok) throw new Error(data.messages?.error || 'Error al guardar producto');

            Swal.fire({ icon: 'success', title: editandoProd ? 'Producto actualizado' : 'Producto registrado', timer: 1400, showConfirmButton: false });
            resetFormProducto();
            await cargarDatos();
        } catch (err) {
            Swal.fire('Validación', err.message, 'warning');
        }
    });

    function editarProducto(id) {
        const p = productos.find(item => Number(item.id) === Number(id));
        if (!p) return;
        editandoProd = true;
        document.getElementById('prodId').value = p.id;
        document.getElementById('prodCodigo').value = p.codigo_barra;
        document.getElementById('prodNombre').value = p.nombre;
        document.getElementById('prodPrecio').value = p.precio;
        document.getElementById('prodStock').value = p.stock;
        document.getElementById('prodStockMin').value = p.stock_minimo;

        document.getElementById('formProdTitulo').textContent = 'Editar Producto #' + p.id;
        document.getElementById('btnCancelarProd').classList.remove('d-none');
    }

    function resetFormProducto() {
        editandoProd = false;
        document.getElementById('formProducto').reset();
        document.getElementById('prodId').value = '';
        document.getElementById('formProdTitulo').textContent = 'Nuevo Producto';
        document.getElementById('btnCancelarProd').classList.add('d-none');
    }

    async function eliminarProducto(id) {
        const conf = await Swal.fire({
            title: '¿Eliminar producto?',
            text: 'Esta acción eliminará el artículo del catálogo.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Eliminar',
            cancelButtonText: 'Cancelar'
        });
        if (!conf.isConfirmed) return;

        const res = await fetch(`/api/productos/${id}`, { method: 'DELETE' });
        const data = await res.json();
        if (!res.ok) {
            Swal.fire('Restricción', data.messages?.error || 'No se pudo eliminar', 'warning');
            return;
        }
        Swal.fire({ icon: 'success', title: 'Eliminado', timer: 1200, showConfirmButton: false });
        await cargarDatos();
    }

    function generarCodigoBarras() {
        const rand = Math.floor(100000000 + Math.random() * 900000000);
        document.getElementById('prodCodigo').value = '780' + rand;
    }

    // --- HISTORIAL DE VENTAS ---
    function renderTablaVentas() {
        document.getElementById('badgeCountVentas').textContent = `${ventas.length} ventas`;
        const tbody = document.getElementById('tablaVentasBody');

        if (ventas.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-muted">Aún no se registran ventas.</td></tr>`;
            return;
        }

        tbody.innerHTML = ventas.map(v => {
            const resumen = (v.items || []).map(i => `${i.cantidad}x ${escapeHtml(i.nombre)}`).join(', ');
            return `
                <tr>
                    <td class="mono fw-bold">#${String(v.id).padStart(5, '0')}</td>
                    <td class="text-muted">${escapeHtml(v.fecha)}</td>
                    <td><span class="badge bg-light text-dark border">${escapeHtml(v.metodo_pago || 'Efectivo')}</span></td>
                    <td class="small text-truncate" style="max-width: 280px;">${resumen || 'Venta general'}</td>
                    <td class="text-end mono fw-bold text-success">${clp.format(v.total)}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-dark" onclick='mostrarBoletaModal(${JSON.stringify(v).replace(/'/g, "&#39;")})'>
                            <i class="bi bi-receipt me-1"></i>Ver Boleta
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    cargarDatos();
</script>
</body>
</html>