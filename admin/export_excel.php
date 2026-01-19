<?php
// admin/export_excel.php
require_once '../config/database.php';
require_once '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;

check_admin_login();

// Get parameters
$jenis_laporan = isset($_GET['jenis']) ? clean_input($_GET['jenis']) : 'menu';
$tanggal_dari = isset($_GET['dari']) ? clean_input($_GET['dari']) : date('Y-m-01');
$tanggal_sampai = isset($_GET['sampai']) ? clean_input($_GET['sampai']) : date('Y-m-d');

// Get data
$data = [];
$grand_total = 0;

switch($jenis_laporan) {
    case 'menu':
        $query = "SELECT m.*, 
                         COALESCE(SUM(dp.jumlah), 0) as total_terjual,
                         COALESCE(SUM(dp.jumlah * dp.harga_satuan), 0) as total_pendapatan
                  FROM menu m
                  LEFT JOIN detail_pesanan dp ON m.id_menu = dp.id_menu
                  LEFT JOIN pesanan p ON dp.id_pesanan = p.id_pesanan 
                  WHERE p.created_at BETWEEN '$tanggal_dari 00:00:00' AND '$tanggal_sampai 23:59:59'
                     OR p.id_pesanan IS NULL
                  GROUP BY m.id_menu
                  ORDER BY total_terjual DESC";
        break;
    case 'pesanan':
        $query = "SELECT p.*, 
                         GROUP_CONCAT(CONCAT(m.nama_menu, ' (', dp.jumlah, 'x)') SEPARATOR ', ') as menu_items,
                         pb.metode as metode_pembayaran
                  FROM pesanan p
                  LEFT JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
                  LEFT JOIN menu m ON dp.id_menu = m.id_menu
                  LEFT JOIN pembayaran pb ON p.id_pesanan = pb.id_pesanan
                  WHERE p.created_at BETWEEN '$tanggal_dari 00:00:00' AND '$tanggal_sampai 23:59:59'
                  GROUP BY p.id_pesanan
                  ORDER BY p.created_at DESC";
        break;
    case 'pembayaran':
        $query = "SELECT pb.*, p.nama_pelanggan, p.jenis_pemesanan
                  FROM pembayaran pb
                  JOIN pesanan p ON pb.id_pesanan = p.id_pesanan
                  WHERE pb.tanggal BETWEEN '$tanggal_dari' AND '$tanggal_sampai'
                  ORDER BY pb.created_at DESC";
        break;
    case 'ulasan':
        $query = "SELECT u.*, p.nama_pelanggan, p.id_pesanan
                  FROM ulasan u
                  JOIN pesanan p ON u.id_pesanan = p.id_pesanan
                  WHERE u.created_at BETWEEN '$tanggal_dari 00:00:00' AND '$tanggal_sampai 23:59:59'
                  ORDER BY u.created_at DESC";
        break;
}

$result = $conn->query($query);
while($row = $result->fetch_assoc()) {
    $data[] = $row;
    if (isset($row['total_bayar'])) {
        $grand_total += $row['total_bayar'];
    } elseif (isset($row['jumlah'])) {
        $grand_total += $row['jumlah'];
    } elseif (isset($row['total_pendapatan'])) {
        $grand_total += $row['total_pendapatan'];
    }
}

// Create new Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set document properties
$spreadsheet->getProperties()
    ->setCreator("Rumah Makan Angelato")
    ->setTitle("Laporan " . ucfirst($jenis_laporan))
    ->setSubject("Laporan " . ucfirst($jenis_laporan))
    ->setDescription("Laporan " . ucfirst($jenis_laporan) . " periode " . $tanggal_dari . " s/d " . $tanggal_sampai);

// KOP SURAT (Header)
$sheet->mergeCells('A1:H1');
$sheet->setCellValue('A1', 'RUMAH MAKAN ANGELATO');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(18)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('DC2626'));
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->mergeCells('A2:H2');
$sheet->setCellValue('A2', 'Jl. Raya Manado No. 123, Manado, Sulawesi Utara');
$sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->mergeCells('A3:H3');
$sheet->setCellValue('A3', 'Telp: (0431) 123456 | Email: info@angelato.com');
$sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Garis bawah KOP
$sheet->mergeCells('A4:H4');
$sheet->getStyle('A4')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THICK)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('DC2626'));

