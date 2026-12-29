<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class JadwalKehadiranExport extends DefaultValueBinder implements
    FromArray,
    WithTitle,
    WithCustomValueBinder,
    ShouldAutoSize,
    WithEvents
{
    private $employees;
    private $existingSchedules;
    private $existingRequests;
    private $period;
    private $daysInMonth;

    public function __construct(
        Collection $employees,
        Collection $existingSchedules,
        Collection $existingRequests,
        string $period,
        int $daysInMonth
    ) {
        $this->employees         = $employees;
        $this->existingSchedules = $existingSchedules;
        $this->existingRequests  = $existingRequests;
        $this->period            = $period;
        $this->daysInMonth       = $daysInMonth;
    }

    public function title(): string
    {
        return 'Worksheet';
    }

    public function bindValue(Cell $cell, $value)
    {
        // Paksa kolom NIK (B) dan kode shift agar tidak kehilangan leading zero
        $col = $cell->getColumn();
        if ($col === 'B' && $cell->getRow() > 1) {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function array(): array
    {
        $rows = [];

        $header = ['Nama', 'Nik'];
        for ($d = 1; $d <= $this->daysInMonth; $d++) {
            $header[] = $d;
        }
        $header[] = 'Catatan';
        $rows[]   = $header;

        foreach ($this->employees as $emp) {
            $pCode    = (string) $emp->hrm_m_pegawai_code;
            $schedMap = [];

            foreach (($this->existingSchedules->get($pCode) ?? collect()) as $sc) {
                $day = (int) Carbon::parse($sc->schedule_date)->format('j');
                $schedMap[$day] = (string) $sc->shift_code;
            }

            foreach (($this->existingRequests->get($pCode) ?? collect()) as $req) {
                $day = (int) Carbon::parse($req->work_date)->format('j');
                if ((int) $req->applied_to_schedule === 0) {
                    $schedMap[$day] = (string) $req->shift_code;
                }
            }

            $row   = [];
            $row[] = (string) ($emp->hrm_m_pegawai_name ?? '');
            $row[] = (string) ($emp->hrm_m_pegawai_nip ?? '');

            for ($d = 1; $d <= $this->daysInMonth; $d++) {
                $row[] = $schedMap[$d] ?? '';
            }

            $row[] = ''; // Catatan
            $rows[] = $row;
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet      = $event->sheet->getDelegate();
                $lastColIdx = $this->daysInMonth + 3;
                $lastCol    = Coordinate::stringFromColumnIndex($lastColIdx);
                $lastRow    = $this->employees->count() + 1;

                $sheet->getStyle('A1:' . $lastCol . '1')->getFont()->setBold(true);
                $sheet->getStyle('C1:' . $lastCol . $lastRow)
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $sheet->getColumnDimension('B')->setAutoSize(false)->setWidth(14);
                for ($d = 1; $d <= $this->daysInMonth; $d++) {
                    $col = Coordinate::stringFromColumnIndex($d + 2);
                    $sheet->getColumnDimension($col)->setAutoSize(false)->setWidth(6);
                }
                $sheet->getColumnDimension($lastCol)->setAutoSize(false)->setWidth(20);
            },
        ];
    }
}
