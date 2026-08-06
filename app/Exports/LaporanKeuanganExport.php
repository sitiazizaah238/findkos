<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Font;

class LaporanKeuanganExport implements FromArray, WithStyles, ShouldAutoSize, WithEvents, WithColumnWidths
{
    protected $laporan;
    protected $lastRow;
    protected $periodeLabel;
    protected $tanggalCetak;
    protected $namaKos;
    protected $headerRow = 6;

    // Warna
    private const COLOR_PRIMARY = '1E3A8A';    // Biru tua (judul)
    private const COLOR_HEADER = '2563EB';     // Biru (header tabel)
    private const COLOR_HEADER_LIGHT = 'DBEAFE'; // Biru muda (alternatif header)
    private const COLOR_ROW_ALT = 'F0F4FF';    // Biru sangat muda (baris genap)
    private const COLOR_TOTAL = 'DCFCE7';      // Hijau muda (baris total)
    private const COLOR_BORDER = 'CBD5E1';     // Abu-abu muda (border)

    public function __construct($laporan, string $periodeLabel = 'Semua Periode', string $tanggalCetak = '', ?string $namaKos = null)
    {
        $this->laporan = $laporan;
        $this->periodeLabel = $periodeLabel;
        $this->tanggalCetak = $tanggalCetak;
        $this->namaKos = $namaKos;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,   // No
            'B' => 28,  // Nama Penyewa
            'C' => 20,  // Nama Kamar
            'D' => 18,  // Tanggal Bayar
            'E' => 22,  // Metode Pembayaran
            'F' => 22,  // Total Bayar
        ];
    }

    public function array(): array
    {
        $data = [];

        // Baris kosong untuk spacing
        $data[] = ['']; // Row 1

        // Judul Utama
        $data[] = ['LAPORAN KEUANGAN']; // Row 2

        // Subjudul
        $data[] = ['FindKos - Sistem Penyewaan Kamar Kos']; // Row 3

        // Info
        $data[] = ['Tanggal Cetak: ' . ($this->tanggalCetak ?: '-')]; // Row 4
        if ($this->namaKos) {
            $data[] = ['Kost: ' . $this->namaKos]; // Row 5
        }
        $data[] = ['Periode: ' . $this->periodeLabel]; // Row 5 atau 6

        // Header tabel
        $data[] = [
            'No',
            'Nama Penyewa',
            'Nama Kamar',
            'Tanggal Bayar',
            'Metode Pembayaran',
            'Total Bayar',
        ];

        // DATA
        foreach ($this->laporan as $i => $item) {
            $data[] = [
                $i + 1,
                optional($item->pengajuan->penyewa)->name ?? '-',
                $item->pengajuan->kamar->nama_kamar ?? '-',
                optional($item->created_at)->format('d/m/Y'),
                $item->metode->nama_metode ?? '-',
                $item->nominal_tagihan ?? 0,
            ];
        }

        // BARIS TOTAL
        $total = $this->laporan->sum(fn($item) => $item->nominal_tagihan ?? 0);
        $jumlahData = $this->laporan->count();
        $data[] = ['', '', '', '', "TOTAL ({$jumlahData} data)", $total];

        // BARIS CATATAN
        $data[] = [''];
        $data[] = ['Catatan: Laporan ini dibuat otomatis oleh sistem FindKos.'];

        $this->lastRow = count($data);

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet;
                $lastRow = $this->lastRow;
                $headerRow = $this->headerRow;
                $firstDataRow = $headerRow + 1;
                $totalRow = $lastRow - 2; // Baris total (sebelum catatan)
                $lastCol = 'F';

                // ==================== JUDUL ====================
                // Baris 1: Spacing
                $sheet->getRowDimension(1)->setRowHeight(10);

                // Baris 2: Judul Utama
                $sheet->mergeCells("A2:F2");
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 18,
                        'color' => ['rgb' => self::COLOR_PRIMARY],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getRowDimension(2)->setRowHeight(30);

                // Baris 3: Subjudul
                $sheet->mergeCells("A3:F3");
                $sheet->getStyle('A3')->applyFromArray([
                    'font' => [
                        'size' => 11,
                        'color' => ['rgb' => '64748B'],
                        'italic' => true,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                // Baris 4: Tanggal Cetak
                $sheet->mergeCells("A4:F4");
                $sheet->getStyle('A4')->applyFromArray([
                    'font' => [
                        'size' => 10,
                        'color' => ['rgb' => '475569'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                    ],
                ]);

                // Baris 5 & 6: Info (Periode / Kost)
                $infoStart = $this->namaKos ? 5 : 5;
                $infoEnd = $this->namaKos ? 6 : 5;

                for ($row = $infoStart; $row <= $infoEnd; $row++) {
                    $sheet->mergeCells("A{$row}:F{$row}");
                    $sheet->getStyle("A{$row}")->applyFromArray([
                        'font' => [
                            'size' => 10,
                            'color' => ['rgb' => '475569'],
                        ],
                    ]);
                }

                // Garis pemisah
                $sheet->getStyle("A{$headerRow}:F{$headerRow}")->getBorders()->getBottom()
                    ->setBorderStyle(Border::BORDER_NONE);

                // ==================== HEADER TABEL ====================
                $sheet->getStyle("A{$headerRow}:F{$headerRow}")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 11,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => self::COLOR_HEADER],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'top' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::COLOR_BORDER]],
                        'bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::COLOR_BORDER]],
                        'left' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::COLOR_BORDER]],
                        'right' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::COLOR_BORDER]],
                    ],
                ]);
                $sheet->getRowDimension($headerRow)->setRowHeight(28);

                // ==================== DATA ROWS ====================
                for ($row = $firstDataRow; $row < $totalRow; $row++) {
                    $isAlt = ($row - $firstDataRow) % 2 === 1;
                    $bgColor = $isAlt ? self::COLOR_ROW_ALT : 'FFFFFF';

                    $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => $bgColor],
                        ],
                        'borders' => [
                            'top' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['rgb' => self::COLOR_BORDER]],
                            'bottom' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['rgb' => self::COLOR_BORDER]],
                            'left' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['rgb' => self::COLOR_BORDER]],
                            'right' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['rgb' => self::COLOR_BORDER]],
                        ],
                    ]);

                    // Alignment
                    $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle("C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                    // Tinggi baris
                    $sheet->getRowDimension($row)->setRowHeight(22);
                }

                // ==================== BARIS TOTAL ====================
                $sheet->getStyle("A{$totalRow}:F{$totalRow}")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 11,
                        'color' => ['rgb' => '166534'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => self::COLOR_TOTAL],
                    ],
                    'borders' => [
                        'top' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::COLOR_BORDER]],
                        'bottom' => ['borderStyle' => Border::BORDER_DOUBLE, 'color' => ['rgb' => self::COLOR_PRIMARY]],
                        'left' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::COLOR_BORDER]],
                        'right' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::COLOR_BORDER]],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getStyle("E{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("F{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getRowDimension($totalRow)->setRowHeight(28);

                // Format Rupiah untuk kolom Total
                $sheet->getStyle("F{$firstDataRow}:F{$totalRow}")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp " #,##0');

                // ==================== CATATAN ====================
                $catatanRow = $totalRow + 2;
                $sheet->mergeCells("A{$catatanRow}:F{$catatanRow}");
                $sheet->getStyle("A{$catatanRow}")->applyFromArray([
                    'font' => [
                        'size' => 9,
                        'color' => ['rgb' => '94A3B8'],
                        'italic' => true,
                    ],
                ]);

                // ==================== PRINT SETTINGS ====================
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT);
                $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
                $sheet->getPageMargins()->setTop(0.5);
                $sheet->getPageMargins()->setRight(0.5);
                $sheet->getPageMargins()->setBottom(0.5);
                $sheet->getPageMargins()->setLeft(0.5);

                // Freeze pane (header tetap terlihat saat scroll)
                $sheet->freezePane("A{$firstDataRow}");
            },
        ];
    }
}