// Judul Laporan
$sheet->mergeCells('A6:H6');
$sheet->setCellValue('A6', 'LAPORAN ' . strtoupper(str_replace('_', ' ', $jenis_laporan)));
$sheet->getStyle('A6')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->mergeCells('A7:H7');
$sheet->setCellValue('A7', 'Periode: ' . date('d F Y', strtotime($tanggal_dari)) . ' - ' . date('d F Y', strtotime($tanggal_sampai)));
$sheet->getStyle('A7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$currentRow = 9;

// Content based on report type
if ($jenis_laporan == 'menu') {
    // Header
    $headers = ['No', 'Nama Menu', 'Kategori', 'Harga', 'Stok', 'Terjual', 'Pendapatan', 'Status'];
    $col = 'A';
    foreach($headers as $header) {
        $sheet->setCellValue($col . $currentRow, $header);
        $col++;
    }
    
    // Style header
    $sheet->getStyle('A' . $currentRow . ':H' . $currentRow)->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DC2626']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);
    
    // Data
    $currentRow++;
    $no = 1;
    foreach($data as $item) {
        $sheet->setCellValue('A' . $currentRow, $no++);
        $sheet->setCellValue('B' . $currentRow, $item['nama_menu']);
        $sheet->setCellValue('C' . $currentRow, $item['kategori']);
        $sheet->setCellValue('D' . $currentRow, $item['harga']);
        $sheet->setCellValue('E' . $currentRow, $item['stok']);
        $sheet->setCellValue('F' . $currentRow, $item['total_terjual']);
        $sheet->setCellValue('G' . $currentRow, $item['total_pendapatan']);
        $sheet->setCellValue('H' . $currentRow, $item['status']);
        
        // Format currency
        $sheet->getStyle('D' . $currentRow)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('G' . $currentRow)->getNumberFormat()->setFormatCode('#,##0');
        
        // Borders
        $sheet->getStyle('A' . $currentRow . ':H' . $currentRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        $currentRow++;
    }
    
    // Total
    $sheet->mergeCells('A' . $currentRow . ':F' . $currentRow);
    $sheet->setCellValue('A' . $currentRow, 'TOTAL PENDAPATAN');
    $sheet->setCellValue('G' . $currentRow, $grand_total);
    $sheet->getStyle('A' . $currentRow . ':H' . $currentRow)->applyFromArray([
        'font' => ['bold' => true, 'size' => 12],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F3F4F6']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]
    ]);
    $sheet->getStyle('G' . $currentRow)->getNumberFormat()->setFormatCode('#,##0');
    $sheet->getStyle('G' . $currentRow)->getFont()->getColor()->setRGB('DC2626');
    
    // Column widths
    $sheet->getColumnDimension('A')->setWidth(5);
    $sheet->getColumnDimension('B')->setWidth(25);
    $sheet->getColumnDimension('C')->setWidth(12);
    $sheet->getColumnDimension('D')->setWidth(15);
    $sheet->getColumnDimension('E')->setWidth(8);
    $sheet->getColumnDimension('F')->setWidth(10);
    $sheet->getColumnDimension('G')->setWidth(18);
    $sheet->getColumnDimension('H')->setWidth(12);

} elseif ($jenis_laporan == 'pesanan') {
    // Header
    $headers = ['No', 'ID Pesanan', 'Tanggal', 'Pelanggan', 'Telepon', 'Jenis', 'Menu', 'Total', 'Status'];
    $col = 'A';
    foreach($headers as $header) {
        $sheet->setCellValue($col . $currentRow, $header);
        $col++;
    }
    
    // Style header
    $sheet->getStyle('A' . $currentRow . ':I' . $currentRow)->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DC2626']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);
    
    // Data
    $currentRow++;
    $no = 1;
    foreach($data as $item) {
        $sheet->setCellValue('A' . $currentRow, $no++);
        $sheet->setCellValue('B' . $currentRow, '#' . $item['id_pesanan']);
        $sheet->setCellValue('C' . $currentRow, date('d/m/Y H:i', strtotime($item['created_at'])));
        $sheet->setCellValue('D' . $currentRow, $item['nama_pelanggan']);
        $sheet->setCellValue('E' . $currentRow, $item['nomor_telepon']);
        $sheet->setCellValue('F' . $currentRow, $item['jenis_pemesanan']);
        $sheet->setCellValue('G' . $currentRow, $item['menu_items']);
        $sheet->setCellValue('H' . $currentRow, $item['total_bayar']);
        $sheet->setCellValue('I' . $currentRow, $item['status']);
        
        $sheet->getStyle('H' . $currentRow)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('A' . $currentRow . ':I' . $currentRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        $currentRow++;
    }
    
    // Total
    $sheet->mergeCells('A' . $currentRow . ':G' . $currentRow);
    $sheet->setCellValue('A' . $currentRow, 'TOTAL KESELURUHAN');
    $sheet->setCellValue('H' . $currentRow, $grand_total);
    $sheet->getStyle('A' . $currentRow . ':I' . $currentRow)->applyFromArray([
        'font' => ['bold' => true, 'size' => 12],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F3F4F6']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]
    ]);
    $sheet->getStyle('H' . $currentRow)->getNumberFormat()->setFormatCode('#,##0');
    $sheet->getStyle('H' . $currentRow)->getFont()->getColor()->setRGB('DC2626');
    
    // Column widths
    $sheet->getColumnDimension('A')->setWidth(5);
    $sheet->getColumnDimension('B')->setWidth(12);
    $sheet->getColumnDimension('C')->setWidth(16);
    $sheet->getColumnDimension('D')->setWidth(20);
    $sheet->getColumnDimension('E')->setWidth(15);
    $sheet->getColumnDimension('F')->setWidth(12);
    $sheet->getColumnDimension('G')->setWidth(40);
    $sheet->getColumnDimension('H')->setWidth(18);
    $sheet->getColumnDimension('I')->setWidth(12);

} elseif ($jenis_laporan == 'pembayaran') {
    // Header
    $headers = ['No', 'ID Pembayaran', 'Tanggal', 'ID Pesanan', 'Pelanggan', 'Metode', 'Jumlah'];
    $col = 'A';
    foreach($headers as $header) {
        $sheet->setCellValue($col . $currentRow, $header);
        $col++;
    }
    
    $sheet->getStyle('A' . $currentRow . ':G' . $currentRow)->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DC2626']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);
    
    // Data
    $currentRow++;
    $no = 1;
    foreach($data as $item) {
        $sheet->setCellValue('A' . $currentRow, $no++);
        $sheet->setCellValue('B' . $currentRow, '#' . $item['id_pembayaran']);
        $sheet->setCellValue('C' . $currentRow, date('d/m/Y H:i', strtotime($item['created_at'])));
        $sheet->setCellValue('D' . $currentRow, '#' . $item['id_pesanan']);
        $sheet->setCellValue('E' . $currentRow, $item['nama_pelanggan']);
        $sheet->setCellValue('F' . $currentRow, $item['metode']);
        $sheet->setCellValue('G' . $currentRow, $item['jumlah']);
        
        $sheet->getStyle('G' . $currentRow)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('A' . $currentRow . ':G' . $currentRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        $currentRow++;
    }
    
    // Total
    $sheet->mergeCells('A' . $currentRow . ':F' . $currentRow);
    $sheet->setCellValue('A' . $currentRow, 'TOTAL PEMBAYARAN');
    $sheet->setCellValue('G' . $currentRow, $grand_total);
    $sheet->getStyle('A' . $currentRow . ':G' . $currentRow)->applyFromArray([
        'font' => ['bold' => true, 'size' => 12],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F3F4F6']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]
    ]);
    $sheet->getStyle('G' . $currentRow)->getNumberFormat()->setFormatCode('#,##0');
    $sheet->getStyle('G' . $currentRow)->getFont()->getColor()->setRGB('DC2626');
    
    // Column widths
    $sheet->getColumnDimension('A')->setWidth(5);
    $sheet->getColumnDimension('B')->setWidth(15);
    $sheet->getColumnDimension('C')->setWidth(16);
    $sheet->getColumnDimension('D')->setWidth(12);
    $sheet->getColumnDimension('E')->setWidth(25);
    $sheet->getColumnDimension('F')->setWidth(15);
    $sheet->getColumnDimension('G')->setWidth(18);

} else { // ulasan
    // Summary
    $rating_summary = $conn->query("SELECT 
        COUNT(*) as total_ulasan,
        AVG(rating) as rata_rata
        FROM ulasan u
        WHERE u.created_at BETWEEN '$tanggal_dari 00:00:00' AND '$tanggal_sampai 23:59:59'
    ")->fetch_assoc();
    
    $sheet->mergeCells('A' . $currentRow . ':B' . $currentRow);
    $sheet->setCellValue('A' . $currentRow, 'Total Ulasan: ' . $rating_summary['total_ulasan']);
    $sheet->mergeCells('C' . $currentRow . ':D' . $currentRow);
    $sheet->setCellValue('C' . $currentRow, 'Rating Rata-rata: ' . number_format($rating_summary['rata_rata'], 1) . '/5');
    $sheet->getStyle('A' . $currentRow . ':D' . $currentRow)->getFont()->setBold(true);
    $currentRow += 2;
    
    // Header
    $headers = ['No', 'Tanggal', 'ID Pesanan', 'Pelanggan', 'Rating', 'Komentar'];
    $col = 'A';
    foreach($headers as $header) {
        $sheet->setCellValue($col . $currentRow, $header);
        $col++;
    }
    
    $sheet->getStyle('A' . $currentRow . ':F' . $currentRow)->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DC2626']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);
    
    // Data
    $currentRow++;
    $no = 1;
    foreach($data as $item) {
        $sheet->setCellValue('A' . $currentRow, $no++);
        $sheet->setCellValue('B' . $currentRow, date('d/m/Y H:i', strtotime($item['created_at'])));
        $sheet->setCellValue('C' . $currentRow, '#' . $item['id_pesanan']);
        $sheet->setCellValue('D' . $currentRow, $item['nama_pelanggan']);
        $sheet->setCellValue('E' . $currentRow, $item['rating'] . '/5');
        $sheet->setCellValue('F' . $currentRow, $item['komentar']);
        
        $sheet->getStyle('A' . $currentRow . ':F' . $currentRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        $currentRow++;
    }
    
    // Column widths
    $sheet->getColumnDimension('A')->setWidth(5);
    $sheet->getColumnDimension('B')->setWidth(16);
    $sheet->getColumnDimension('C')->setWidth(12);
    $sheet->getColumnDimension('D')->setWidth(25);
    $sheet->getColumnDimension('E')->setWidth(10);
    $sheet->getColumnDimension('F')->setWidth(50);
}

// Footer
$currentRow += 2;
$sheet->setCellValue('A' . $currentRow, 'Dicetak pada: ' . date('d F Y H:i:s'));
$sheet->setCellValue('A' . ($currentRow + 1), 'Total Data: ' . count($data) . ' record');

$sheet->mergeCells('E' . $currentRow . ':F' . $currentRow);
$sheet->setCellValue('E' . $currentRow, 'Manado, ' . date('d F Y'));
$sheet->getStyle('E' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

$currentRow += 4;
$sheet->mergeCells('E' . $currentRow . ':F' . $currentRow);
$sheet->setCellValue('E' . $currentRow, '( ' . $_SESSION['nama'] . ' )');
$sheet->getStyle('E' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
$sheet->getStyle('E' . $currentRow)->getFont()->setBold(true);

$currentRow++;
$sheet->mergeCells('E' . $currentRow . ':F' . $currentRow);
$sheet->setCellValue('E' . $currentRow, ucfirst($_SESSION['role']));
$sheet->getStyle('E' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

// Set row height for header
for($i = 1; $i <= 7; $i++) {
    $sheet->getRowDimension($i)->setRowHeight(20);
}

// Save Excel file
$filename = 'Laporan_' . ucfirst($jenis_laporan) . '_' . date('Ymd_His') . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>