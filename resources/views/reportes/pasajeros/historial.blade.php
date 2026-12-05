<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Reporte de Venta de Pasajes</title>
    <style>
        @page {
            margin: 22px 20px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 8px;
            color: #1f2937;
        }

        h1 {
            font-size: 16px;
            text-align: center;
            color: #1e3a8a;
            margin: 0 0 8px;
        }

        .meta {
            margin-bottom: 12px;
            text-align: center;
            font-size: 8px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            table-layout: fixed;
        }

        th {
            color: #fff;
            background: #334155;
            font-size: 7px;
            padding: 5px 3px;
            overflow-wrap: anywhere;
        }

        td {
            border-bottom: 1px solid #e2e8f0;
            font-size: 7px;
            padding: 4px 3px;
            overflow-wrap: anywhere;
        }

        tr:nth-child(even) td {
            background: #f8fafc;
        }

        .money {
            text-align: right;
            white-space: nowrap;
        }

        tfoot td {
            font-weight: bold;
            background: #dbeafe;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>
    <h1>REPORTE DE VENTA DE PASAJES</h1>
    <div class="meta">
        Período: {{ $desde->format('d/m/Y') }} al {{ $hasta->format('d/m/Y') }}
        | Pasajero: {{ $dni ?: 'TODOS' }} | Boletos: {{ $cantidadPasajes }}
    </div>
    <table>
        <thead>
            <tr>
                <th>Fecha emisión</th>
                <th>Comprobante</th>
                <th>Serie</th>
                <th>Número</th>
                <th>Pasajero</th>
                <th>Documento</th>
                <th>Origen</th>
                <th>Destino</th>
                <th>Fecha viaje</th>
                <th>Hora</th>
                <th>Asiento</th>
                <th>Servicio / vehículo</th>
                <th>Precio</th>
                <th>Medio pago</th>
                <th>Vendedor</th>
                <th>Sucursal</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($filas as $fila)
                <tr>
                    <td>{{ $fila['fecha'] ?? '-' }}</td>
                    <td>{{ $fila['comprobante'] ?? '-' }}</td>
                    <td>{{ $fila['serie'] ?? '-' }}</td>
                    <td>{{ $fila['numero'] ?? '-' }}</td>
                    <td>{{ $fila['pasajero'] ?? '-' }}</td>
                    <td>{{ $fila['documento'] ?? '-' }}</td>
                    <td>{{ $fila['origen'] ?? '-' }}</td>
                    <td>{{ $fila['destino'] ?? '-' }}</td>
                    <td>{{ $fila['fecha_viaje'] ?? '-' }}</td>
                    <td>{{ $fila['hora_salida'] ?? '-' }}</td>
                    <td>{{ $fila['asiento'] ?? '-' }}</td>
                    <td>{{ $fila['vehiculo'] ?? '-' }}</td>
                    <td class="money">{{ number_format($fila['precio'] ?? 0, 2) }}</td>
                    <td>{{ $fila['medio_pago'] ?? '-' }}</td>
                    <td>{{ $fila['vendedor'] ?? '-' }}</td>
                    <td>{{ $fila['sucursal'] ?? '-' }}</td>
                    <td>{{ $fila['estado'] ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="18" style="text-align:center">No se encontraron pasajes en el período seleccionado.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="13" style="text-align:right">TOTAL IMPORTE REGISTRADO</td>
                <td class="money">{{ number_format($totalImporte ?? 0, 2) }}</td>
                <td colspan="4"></td>
            </tr>
        </tfoot>
    </table>
</body>

</html>
