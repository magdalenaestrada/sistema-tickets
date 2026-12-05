@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4 px-md-4 min-vh-100 ed-reportes">

        {{-- =========================================================
            HEADER
        ========================================================== --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
            <div>
                <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 rounded-pill mb-2">
                    <i class="bi bi-bar-chart-line-fill me-1"></i>
                    Módulo de Reportes
                </span>

                <h4 class="fw-bold text-dark mb-1">
                    Reportes y Consultas
                </h4>

                <p class="text-muted mb-0">
                    Consulta y exporta información de ventas, operaciones, caja y comprobantes.
                </p>
            </div>
        </div>


        {{-- =========================================================
            FILTRO GLOBAL
        ========================================================== --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">

            <div class="card-body p-4">

                <form id="filterForm" class="row g-3 align-items-end">

                    {{-- PERÍODO --}}
                    <div class="col-12 col-xl-5">

                        <label class="form-label micro-text fw-bold text-uppercase text-muted tracking-wide mb-2">
                            <i class="bi bi-calendar3 me-1"></i>
                            Período
                        </label>

                        <div class="btn-group w-100 p-1 bg-light rounded-3" role="group">

                            <input type="radio" class="btn-check" name="period" id="period_today" value="today"
                                onchange="updateDateRange()">

                            <label class="btn btn-sm btn-outline-custom rounded-2 border-0 fw-medium" for="period_today">
                                Hoy
                            </label>


                            <input type="radio" class="btn-check" name="period" id="period_week" value="week"
                                onchange="updateDateRange()">

                            <label class="btn btn-sm btn-outline-custom rounded-2 border-0 fw-medium" for="period_week">
                                Esta Semana
                            </label>


                            <input type="radio" class="btn-check" name="period" id="period_month" value="month" checked
                                onchange="updateDateRange()">

                            <label class="btn btn-sm btn-outline-custom rounded-2 border-0 fw-medium" for="period_month">
                                Este Mes
                            </label>


                            <input type="radio" class="btn-check" name="period" id="period_year" value="year"
                                onchange="updateDateRange()">

                            <label class="btn btn-sm btn-outline-custom rounded-2 border-0 fw-medium" for="period_year">
                                Año
                            </label>


                            <input type="radio" class="btn-check" name="period" id="period_custom" value="custom"
                                onchange="updateDateRange()">

                            <label class="btn btn-sm btn-outline-custom rounded-2 border-0 fw-medium" for="period_custom">
                                Personalizado
                            </label>

                        </div>

                    </div>


                    {{-- FECHAS --}}
                    <div class="col-12 col-md-7 col-xl-4" id="customDateInputs">

                        <label class="form-label micro-text fw-bold text-uppercase text-muted tracking-wide mb-2">
                            <i class="bi bi-calendar-range me-1"></i>
                            Rango de Fechas
                        </label>

                        <div class="input-group input-group-sm">

                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-calendar-event text-muted"></i>
                            </span>

                            <input type="date" class="form-control border-start-0" name="date_from" id="date_from">

                            <span class="input-group-text bg-light text-muted fw-bold">
                                a
                            </span>

                            <input type="date" class="form-control border-start-0" name="date_to" id="date_to">

                        </div>

                    </div>


                    {{-- BOTÓN --}}
                    <div class="col-12 col-md-5 col-xl-3 ms-auto">

                        <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold py-2 rounded-3 shadow-sm"
                            onclick="applyGlobalFilters()">

                            <i class="bi bi-funnel-fill me-1"></i>
                            Aplicar Filtro Global

                        </button>

                    </div>

                </form>

            </div>
        </div>


        {{-- =========================================================
            BUSCADOR ÚNICO PARA HISTORIALES PERSONALES
            No modifica los filtros de reportes generales, caja o administración.
        ========================================================== --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white ed-person-search">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="ed-person-icon"><i class="bi bi-person-vcard"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Buscar historial de una persona</h6>
                        <p class="text-muted small mb-0">Escribe una sola vez el DNI para filtrar los reportes de Pasajes, Encomiendas y Sobreequipajes.</p>
                    </div>
                </div>
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-5 col-xl-4">
                        <label class="form-label fw-semibold small" for="reporte_persona_dni">DNI (opcional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-person-badge text-muted"></i></span>
                            <input type="text" id="reporte_persona_dni" class="form-control"
                                inputmode="numeric" maxlength="8" pattern="[0-9]{8}"
                                placeholder="Ej.: 01234567" autocomplete="off"
                                aria-describedby="reporte_persona_ayuda"
                                oninput="reiniciarBusquedaPersonaGlobal()"
                                onkeydown="if (event.key === 'Enter') { event.preventDefault(); buscarPersonaGlobal(); }">
                        </div>
                    </div>
                    <div class="col-12 col-md-4 col-xl-5">
                        <label class="form-label fw-semibold small" for="reporte_persona_nombre">Persona encontrada</label>
                        <input type="text" id="reporte_persona_nombre" class="form-control bg-light"
                            readonly placeholder="Todas las personas" aria-live="polite">
                    </div>
                    <div class="col-12 col-md-3 col-xl-3">
                        <div class="d-flex gap-2">
                            <button type="button" id="btnBuscarPersonaGlobal" class="btn btn-primary flex-fill"
                                onclick="buscarPersonaGlobal()"><i class="bi bi-search me-1"></i> Buscar</button>
                            <button type="button" class="btn btn-outline-secondary"
                                onclick="limpiarBusquedaPersonaGlobal()" title="Mostrar todos" aria-label="Limpiar DNI">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
                    <div id="reporte_persona_ayuda" class="form-text mt-0">
                        Sin DNI, se exportan todos los registros del período. Si ingresas uno, pulsa Buscar para confirmar el nombre.
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="ed-person-tag"><i class="bi bi-ticket-perforated"></i> Pasajes</span>
                        <span class="ed-person-tag"><i class="bi bi-box-seam"></i> Encomiendas</span>
                        <span class="ed-person-tag"><i class="bi bi-luggage"></i> Sobreequipajes</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Navegación visual: no modifica los filtros ni las exportaciones --}}
        <div class="ed-overview row g-3 mb-4">
            <div class="col-6 col-xl-3"><div class="ed-stat"><span class="ed-stat-icon purple"><i class="bi bi-grid"></i></span><div><small>REPORTES DISPONIBLES</small><strong id="edTotalReportes">13</strong><span>En el catálogo</span></div></div></div>
            <div class="col-6 col-xl-3"><div class="ed-stat"><span class="ed-stat-icon green"><i class="bi bi-collection"></i></span><div><small>CATEGORÍAS</small><strong>5</strong><span>Áreas de consulta</span></div></div></div>
            <div class="col-6 col-xl-3"><div class="ed-stat"><span class="ed-stat-icon blue"><i class="bi bi-file-earmark-pdf"></i></span><div><small>EXPORTACIÓN PDF</small><strong>PDF</strong><span>Documentos descargables</span></div></div></div>
            <div class="col-6 col-xl-3"><div class="ed-stat"><span class="ed-stat-icon amber"><i class="bi bi-file-earmark-excel"></i></span><div><small>EXPORTACIÓN EXCEL</small><strong>XLS</strong><span>Archivos de análisis</span></div></div></div>
        </div>
        <div class="ed-toolbar d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-center mb-3">
            <div><h5 class="fw-bold mb-1">Catálogo de reportes</h5><p class="text-muted mb-0 small">Encuentra tus reportes por nombre o área.</p></div>
            <div class="ed-search"><i class="bi bi-search"></i><input id="edBuscarReporte" type="search" class="form-control" placeholder="Buscar reporte por nombre o tema…" aria-label="Buscar reportes"></div>
        </div>
        <div class="ed-category-nav mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><strong>Explorar por área</strong><div class="text-muted small">Selecciona una categoría para ver sus reportes.</div></div></div>
            <div class="ed-category-pills" id="edCategoryPills">
<button type="button" class="ed-pill active" data-category="all"><i class="bi bi-grid"></i> Todos</button>
<button type="button" class="ed-pill" data-category="ventas"><i class="bi bi-cash-stack"></i> Ventas</button>
<button type="button" class="ed-pill" data-category="pasajeros"><i class="bi bi-people"></i> Pasajeros</button>
<button type="button" class="ed-pill" data-category="sobreequipaje"><i class="bi bi-suitcase-lg"></i> Sobreequipaje</button>
<button type="button" class="ed-pill" data-category="operaciones"><i class="bi bi-bus-front"></i> Operaciones</button>
<button type="button" class="ed-pill" data-category="caja"><i class="bi bi-wallet2"></i> Caja y recaudación</button>
<button type="button" class="ed-pill" data-category="administracion-control"><i class="bi bi-shield-check"></i> Administración</button>
</div>
        </div>
        <div id="edSinResultados" class="ed-empty mb-3" hidden>No encontramos reportes con esos criterios.</div>

        {{-- Catálogo completo del prototipo. Los botones sin respaldo están desactivados. --}}
        <div class="row g-4">
<section class="col-12 ed-report-section" data-ed-category="ventas"><div class="card border-0 shadow-sm rounded-4 ed-category-card"><div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0"><div class="d-flex align-items-center gap-2"><div class="ed-group-icon"><i class="bi bi-cash-stack"></i></div><div><h5 class="fw-bold mb-1">1. Reportes de ventas</h5><p class="small text-muted mb-0">Ventas, facturación y desempeño comercial.</p></div></div></div><div class="card-body p-4"><div class="row g-3"><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-bar-chart-fill"></i></span><div><h6 class="mb-1">Reporte General de Ventas</h6><p class="mb-0">Consolidado general de pasajes, encomiendas y sobreequipajes.</p></div></div><details class="ed-proto-filters"><summary><i class="bi bi-sliders2 me-1"></i> Filtros específicos</summary><div class="ed-proto-fields"><div class="ed-filter-item"><label for="reporte_general_sucursal">Sucursal</label><select class="form-select form-select-sm border-0 shadow-sm" id="reporte_general_sucursal">
<option value="">
                                                Todas las Sucursales
                                            </option>

                                            @foreach ($sucursales as $sucursal)
                                                <option value="{{ $sucursal->id }}">
                                                    {{ $sucursal->nombre_comercial }}
                                                </option>
                                            @endforeach

                                        </select></div><div class="ed-filter-item"><label for="reporte_general_usuario">Vendedor</label><select class="form-select form-select-sm mt-2" id="reporte_general_usuario">
<option value="">Todos los vendedores</option>
                                            @foreach ($usuarios as $usuario)
                                                <option value="{{ $usuario->id }}">{{ $usuario->persona?->nombre_completo ?? $usuario->name }}</option>
                                            @endforeach
                                        </select></div><div class="ed-filter-item"><label for="reporte_general_servicio">Servicio</label><select class="form-select form-select-sm mt-2" id="reporte_general_servicio">
<option value="">Todos los servicios</option>
<option value="pasaje">Pasajes</option>
<option value="encomienda">Encomiendas</option>
<option value="sobreequipaje">Sobreequipajes</option>
</select></div><div class="ed-filter-item"><label for="reporte_general_metodo_pago">Medio de pago</label><select class="form-select form-select-sm mt-2" id="reporte_general_metodo_pago">
<option value="">Todos los medios de pago</option>
                                            @foreach ($metodosPagoReporte as $metodo)
                                                <option value="{{ $metodo->id }}">{{ $metodo->nombre ?? $metodo->descripcion }}</option>
                                            @endforeach
                                        </select></div><div class="ed-filter-item"><label for="reporte_general_estado">Estado</label><select class="form-select form-select-sm mt-2" id="reporte_general_estado">
<option value="">Todos los estados</option>
<option value="EMITIDO">Emitido</option>
<option value="ANULADO">Anulado</option>
</select></div></div></details><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100 rounded-2" onclick="exportarVentasGeneral('pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i>
                                            PDF

                                        </button><button class="btn btn-outline-success btn-sm w-100 rounded-2" onclick="exportarVentasGeneral('excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i>
                                            Excel

                                        </button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-ticket-perforated"></i></span><div><h6 class="mb-1">Venta general de pasajes</h6><p class="mb-0">Boletos, pasajeros, rutas, asientos e importes. El DNI se ingresa en el buscador superior.</p></div></div><details class="ed-proto-filters"><summary><i class="bi bi-sliders2 me-1"></i> Filtros de pasajes</summary>
<div class="ed-proto-fields">
<div class="ed-filter-item"><label for="pasajes_sucursal_id">Sucursal de venta</label>
<select id="pasajes_sucursal_id" class="form-select form-select-sm"><option value="">Todas las sucursales</option>
@foreach($sucursales as $sucursal)<option value="{{ $sucursal->id }}">{{ $sucursal->nombre_comercial ?? $sucursal->nombre }}</option>@endforeach
</select></div>
<div class="ed-filter-item"><label for="pasajes_usuario_id">Vendedor</label>
<select id="pasajes_usuario_id" class="form-select form-select-sm"><option value="">Todos los vendedores</option>
@foreach($usuarios as $usuario)<option value="{{ $usuario->id }}">{{ $usuario->persona?->nombre_completo ?? $usuario->name }}</option>@endforeach
</select></div>
</div></details><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100" onclick="exportarVentaPasajes('pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i> PDF
                                        </button><button class="btn btn-outline-success btn-sm w-100" onclick="exportarVentaPasajes('excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i> Excel
                                        </button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-person-badge"></i></span><div><h6 class="mb-1">Ventas por usuario / cajero</h6><p class="mb-0">Ventas, operaciones, anulaciones y total neto por vendedor.</p></div></div><details class="ed-proto-filters"><summary><i class="bi bi-sliders2 me-1"></i> Filtros específicos</summary><div class="ed-proto-fields"><div class="ed-filter-item"><label for="reporte_vendedor_id">Vendedor</label><select class="form-select form-select-sm border-0 shadow-sm" id="reporte_vendedor_id">
<option value="">
                                                Todos los Vendedores
                                            </option>

                                            @foreach ($usuarios as $usuario)
                                                <option value="{{ $usuario->id }}">
                                                    {{ $usuario->persona->nombre_completo ?? $usuario->name }}
                                                </option>
                                            @endforeach

                                        </select></div></div></details><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100" onclick="exportarVentasUsuario('pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i>
                                            PDF
                                        </button><button class="btn btn-outline-success btn-sm w-100" onclick="exportarVentasUsuario('excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i>
                                            Excel
                                        </button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-building"></i></span><div><h6 class="mb-1">Ventas por agencia / sucursal</h6><p class="mb-0">Resumen de ventas y operaciones por agencia.</p></div></div><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100" onclick="exportarReporte('ventas-sucursal','pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i>
                                            PDF
                                        </button><button class="btn btn-outline-success btn-sm w-100" onclick="exportarReporte('ventas-sucursal','excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i>
                                            Excel
                                        </button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-signpost-2"></i></span><div><h6 class="mb-1">Ventas por ruta</h6><p class="mb-0">Resumen de operaciones e ingresos por origen y destino.</p></div></div><details class="ed-proto-filters"><summary><i class="bi bi-sliders2 me-1"></i> Filtros específicos</summary><div class="ed-proto-fields"><div class="ed-filter-item"><label for="reporte_ruta_id">Ruta</label><select class="form-select form-select-sm border-0 shadow-sm" id="reporte_ruta_id">
<option value="">
                                                Todas las Rutas
                                            </option>

                                            @foreach ($rutas as $ruta)
                                                <option value="{{ $ruta->id }}">
                                                    {{ $ruta->nombre ?? $ruta->descripcion }}
                                                </option>
                                            @endforeach

                                        </select></div></div></details><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100" onclick="exportarVentasRuta('pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i>
                                            PDF
                                        </button><button class="btn btn-outline-success btn-sm w-100" onclick="exportarVentasRuta('excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i>
                                            Excel
                                        </button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-box-seam"></i></span><div><h6 class="mb-1">Venta de encomiendas</h6><p class="mb-0">Remitentes, destinatarios, bultos, peso y rutas. DNI opcional en el buscador superior.</p></div></div><details class="ed-proto-filters"><summary><i class="bi bi-sliders2 me-1"></i> Filtros específicos</summary><div class="ed-proto-fields"><div class="ed-filter-item"><label for="reporte_encomiendas_tipo_persona">Buscar como</label><select class="form-select form-select-sm mb-2" id="reporte_encomiendas_tipo_persona">
<option value="ambos">Emisor o receptor</option>
<option value="emisor">Solo emisor</option>
<option value="receptor">Solo receptor</option>
</select></div></div></details><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100" onclick="exportarVentaEncomiendas('pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i>
                                            PDF
                                        </button><button class="btn btn-outline-success btn-sm w-100" onclick="exportarVentaEncomiendas('excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i>
                                            Excel
                                        </button></div></article></div></div></div></div></section>
<section class="col-12 ed-report-section" data-ed-category="pasajeros"><div class="card border-0 shadow-sm rounded-4 ed-category-card"><div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0"><div class="d-flex align-items-center gap-2"><div class="ed-group-icon"><i class="bi bi-people"></i></div><div><h5 class="fw-bold mb-1">2. Pasajeros</h5><p class="small text-muted mb-0">Manifiestos, abordajes y consultas del historial del pasajero.</p></div></div></div><div class="card-body p-4"><div class="row g-3"><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-people"></i></span><div><h6 class="mb-1">Transportados por ruta <span class="ed-soon">PRÓXIMAMENTE</span></h6><p class="mb-0">Pasajeros, bus, asiento, documento, punto y estado de abordaje.</p></div></div><div class="ed-report-buttons"><button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="Este reporte todavía no está conectado con Laravel"><i class="bi bi-lock me-1"></i> Pendiente de implementación</button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-clock-history"></i></span><div><h6 class="mb-1">Historial de pasajero <span class="ed-soon">PRÓXIMAMENTE</span></h6><p class="mb-0">Búsqueda por documento o nombre para consultar compras, rutas, asiento y estado de boleto.</p></div></div><div class="ed-report-buttons"><button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="Este reporte todavía no está conectado con Laravel"><i class="bi bi-lock me-1"></i> Pendiente de implementación</button></div></article></div></div></div></div></section>
<section class="col-12 ed-report-section" data-ed-category="sobreequipaje"><div class="card border-0 shadow-sm rounded-4 ed-category-card"><div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0"><div class="d-flex align-items-center gap-2"><div class="ed-group-icon"><i class="bi bi-suitcase-lg"></i></div><div><h5 class="fw-bold mb-1">3. Sobreequipaje</h5><p class="small text-muted mb-0">Control de exceso de peso e importes cobrados por equipaje adicional.</p></div></div></div><div class="card-body p-4"><div class="row g-3"><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-suitcase-lg"></i></span><div><h6 class="mb-1">Sobreequipaje por ruta</h6><p class="mb-0">Equipaje adicional, pasajero y viaje. DNI opcional en el buscador superior.</p></div></div><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100" onclick="exportarVentaSobreequipaje('pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i>
                                            PDF
                                        </button><button class="btn btn-outline-success btn-sm w-100" onclick="exportarVentaSobreequipaje('excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i>
                                            Excel
                                        </button></div></article></div></div></div></div></section>
<section class="col-12 ed-report-section" data-ed-category="operaciones"><div class="card border-0 shadow-sm rounded-4 ed-category-card"><div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0"><div class="d-flex align-items-center gap-2"><div class="ed-group-icon"><i class="bi bi-bus-front"></i></div><div><h5 class="fw-bold mb-1">4. Operativa de viajes y asientos</h5><p class="small text-muted mb-0">Monitoreo de salidas, cancelaciones, liquidaciones y ocupación por viaje.</p></div></div></div><div class="card-body p-4"><div class="row g-3"><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-bus-front"></i></span><div><h6 class="mb-1">Viajes realizados <span class="ed-soon">PRÓXIMAMENTE</span></h6><p class="mb-0">Código de viaje, bus, conductores, ruta y horarios programados frente a los reales.</p></div></div><div class="ed-report-buttons"><button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="Este reporte todavía no está conectado con Laravel"><i class="bi bi-lock me-1"></i> Pendiente de implementación</button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-x-circle"></i></span><div><h6 class="mb-1">Viajes cancelados <span class="ed-soon">PRÓXIMAMENTE</span></h6><p class="mb-0">Viaje, ruta, horario original, bus, motivo y responsable de la cancelación.</p></div></div><div class="ed-report-buttons"><button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="Este reporte todavía no está conectado con Laravel"><i class="bi bi-lock me-1"></i> Pendiente de implementación</button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-grid-3x3-gap"></i></span><div><h6 class="mb-1">Ocupación de asientos <span class="ed-soon">PRÓXIMAMENTE</span></h6><p class="mb-0">Capacidad total, asientos vendidos y libres, más el porcentaje de ocupación.</p></div></div><div class="ed-report-buttons"><button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="Este reporte todavía no está conectado con Laravel"><i class="bi bi-lock me-1"></i> Pendiente de implementación</button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-bus-front"></i></span><div><h6 class="mb-1">Salidas y liquidación por viaje</h6><p class="mb-0">Relaciona cada salida con sus pasajes,
                                            sobreequipajes, encomiendas y ventas totales.</p></div></div><details class="ed-proto-filters"><summary><i class="bi bi-sliders2 me-1"></i> Filtros específicos</summary><div class="ed-proto-fields"><div class="ed-filter-item"><label for="reporte_salida_estado">Estado de salida</label><select class="form-select form-select-sm" id="reporte_salida_estado">
<option value="">
                                                        Todos los Estados
                                                    </option>
<option value="programado">
                                                        Programado
                                                    </option>
<option value="en_ruta">
                                                        En Ruta
                                                    </option>
<option value="finalizado">
                                                        Finalizado
                                                    </option>
<option value="cancelado">
                                                        Cancelado
                                                    </option>
</select></div><div class="ed-filter-item"><label for="reporte_salida_ruta">Ruta</label><select class="form-select form-select-sm" id="reporte_salida_ruta">
<option value="">
                                                        Todas las Rutas
                                                    </option>

                                                    @foreach ($rutas as $ruta)
                                                        <option value="{{ $ruta->id }}">
                                                            {{ $ruta->nombre ?? $ruta->descripcion }}
                                                        </option>
                                                    @endforeach

                                                </select></div></div></details><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100" onclick="exportarReporte('salidas-liquidacion','pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i>
                                            PDF
                                        </button><button class="btn btn-outline-success btn-sm w-100" onclick="exportarReporte('salidas-liquidacion','excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i>
                                            Excel
                                        </button></div></article></div></div></div></div></section>
<section class="col-12 ed-report-section" data-ed-category="caja"><div class="card border-0 shadow-sm rounded-4 ed-category-card"><div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0"><div class="d-flex align-items-center gap-2"><div class="ed-group-icon"><i class="bi bi-wallet2"></i></div><div><h5 class="fw-bold mb-1">5. Caja y recaudación</h5><p class="small text-muted mb-0">Cuadres de caja y consolidado de ingresos por vendedor, sucursal y medio de pago.</p></div></div></div><div class="card-body p-4"><div class="row g-3"><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-wallet2"></i></span><div><h6 class="mb-1">Cuadre de caja por vendedor</h6><p class="mb-0">Ventas, anulaciones, devoluciones,
                                            declarado, esperado y diferencias.</p></div></div><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100" onclick="exportarReporte('cuadre-caja-vendedor','pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i>
                                            PDF
                                        </button><button class="btn btn-outline-success btn-sm w-100" onclick="exportarReporte('cuadre-caja-vendedor','excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i>
                                            Excel
                                        </button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-buildings"></i></span><div><h6 class="mb-1">Cuadre de caja por sucursal</h6><p class="mb-0">Consolidado de caja de todos los vendedores
                                            de cada sucursal.</p></div></div><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100" onclick="exportarReporte('cuadre-caja-sucursal','pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i>
                                            PDF
                                        </button><button class="btn btn-outline-success btn-sm w-100" onclick="exportarReporte('cuadre-caja-sucursal','excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i>
                                            Excel
                                        </button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-credit-card"></i></span><div><h6 class="mb-1">Recaudación por medio de pago</h6><p class="mb-0">Efectivo, tarjeta, transferencia,
                                            Yape, Plin y otros medios registrados.</p></div></div><details class="ed-proto-filters"><summary><i class="bi bi-sliders2 me-1"></i> Filtros específicos</summary><div class="ed-proto-fields"><div class="ed-filter-item"><label for="reporte_medio_pago">Medio de pago</label><select class="form-select form-select-sm" id="reporte_medio_pago">
<option value="">
                                                Todos los Medios de Pago
                                            </option>
<option value="efectivo">
                                                Efectivo
                                            </option>
<option value="tarjeta">
                                                Tarjeta / POS
                                            </option>
<option value="transferencia">
                                                Transferencia
                                            </option>
<option value="billetera">
                                                Yape / Plin
                                            </option>
</select></div></div></details><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100" onclick="exportarReporte('recaudacion-medio-pago','pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i>
                                            PDF
                                        </button><button class="btn btn-outline-success btn-sm w-100" onclick="exportarReporte('recaudacion-medio-pago','excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i>
                                            Excel
                                        </button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-people"></i></span><div><h6 class="mb-1">Clientes y cantidad de compras <span class="ed-soon">PRÓXIMAMENTE</span></h6><p class="mb-0">Resume cuántas compras realiza cada cliente en el período, cuántos boletos adquirió y el monto asociado.</p></div></div><div class="ed-report-buttons"><button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="Este reporte todavía no está conectado con Laravel"><i class="bi bi-lock me-1"></i> Pendiente de implementación</button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-receipt"></i></span><div><h6 class="mb-1">Comprobantes de venta</h6><p class="mb-0">Facturas, boletas y demás comprobantes
                                            emitidos durante el período seleccionado.</p></div></div><details class="ed-proto-filters"><summary><i class="bi bi-sliders2 me-1"></i> Filtros específicos</summary><div class="ed-proto-fields"><div class="ed-filter-item"><label for="reporte_tipo_comprobante">Tipo de comprobante</label><select class="form-select form-select-sm" id="reporte_tipo_comprobante">
<option value="">
                                                Todos los Comprobantes
                                            </option>
<option value="01">
                                                Factura
                                            </option>
<option value="03">
                                                Boleta
                                            </option>
</select></div></div></details><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100" onclick="exportarReporte('comprobantes-venta','pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i>
                                            PDF
                                        </button><button class="btn btn-outline-success btn-sm w-100" onclick="exportarReporte('comprobantes-venta','excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i>
                                            Excel
                                        </button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-arrow-counterclockwise"></i></span><div><h6 class="mb-1">Anulaciones y devoluciones</h6><p class="mb-0">Control de operaciones anuladas,
                                            importes devueltos, motivos y usuarios responsables.</p></div></div><details class="ed-proto-filters"><summary><i class="bi bi-sliders2 me-1"></i> Filtros específicos</summary><div class="ed-proto-fields"><div class="ed-filter-item"><label for="reporte_anulacion_servicio">Tipo de servicio</label><select class="form-select form-select-sm" id="reporte_anulacion_servicio">
<option value="">
                                                Todos los Servicios
                                            </option>
<option value="pasaje">
                                                Pasajes
                                            </option>
<option value="encomienda">
                                                Encomiendas
                                            </option>
<option value="sobreequipaje">
                                                Sobreequipaje
                                            </option>
</select></div></div></details><div class="ed-report-buttons"><button class="btn btn-outline-danger btn-sm w-100" onclick="exportarReporte('anulaciones-devoluciones','pdf')" type="button">
<i class="bi bi-file-earmark-pdf me-1"></i>
                                            PDF
                                        </button><button class="btn btn-outline-success btn-sm w-100" onclick="exportarReporte('anulaciones-devoluciones','excel')" type="button">
<i class="bi bi-file-earmark-excel me-1"></i>
                                            Excel
                                        </button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-ticket"></i></span><div><h6 class="mb-1">Descuentos y cupones utilizados <span class="ed-soon">PRÓXIMAMENTE</span></h6><p class="mb-0">Este reporte se habilitará cuando el módulo de cupones esté implementado y registre sus usos de forma confiable.</p></div></div><div class="ed-report-buttons"><button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="Este reporte todavía no está conectado con Laravel"><i class="bi bi-lock me-1"></i> Pendiente de implementación</button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-box-seam"></i></span><div><h6 class="mb-1">Seguimiento de encomiendas <span class="ed-soon">PRÓXIMAMENTE</span></h6><p class="mb-0">Consulta cada envío desde su recepción hasta la entrega al destinatario.</p></div></div><div class="ed-report-buttons"><button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="Este reporte todavía no está conectado con Laravel"><i class="bi bi-lock me-1"></i> Pendiente de implementación</button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-box-arrow-right"></i></span><div><h6 class="mb-1">Encomiendas pendientes de entrega <span class="ed-soon">PRÓXIMAMENTE</span></h6><p class="mb-0">Lista envíos que llegaron a destino pero aún no fueron retirados o entregados.</p></div></div><div class="ed-report-buttons"><button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="Este reporte todavía no está conectado con Laravel"><i class="bi bi-lock me-1"></i> Pendiente de implementación</button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-clock"></i></span><div><h6 class="mb-1">Puntualidad de salidas y llegadas <span class="ed-soon">PRÓXIMAMENTE</span></h6><p class="mb-0">Compara horarios programados y reales, con minutos de retraso por tramo.</p></div></div><div class="ed-report-buttons"><button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="Este reporte todavía no está conectado con Laravel"><i class="bi bi-lock me-1"></i> Pendiente de implementación</button></div></article></div><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-person-vcard"></i></span><div><h6 class="mb-1">Viajes por conductor <span class="ed-soon">PRÓXIMAMENTE</span></h6><p class="mb-0">Resume los viajes asignados y finalizados por conductor, junto con los boletos vendidos vinculados a sus viajes. No calcula puntualidad ni asistencia.</p></div></div><div class="ed-report-buttons"><button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="Este reporte todavía no está conectado con Laravel"><i class="bi bi-lock me-1"></i> Pendiente de implementación</button></div></article></div></div></div></div></section>
<section class="col-12 ed-report-section" data-ed-category="administracion-control"><div class="card border-0 shadow-sm rounded-4 ed-category-card"><div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0"><div class="d-flex align-items-center gap-2"><div class="ed-group-icon"><i class="bi bi-shield-check"></i></div><div><h5 class="fw-bold mb-1">6. Administración y auditoría</h5><p class="small text-muted mb-0">Seguimiento de acciones del sistema y trazabilidad de usuarios.</p></div></div></div><div class="card-body p-4"><div class="row g-3"><div class="col-12 col-md-6 col-xxl-4 ed-report-item"><article class="report-card ed-report-card ed-proto-card"><div class="ed-report-heading"><span class="ed-report-symbol"><i class="bi bi-shield-check"></i></span><div><h6 class="mb-1">Auditoría de operaciones y usuarios <span class="ed-soon">PRÓXIMAMENTE</span></h6><p class="mb-0">Registra quién hizo cada cambio, cuándo, sobre qué dato y con qué resultado.</p></div></div><div class="ed-report-buttons"><button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled title="Este reporte todavía no está conectado con Laravel"><i class="bi bi-lock me-1"></i> Pendiente de implementación</button></div></article></div></div></div></div></section>
        </div>
    </div>
    {{-- =============================================================
        ESTILOS
    ============================================================== --}}
    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <style>
            .ed-reportes{--ed-primary:#625cff;--ed-border:#e6ebf2;--ed-muted:#738096;--ed-shadow:0 3px 12px rgba(30,45,75,.055);color:#182230;font-size:14px}
            .ed-reportes .ed-category-card,.ed-reportes .ed-category-nav,.ed-reportes .ed-stat{background:#fff;border:1px solid #edf0f5!important;border-radius:16px!important;box-shadow:var(--ed-shadow)!important}
            .ed-reportes .ed-category-card{overflow:hidden}
            .ed-reportes .ed-category-card>.card-header{padding:20px 20px 5px!important}
            .ed-reportes .ed-category-card>.card-body{padding:16px 20px 20px!important}
            .ed-reportes .ed-category-card h5{font-size:15px;font-weight:800;letter-spacing:-.3px}
            .ed-reportes .ed-category-card>.card-header .badge{border:0!important;background:#f0f3f7!important;color:#6f7b8f!important;padding:7px 10px;border-radius:8px;font-size:10px}
            .ed-reportes .ed-category-card .icon-box{border-radius:12px!important;width:38px!important;height:38px!important;display:grid!important;place-items:center}
            .ed-reportes .bg-primary-subtle{background:#e8e8ff!important}.ed-reportes .text-primary{color:#625cff!important}
            .ed-reportes .report-card{padding:17px;border:1px solid var(--ed-border);border-radius:13px;background:linear-gradient(160deg,#fff,#fcfcfe);height:100%;display:flex;flex-direction:column;justify-content:space-between;gap:12px;transition:border-color .15s,box-shadow .15s,transform .15s}
            .ed-reportes .report-card:hover{border-color:#d8d8ff;box-shadow:0 8px 20px rgba(55,62,109,.07);transform:translateY(-1px)}
            .ed-reportes .report-card h6{font-size:13px;font-weight:800!important;line-height:1.4;color:#182230!important;margin-bottom:7px!important}
            .ed-reportes .report-card p{font-size:11px;color:var(--ed-muted)!important;line-height:1.55}
            .ed-reportes .report-card .form-select,.ed-reportes .report-card .form-control{background-color:#fff!important;border:1px solid var(--ed-border)!important;border-radius:8px!important;min-height:35px;font-size:12px;box-shadow:none!important}
            .ed-reportes .report-card .form-select:focus,.ed-reportes .report-card .form-control:focus{border-color:var(--ed-primary)!important;box-shadow:0 0 0 3px #625cff16!important}
            .ed-reportes .report-card .form-label{font-size:11px;color:#72809a}
            .ed-reportes .report-card .form-text{font-size:10px;color:#8a97aa}
            .ed-reportes .report-card button{font-weight:700;font-size:11px;min-height:35px;border-radius:8px}
            .ed-reportes .report-card .btn-outline-danger{color:#ff3864;border-color:#ff3864}.ed-reportes .report-card .btn-outline-danger:hover{background:#ff3864;color:white}
            .ed-reportes .report-card .btn-outline-success{color:#00a85a;border-color:#00a85a}.ed-reportes .report-card .btn-outline-success:hover{background:#00a85a;color:white}
            .ed-reportes #filterForm .btn-primary{background:var(--ed-primary);border-color:var(--ed-primary);min-height:39px}
            .ed-reportes #filterForm .btn-primary:hover{background:#4e49e8}
            .ed-reportes #filterForm .btn-check:checked+.btn-outline-custom{background:var(--ed-primary);color:#fff;box-shadow:0 3px 7px #625cff30}
            .ed-reportes #filterForm .btn-outline-custom{color:var(--ed-primary);border:1px solid #c9c7ff!important;white-space:normal;font-size:11px;padding:9px 7px}
            .ed-reportes #filterForm .btn-check:checked+.btn-outline-custom{border-color:var(--ed-primary)!important}
            .ed-reportes #filterForm .btn-group{background:#fff!important;gap:0;padding:0!important}
            .ed-reportes #filterForm .form-label{font-size:11px;letter-spacing:.5px}
            .ed-reportes #filterForm .form-control,.ed-reportes #filterForm .input-group-text{min-height:39px;font-size:12px}
            .ed-reportes .ed-stat{padding:15px 17px;display:flex;gap:12px;align-items:center;min-height:92px}
            .ed-reportes .ed-stat-icon{display:grid;place-items:center;flex:0 0 38px;height:38px;border-radius:11px;font-size:18px}
            .ed-reportes .ed-stat-icon.purple{color:#625cff;background:#e8e8ff}.ed-reportes .ed-stat-icon.green{color:#00a85a;background:#e1f8ec}.ed-reportes .ed-stat-icon.blue{color:#2670ff;background:#e4efff}.ed-reportes .ed-stat-icon.amber{color:#b77e00;background:#fff2d2}
            .ed-reportes .ed-stat small,.ed-reportes .ed-stat span:not(.ed-stat-icon){display:block;color:#738096;font-size:10px;font-weight:650}
            .ed-reportes .ed-stat strong{display:block;font-size:22px;line-height:1.25;font-weight:800}
            .ed-reportes .ed-toolbar h5{font-size:17px}.ed-reportes .ed-search{position:relative;width:min(330px,100%)}
            .ed-reportes .ed-search i{position:absolute;left:13px;top:11px;color:#91a0b4}.ed-reportes .ed-search input{border-radius:10px;border:1px solid var(--ed-border);padding:10px 12px 10px 38px;font-size:12px}
            .ed-reportes .ed-search input:focus{border-color:var(--ed-primary);box-shadow:0 0 0 3px #625cff16}
            .ed-reportes .ed-category-nav{padding:15px 16px}.ed-reportes .ed-category-nav strong{font-size:12px}.ed-reportes .ed-category-pills{display:flex;gap:7px;flex-wrap:wrap}
            .ed-reportes .ed-pill{border:1px solid var(--ed-border);border-radius:9px;background:#fff;color:#526078;padding:9px 12px;font-size:11px;font-weight:750;display:inline-flex;align-items:center;gap:8px}
            .ed-reportes .ed-pill:hover{border-color:#c9c7ff;color:#625cff}.ed-reportes .ed-pill.active{background:#625cff;border-color:#625cff;color:#fff;box-shadow:0 3px 8px #625cff25}
            .ed-reportes .ed-empty{padding:25px;text-align:center;color:#738096;background:#fff;border:1px dashed var(--ed-border);border-radius:12px}
            .ed-reportes .ed-person-search{border:1px solid #e7e5ff!important}
            .ed-reportes .ed-person-search .card-body{background:linear-gradient(130deg,#fff 72%,#f8f7ff)}
            .ed-reportes .ed-person-icon{flex:0 0 42px;width:42px;height:42px;display:grid;place-items:center;border-radius:12px;color:#625cff;background:#e8e8ff;font-size:20px}
            .ed-reportes .ed-person-search .form-control,.ed-reportes .ed-person-search .input-group-text{border-color:#e6ebf2;min-height:40px;font-size:13px}
            .ed-reportes .ed-person-search #btnBuscarPersonaGlobal{background:#625cff;border-color:#625cff;min-height:40px}
            .ed-reportes .ed-person-search #btnBuscarPersonaGlobal:hover{background:#4e49e8}
            .ed-reportes .ed-person-tag{font-size:11px;color:#635ed4;border-radius:8px;background:#f0efff;padding:5px 9px;display:inline-flex;gap:6px;align-items:center}
            .ed-reportes .ed-linked-filter{font-size:11px;color:#66748b;background:#f7f8fc;border:1px dashed #e2e6f1;border-radius:8px;padding:9px 10px}
            .ed-reportes [hidden]{display:none!important}
            @media(max-width:767px){.ed-reportes .ed-category-card>.card-body{padding:14px!important}.ed-reportes .ed-category-card>.card-header{padding:16px 14px 5px!important}.ed-reportes .ed-stat{padding:11px;gap:8px}.ed-reportes .ed-stat strong{font-size:19px}.ed-reportes .ed-stat-icon{flex-basis:32px;height:32px}.ed-reportes .ed-search{width:100%}.ed-reportes #filterForm .btn-group{flex-wrap:wrap}.ed-reportes #filterForm .btn-group label{flex:1 0 30%}}

/* Adaptación visual del prototipo EDIMSA, manteniendo las rutas Laravel */
.ed-reportes .ed-category-card>.card-header{padding-bottom:15px!important}
.ed-reportes .ed-group-icon{display:grid;place-items:center;flex:0 0 40px;height:40px;border-radius:12px;background:#e8e8ff;color:#625cff;font-size:19px}
.ed-reportes .ed-proto-card{min-height:175px;gap:13px;padding:17px!important;background:linear-gradient(160deg,#fff,#fcfcfe)}
.ed-reportes .ed-report-heading{display:flex;gap:11px;align-items:flex-start}
.ed-reportes .ed-report-symbol{display:grid;place-items:center;flex:0 0 35px;height:35px;border-radius:10px;background:#e8e8ff;color:#625cff;font-size:17px}
.ed-reportes .ed-report-heading>div{min-width:0}
.ed-reportes .ed-report-heading h6{font-size:13px!important;margin:1px 0 5px!important}
.ed-reportes .ed-report-heading p{min-height:34px;line-height:1.5!important;font-size:11px!important}
.ed-reportes .ed-report-buttons{display:flex;gap:8px;margin-top:auto}
.ed-reportes .ed-report-buttons button{flex:1;min-width:0}
.ed-reportes .ed-soon{font-size:9px;background:#fff1d3;color:#946600;border-radius:6px;padding:3px 5px;margin-left:4px;white-space:nowrap}
.ed-reportes .ed-proto-filters{border:1px solid #e6ebf2;border-radius:10px;padding:0 10px;background:#f8f9fd}
.ed-reportes .ed-proto-filters summary{cursor:pointer;list-style:none;color:#625cff;padding:10px 1px;font-size:11px;font-weight:800}
.ed-reportes .ed-proto-filters summary::-webkit-details-marker{display:none}
.ed-reportes .ed-proto-filters summary:after{content:'+';float:right}
.ed-reportes .ed-proto-filters[open] summary:after{content:'−'}
.ed-reportes .ed-proto-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;padding-bottom:12px}
.ed-reportes .ed-filter-item{min-width:0}
.ed-reportes .ed-filter-item label{display:block;font-size:10px;color:#738096;margin-bottom:5px}
.ed-reportes .ed-filter-item select{width:100%}
.ed-reportes .ed-category-pills{overflow-x:auto;flex-wrap:nowrap;padding-bottom:6px}
.ed-reportes .ed-person-tag{font-weight:650}
@media(max-width:650px){.ed-reportes .ed-proto-fields{grid-template-columns:1fr}}

        </style>
    @endpush


    {{-- =============================================================
        JAVASCRIPT
    ============================================================== --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                updateDateRange();
                // Navegación y búsqueda únicamente visuales sobre los reportes existentes.
                const buscador = document.getElementById('edBuscarReporte');
                const botones = document.querySelectorAll('#edCategoryPills [data-category]');
                const secciones = document.querySelectorAll('.ed-report-section');
                const tarjetas = document.querySelectorAll('.ed-report-section .report-card');
                const totalReportes = document.getElementById('edTotalReportes');
                if (totalReportes) totalReportes.textContent = String(tarjetas.length);
                let categoriaActiva = 'all';
                function filtrarCatalogo() {
                    const termino = (buscador?.value || '').trim().toLocaleLowerCase('es');
                    let visibles = 0;
                    secciones.forEach(seccion => {
                        const categoriaVisible = categoriaActiva === 'all' || seccion.dataset.edCategory === categoriaActiva;
                        let cantidad = 0;
                        seccion.querySelectorAll('.report-card').forEach(tarjeta => {
                            const coincide = tarjeta.textContent.toLocaleLowerCase('es').includes(termino);
                            const mostrar = categoriaVisible && coincide;
                            tarjeta.closest('[class*="col-"]')?.classList.toggle('d-none', !mostrar);
                            if (mostrar) { cantidad++; visibles++; }
                        });
                        seccion.classList.toggle('d-none', cantidad === 0);
                    });
                    const sinResultados = document.getElementById('edSinResultados');
                    if (sinResultados) sinResultados.hidden = visibles !== 0;
                }
                botones.forEach(boton => boton.addEventListener('click', () => {
                    categoriaActiva = boton.dataset.category;
                    botones.forEach(item => item.classList.toggle('active', item === boton));
                    filtrarCatalogo();
                }));
                buscador?.addEventListener('input', filtrarCatalogo);

            });


            /*
            |--------------------------------------------------------------------------
            | FECHAS
            |--------------------------------------------------------------------------
            */

            function formatDate(date) {

                const d = new Date(date);

                let month = '' + (d.getMonth() + 1);
                let day = '' + d.getDate();

                const year = d.getFullYear();

                if (month.length < 2) {
                    month = '0' + month;
                }

                if (day.length < 2) {
                    day = '0' + day;
                }

                return [year, month, day].join('-');
            }


            function updateDateRange() {

                const selectedPeriod =
                    document.querySelector('input[name="period"]:checked')?.value || 'month';

                const dateFromInput =
                    document.getElementById('date_from');

                const dateToInput =
                    document.getElementById('date_to');

                const customContainer =
                    document.getElementById('customDateInputs');


                const now = new Date();

                let fromDate;
                let toDate;


                if (selectedPeriod === 'today') {

                    fromDate = new Date(now);
                    toDate = new Date(now);

                } else if (selectedPeriod === 'week') {

                    const dayOfWeek = now.getDay();

                    const distanceToMonday =
                        dayOfWeek === 0 ? 6 : dayOfWeek - 1;

                    fromDate = new Date(now);

                    fromDate.setDate(
                        now.getDate() - distanceToMonday
                    );

                    toDate = new Date(now);

                } else if (selectedPeriod === 'month') {

                    fromDate =
                        new Date(
                            now.getFullYear(),
                            now.getMonth(),
                            1
                        );

                    toDate =
                        new Date(
                            now.getFullYear(),
                            now.getMonth() + 1,
                            0
                        );

                } else if (selectedPeriod === 'year') {

                    fromDate =
                        new Date(
                            now.getFullYear(),
                            0,
                            1
                        );

                    toDate =
                        new Date(
                            now.getFullYear(),
                            11,
                            31
                        );

                }


                if (selectedPeriod === 'custom') {

                    dateFromInput.removeAttribute('readonly');
                    dateToInput.removeAttribute('readonly');

                    customContainer.style.opacity = '1';

                } else {

                    dateFromInput.value =
                        formatDate(fromDate);

                    dateToInput.value =
                        formatDate(toDate);

                    dateFromInput.setAttribute(
                        'readonly',
                        'true'
                    );

                    dateToInput.setAttribute(
                        'readonly',
                        'true'
                    );

                    customContainer.style.opacity = '0.85';

                }

            }


            /*
            |--------------------------------------------------------------------------
            | FILTROS
            |--------------------------------------------------------------------------
            */

            function getGlobalFilters() {

                const period =
                    document.querySelector(
                        'input[name="period"]:checked'
                    )?.value || 'month';

                const dateFrom =
                    document.getElementById('date_from')?.value || '';

                const dateTo =
                    document.getElementById('date_to')?.value || '';


                return {
                    period: period,
                    dateFrom: dateFrom,
                    dateTo: dateTo
                };

            }


            function applyGlobalFilters() {

                const filters =
                    getGlobalFilters();

                console.log(
                    'Filtros globales:',
                    filters
                );

                alert(
                    `Filtro global aplicado:\n\n` +
                    `Desde: ${filters.dateFrom}\n` +
                    `Hasta: ${filters.dateTo}`
                );

            }

            /* ===============================================================
             * FILTRO COMPARTIDO DE PERSONAS (PASAJES, ENCOMIENDAS Y SOBREEQUIPAJES)
             * No se agrega a Caja, Ventas generales ni otros reportes.
             * =============================================================== */
            let solicitudPersonaGlobal = null;
            let versionBusquedaPersonaGlobal = 0;
            let dniGlobalConfirmado = '';

            function reiniciarBusquedaPersonaGlobal() {
                versionBusquedaPersonaGlobal++;
                dniGlobalConfirmado = '';

                if (solicitudPersonaGlobal) {
                    solicitudPersonaGlobal.abort();
                    solicitudPersonaGlobal = null;
                }

                const dni = (document.getElementById('reporte_persona_dni')?.value || '').trim();
                const nombre = document.getElementById('reporte_persona_nombre');
                nombre.value = '';
                nombre.placeholder = dni ? 'Pulsa Buscar para confirmar el nombre' : 'Todas las personas';
                $('#btnBuscarPersonaGlobal').prop('disabled', false).html('<i class="bi bi-search me-1"></i> Buscar');
            }

            function limpiarBusquedaPersonaGlobal() {
                document.getElementById('reporte_persona_dni').value = '';
                reiniciarBusquedaPersonaGlobal();
                document.getElementById('reporte_persona_dni').focus();
            }

            function buscarPersonaGlobal() {
                const documento = (document.getElementById('reporte_persona_dni').value || '').trim();
                reiniciarBusquedaPersonaGlobal();

                if (!/^[0-9]{8}$/.test(documento)) {
                    Swal.fire('Aviso', 'Escribe un DNI de exactamente 8 dígitos.', 'warning');
                    return;
                }

                const versionActual = versionBusquedaPersonaGlobal;
                $('#btnBuscarPersonaGlobal').prop('disabled', true).text('Buscando…');

                solicitudPersonaGlobal = $.getJSON(@json(route('buscar.buscar')), { documento })
                    .done(function(data) {
                        if (versionActual !== versionBusquedaPersonaGlobal ||
                            document.getElementById('reporte_persona_dni').value.trim() !== documento) return;

                        if (!data || data.error) {
                            Swal.fire('Aviso', data?.error || 'No se encontró el DNI.', 'warning');
                            return;
                        }

                        const nombreCompleto = String(data.razon_social || [
                            data.nombres,
                            data.apellido_paterno,
                            data.apellido_materno
                        ].filter(Boolean).join(' ')).trim();

                        if (!nombreCompleto) {
                            Swal.fire('Aviso', 'La búsqueda no devolvió el nombre de la persona.', 'warning');
                            return;
                        }

                        document.getElementById('reporte_persona_nombre').value = nombreCompleto;
                        dniGlobalConfirmado = documento;
                    })
                    .fail(function(_xhr, estado) {
                        if (estado === 'abort' || versionActual !== versionBusquedaPersonaGlobal) return;
                        Swal.fire('Error', 'No se pudo buscar el DNI. Intenta nuevamente.', 'error');
                    })
                    .always(function() {
                        if (versionActual !== versionBusquedaPersonaGlobal) return;
                        solicitudPersonaGlobal = null;
                        $('#btnBuscarPersonaGlobal').prop('disabled', false)
                            .html('<i class="bi bi-search me-1"></i> Buscar');
                    });
            }

            // Devuelve el filtro válido para los tres historiales; null si existe un error.
            function validarFiltroHistorialPersonal() {
                const dni = (document.getElementById('reporte_persona_dni')?.value || '').trim();
                const filters = getGlobalFilters();

                if (dni && !/^[0-9]{8}$/.test(dni)) {
                    Swal.fire('Aviso', 'El DNI debe tener 8 dígitos o quedar vacío.', 'warning');
                    return null;
                }
                if (dni && dniGlobalConfirmado !== dni) {
                    Swal.fire('Aviso', 'Pulsa Buscar y confirma el nombre antes de exportar.', 'warning');
                    return null;
                }
                if (filters.period === 'custom' && (!filters.dateFrom || !filters.dateTo)) {
                    Swal.fire('Aviso', 'Selecciona la fecha inicial y la fecha final.', 'warning');
                    return null;
                }
                if (filters.dateFrom && filters.dateTo && filters.dateFrom > filters.dateTo) {
                    Swal.fire('Aviso', 'La fecha final debe ser igual o posterior a la inicial.', 'warning');
                    return null;
                }

                return { dni, filters };
            }

            function descargarHistorialPersonal(formato, rutas, extra = {}) {
                if (!Object.prototype.hasOwnProperty.call(rutas, formato)) return;
                const filtro = validarFiltroHistorialPersonal();
                if (!filtro) return;

                const url = new URL(rutas[formato], window.location.origin);
                url.searchParams.set('period', filtro.filters.period);
                if (filtro.filters.dateFrom) url.searchParams.set('date_from', filtro.filters.dateFrom);
                if (filtro.filters.dateTo) url.searchParams.set('date_to', filtro.filters.dateTo);
                if (filtro.dni) url.searchParams.set('dni', filtro.dni);
                Object.entries(extra).forEach(([clave, valor]) => url.searchParams.set(clave, valor));

                window.open(url.toString(), '_blank', 'noopener,noreferrer');
            }

            function exportarVentaPasajes(formato) {
                descargarHistorialPersonal(formato, {
                    pdf: @json(route('reportes.historial.pasajero.pdf')),
                    excel: @json(route('reportes.historial.pasajero.excel')),
                }, {
                    pasajes_sucursal_id: document.getElementById('pasajes_sucursal_id')?.value || '',
                    pasajes_usuario_id: document.getElementById('pasajes_usuario_id')?.value || '',
                });
            }

            function exportarVentaEncomiendas(formato) {
                descargarHistorialPersonal(formato, {
                    pdf: @json(route('reportes.historial.encomiendas.pdf')),
                    excel: @json(route('reportes.historial.encomiendas.excel')),
                }, {
                    tipo_persona: document.getElementById('reporte_encomiendas_tipo_persona')?.value || 'ambos'
                });
            }

            function exportarVentaSobreequipaje(formato) {
                descargarHistorialPersonal(formato, {
                    pdf: @json(route('reportes.historial.sobreequipaje.pdf')),
                    excel: @json(route('reportes.historial.sobreequipaje.excel')),
                });
            }


            /*
            |--------------------------------------------------------------------------
            | EXPORTACIÓN GENERAL
            |--------------------------------------------------------------------------
            */

            function exportarReporte(tipoReporte, formato) {

                const filters =
                    getGlobalFilters();


                const rutas = {

                    'venta-pasajes': {
                        pdf: "{{ route('reportes.historial.pasajero.pdf') }}",
                        excel: "{{ route('reportes.historial.pasajero.excel') }}"
                    },

                    'venta-encomiendas': {
                        pdf: "{{ route('reportes.historial.encomiendas.pdf') }}",
                        excel: "{{ route('reportes.historial.encomiendas.excel') }}"
                    },

                    'venta-sobreequipaje': {
                        pdf: "{{ route('reportes.historial.sobreequipaje.pdf') }}",
                        excel: "{{ route('reportes.historial.sobreequipaje.excel') }}"
                    },

                    'ventas-sucursal': {
                        pdf: "{{ route('reportes.ventas.sucursal.pdf') }}",
                        excel: "{{ route('reportes.ventas.sucursal.pdf') }}"
                    },

                    'salidas-liquidacion': {
                        pdf: "{{ route('reportes.historial.pasajero.pdf') }}",
                        excel: "{{ route('reportes.historial.pasajero.pdf') }}"
                    },

                    'cuadre-caja-vendedor': {
                        pdf: "{{ route('reportes.caja.vendedor.pdf') }}",
                        excel: "{{ route('reportes.caja.vendedor.pdf') }}"
                    },

                    'cuadre-caja-sucursal': {
                        pdf: "{{ route('reportes.caja.sucursal.pdf') }}",
                        excel: "{{ route('reportes.caja.sucursal.pdf') }}"
                    },

                    'recaudacion-medio-pago': {
                        pdf: "{{ route('reportes.caja.medio_pago.pdf') }}",
                        excel: "{{ route('reportes.caja.medio_pago.pdf') }}"
                    },

                    'anulaciones-devoluciones': {
                        pdf: "{{ route('reportes.historial.pasajero.pdf') }}",
                        excel: "{{ route('reportes.historial.pasajero.pdf') }}"
                    },

                    'comprobantes-venta': {
                        pdf: "{{ route('reportes.historial.pasajero.pdf') }}",
                        excel: "{{ route('reportes.historial.pasajero.pdf') }}"
                    }

                };


                if (
                    !rutas[tipoReporte] ||
                    !rutas[tipoReporte][formato]
                ) {

                    alert(
                        `El reporte "${tipoReporte}" todavía no tiene una ruta configurada.`
                    );

                    return;

                }


                const params =
                    new URLSearchParams({

                        periodo: filters.period,

                        desde: filters.dateFrom,

                        hasta: filters.dateTo

                    });


                /*
                 * Filtros específicos
                 */

                if (tipoReporte === 'venta-sobreequipaje') {

                    const servicio =
                        document.getElementById(
                            'reporte_sobreequipaje_servicio'
                        )?.value || '';

                    if (servicio) {
                        params.append(
                            'servicio',
                            servicio
                        );
                    }

                }


                if (tipoReporte === 'salidas-liquidacion') {

                    const estado =
                        document.getElementById(
                            'reporte_salida_estado'
                        )?.value || '';

                    const ruta =
                        document.getElementById(
                            'reporte_salida_ruta'
                        )?.value || '';

                    if (estado) {
                        params.append(
                            'estado',
                            estado
                        );
                    }

                    if (ruta) {
                        params.append(
                            'ruta_id',
                            ruta
                        );
                    }

                }


                if (tipoReporte === 'recaudacion-medio-pago') {

                    const medio =
                        document.getElementById(
                            'reporte_medio_pago'
                        )?.value || '';

                    if (medio) {
                        params.append(
                            'medio_pago',
                            medio
                        );
                    }

                }


                if (tipoReporte === 'anulaciones-devoluciones') {

                    const servicio =
                        document.getElementById(
                            'reporte_anulacion_servicio'
                        )?.value || '';

                    if (servicio) {
                        params.append(
                            'tipo_servicio',
                            servicio
                        );
                    }

                }


                if (tipoReporte === 'comprobantes-venta') {

                    const tipo =
                        document.getElementById(
                            'reporte_tipo_comprobante'
                        )?.value || '';

                    if (tipo) {
                        params.append(
                            'tipo_comprobante',
                            tipo
                        );
                    }

                }


                window.open(
                    `${rutas[tipoReporte][formato]}?${params.toString()}`,
                    '_blank'
                );

            }


            /*
            |--------------------------------------------------------------------------
            | VENTAS GENERAL
            |--------------------------------------------------------------------------
            */

            function exportarVentasGeneral(formato) {
                const filters = getGlobalFilters();
                const params = new URLSearchParams({
                    periodo: filters.period,
                    desde: filters.dateFrom,
                    hasta: filters.dateTo
                });
                const campos = {
                    sucursal_id: 'reporte_general_sucursal',
                    usuario_id: 'reporte_general_usuario',
                    tipo_servicio: 'reporte_general_servicio',
                    estado: 'reporte_general_estado',
                    metodo_pago_id: 'reporte_general_metodo_pago'
                };
                for (const [parametro, id] of Object.entries(campos)) {
                    const valor = document.getElementById(id)?.value;
                    if (valor) params.set(parametro, valor);
                }
                const url = formato === 'pdf'
                    ? "{{ route('reportes.ventas.general.pdf') }}"
                    : "{{ route('reportes.ventas.general.excel') }}";
                window.open(`${url}?${params.toString()}`, '_blank');
            }

            /*
            |--------------------------------------------------------------------------
            | VENTAS POR VENDEDOR
            |--------------------------------------------------------------------------
            */

            function exportarVentasUsuario(formato) {

                const usuarioId =
                    document.getElementById(
                        'reporte_vendedor_id'
                    )?.value || '';


                const filters =
                    getGlobalFilters();


                const url =
                    formato === 'pdf' ?
                    "{{ route('reportes.ventas.usuario.pdf') }}" :
                    "{{ route('reportes.ventas.usuario.excel') }}";


                const params =
                    new URLSearchParams({

                        usuario_id: usuarioId,

                        periodo: filters.period,

                        desde: filters.dateFrom,

                        hasta: filters.dateTo

                    });


                window.open(
                    `${url}?${params.toString()}`,
                    '_blank'
                );

            }


            /*
            |--------------------------------------------------------------------------
            | VENTAS POR RUTA
            |--------------------------------------------------------------------------
            */

            function exportarVentasRuta(formato) {

                const rutaId =
                    document.getElementById(
                        'reporte_ruta_id'
                    )?.value || '';


                const filters =
                    getGlobalFilters();


                const url =
                    formato === 'pdf' ?
                    "{{ route('reportes.ventas.ruta.pdf') }}" :
                    "{{ route('reportes.ventas.ruta.excel') }}";


                const params =
                    new URLSearchParams({

                        ruta_id: rutaId,

                        periodo: filters.period,

                        desde: filters.dateFrom,

                        hasta: filters.dateTo

                    });


                window.open(
                    `${url}?${params.toString()}`,
                    '_blank'
                );

            }
        </script>
    @endpush
@endsection
