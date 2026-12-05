<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class VentaPasajesExport extends DefaultValueBinder implements FromArray, WithCustomValueBinder, WithEvents, WithTitle
{
    private array $filas;
    private int $totalRow;
    private int $lastDataRow;

    public function __construct(array $data)
    {
        $this->filas = [
            ['REPORTE DE VENTA DE PASAJES'],
            ['Período: ' . $data['desde']->format('d/m/Y') . ' al ' . $data['hasta']->format('d/m/Y') . ' | DNI: ' . ($data['dni'] ?: 'TODOS')],
            ['Fecha emisión', 'N.º boleto', 'Comprobante', 'Serie', 'Número', 'Pasajero', 'Documento', 'Origen', 'Destino', 'Fecha de viaje', 'Hora salida', 'Asiento', 'Servicio / vehículo', 'Precio (S/)', 'Medio pago', 'Vendedor', 'Sucursal', 'Estado'],
        ];
        foreach ($data['filas'] as $fila) {
            $this->filas[] = [
                (string) ($fila['fecha'] ?? ''), (string) ($fila['boleto'] ?? ''), (string) ($fila['comprobante'] ?? ''),
                (string) ($fila['serie'] ?? ''), (string) ($fila['numero'] ?? ''), (string) ($fila['pasajero'] ?? ''),
                (string) ($fila['documento'] ?? ''), (string) ($fila['origen'] ?? ''), (string) ($fila['destino'] ?? ''),
                (string) ($fila['fecha_viaje'] ?? ''), (string) ($fila['hora_salida'] ?? ''), (string) ($fila['asiento'] ?? ''),
                (string) ($fila['vehiculo'] ?? ''), (float) ($fila['precio'] ?? 0), (string) ($fila['medio_pago'] ?? ''),
                (string) ($fila['vendedor'] ?? ''), (string) ($fila['sucursal'] ?? ''), (string) ($fila['estado'] ?? ''),
            ];
        }
        $this->lastDataRow = count($this->filas);
        $this->filas[] = ['TOTAL', null, null, null, null, null, null, null, null, null, null, null, null,
            (float) ($data['totalImporte'] ?? 0), null, null, null, null];
        $this->totalRow = count($this->filas);
    }

    public function array(): array { return $this->filas; }
    public function title(): string { return 'Venta de pasajes'; }

    public function bindValue(Cell $cell, $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }
        return parent::bindValue($cell, $value);
    }

    public function registerEvents(): array { return [AfterSheet::class => [$this, 'formatear']]; }

    public function formatear(AfterSheet $event): void
    {
        $sheet = $event->sheet->getDelegate();
        $last = $this->totalRow;
        $sheet->mergeCells('A1:R1');
        $sheet->mergeCells('A2:R2');
        $sheet->mergeCells("A{$last}:M{$last}");
        $sheet->getStyle('A1:R1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getStyle('A3:R3')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '334155']],
            'alignment' => ['wrapText' => true, 'horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getStyle("A{$last}:R{$last}")->applyFromArray([
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],
        ]);
        $sheet->getStyle("N4:N{$last}")->getNumberFormat()->setFormatCode('#,##0.00');
        foreach (['A'=>20,'B'=>20,'C'=>22,'D'=>14,'E'=>14,'F'=>34,'G'=>18,'H'=>23,'I'=>23,
                  'J'=>20,'K'=>17,'L'=>12,'M'=>28,'N'=>16,'O'=>30,'P'=>32,'Q'=>25,'R'=>16] as $col=>$width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getRowDimension(3)->setRowHeight(30);
        if ($this->lastDataRow > 3) {
            $sheet->setAutoFilter("A3:R{$this->lastDataRow}");
        }
        $sheet->freezePane('A4');
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)->setPaperSize(PageSetup::PAPERSIZE_A3)->setFitToWidth(1)->setFitToHeight(0);
    }
}
