<?php
// admin/export_pdf.php
require_once '../config/database.php';
require_once '../vendor/autoload.php'; // Composer autoload

use Dompdf\Dompdf;
use Dompdf\Options;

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

// Build HTML
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 20px;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .kop-surat {
            border-bottom: 4px solid #0a0a0aff;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .kop-content {
            display: table;
            width: 100%;
        }
        .kop-logo {
            display: table-cell;
            width: 90px;
            vertical-align: middle;
        }
        .kop-logo img {
            width: 80px;
            height: 80px;
            display: block;
        }
        .kop-text {
            display: table-cell;
            vertical-align: middle;
            padding-left: 2px;
            text-align: center;
        }
        h1 {
            color: #000000ff;
            font-size: 28px;
            margin: 0 0 5px 0;
            font-weight: bold;
        }
        .kop-alamat {
            color: #374151;
            font-size: 11px;
            line-height: 1.6;
            text-align: center;
        }
        .judul-laporan {
            text-align: center;
            margin: 20px 0;
        }
        .judul-laporan h2 {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 5px 0;
            text-transform: uppercase;
        }
        .periode {
            color: #6B7280;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            background-color: #DC2626;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #E5E7EB;
            font-size: 11px;
        }
        tr:hover {
            background-color: #F9FAFB;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .font-bold {
            font-weight: bold;
        }
        .total-row {
            background-color: #F3F4F6;
            font-weight: bold;
        }
        .total-row td {
            padding: 12px 8px;
        }
        .grand-total {
            color: #DC2626;
            font-size: 13px;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #E5E7EB;
        }
        .footer-content {
            display: table;
            width: 100%;
        }
        .footer-left {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .footer-right {
            display: table-cell;
            width: 50%;
            text-align: right;
            vertical-align: top;
        }
        .signature-space {
            height: 60px;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success {
            background-color: #DEF7EC;
            color: #03543F;
        }
        .badge-warning {
            background-color: #FEF3C7;
            color: #92400E;
        }
        .badge-danger {
            background-color: #FEE2E2;
            color: #991B1B;
        }
        .badge-info {
            background-color: #DBEAFE;
            color: #1E40AF;
        }
        .summary-box {
            background-color: #F9FAFB;
            padding: 15px;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .summary-grid {
            display: table;
            width: 100%;
        }
        .summary-item {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 10px;
        }
        .summary-value {
            font-size: 18px;
            font-weight: bold;
            color: #DC2626;
        }
        .summary-label {
            font-size: 10px;
            color: #6B7280;
            margin-top: 5px;
        }
    </style>
</head>
<body>';

// KOP SURAT
// Konversi gambar ke base64 untuk embedded
$logo_path = '../assets/icon.webp';
$logo_base64 = '';
if (file_exists($logo_path)) {
    $logo_data = file_get_contents($logo_path);
    $logo_base64 = 'data:image/webp;base64,' . base64_encode($logo_data);
}

$html .= '
    <div class="kop-surat">
        <div class="kop-content">
            <div class="kop-logo">';
            
if ($logo_base64) {
    $html .= '<img src="' . $logo_base64 . '" alt="Logo Angelato">';
} else {
    $html .= '<div style="width: 80px; height: 80px; background: linear-gradient(135deg, #F97316, #DC2626); border-radius: 50%; display: inline-block; line-height: 80px; font-size: 40px; color: white;">🍽️</div>';
}

$html .= '
            </div>
            <div class="kop-text">
                <h1>RUMAH MAKAN ANGELATO</h1>
                <div class="kop-alamat">
                    Jl. Raya Manado No. 123, Manado, Sulawesi Utara<br>
                    Telp: (0431) 123456 | Email: info@angelato.com | Website: www.angelato.com
                </div>
            </div>
        </div>
    </div>';

// JUDUL LAPORAN
$html .= '
    <div class="judul-laporan">
        <h2>LAPORAN ' . strtoupper(str_replace('_', ' ', $jenis_laporan)) . '</h2>
        <div class="periode">Periode: ' . date('d F Y', strtotime($tanggal_dari)) . ' - ' . date('d F Y', strtotime($tanggal_sampai)) . '</div>
    </div>';

// CONTENT BASED ON REPORT TYPE
if ($jenis_laporan == 'menu') {
    $html .= '
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Stok</th>
                <th class="text-right">Terjual</th>
                <th class="text-right">Pendapatan</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>';
    
    $no = 1;
    foreach($data as $item) {
        $status_class = $item['status'] == 'Tersedia' ? 'badge-success' : 'badge-danger';
        $html .= '
            <tr>
                <td>' . $no++ . '</td>
                <td class="font-bold">' . $item['nama_menu'] . '</td>
                <td>' . $item['kategori'] . '</td>
                <td class="text-right">' . format_rupiah($item['harga']) . '</td>
                <td class="text-right">' . $item['stok'] . '</td>
                <td class="text-right">' . $item['total_terjual'] . '</td>
                <td class="text-right font-bold">' . format_rupiah($item['total_pendapatan']) . '</td>
                <td class="text-center"><span class="badge ' . $status_class . '">' . $item['status'] . '</span></td>
            </tr>';
    }
    
    $html .= '
            <tr class="total-row">
                <td colspan="6" class="text-right">TOTAL PENDAPATAN:</td>
                <td class="text-right grand-total">' . format_rupiah($grand_total) . '</td>
                <td></td>
            </tr>
        </tbody>
    </table>';

} elseif ($jenis_laporan == 'pesanan') {
    $html .= '
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Jenis</th>
                <th>Menu</th>
                <th class="text-right">Total</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>';
    
    $no = 1;
    foreach($data as $item) {
        $status_class = $item['status'] == 'Selesai' ? 'badge-success' : 
                       ($item['status'] == 'Diproses' ? 'badge-warning' : 'badge-danger');
        $html .= '
            <tr>
                <td>' . $no++ . '</td>
                <td class="font-bold">#' . $item['id_pesanan'] . '</td>
                <td>' . date('d/m/Y H:i', strtotime($item['created_at'])) . '</td>
                <td>
                    <strong>' . $item['nama_pelanggan'] . '</strong><br>
                    <small>' . $item['nomor_telepon'] . '</small>
                </td>
                <td>' . $item['jenis_pemesanan'] . '</td>
                <td style="font-size: 10px;">' . substr($item['menu_items'], 0, 50) . '...</td>
                <td class="text-right font-bold">' . format_rupiah($item['total_bayar']) . '</td>
                <td class="text-center"><span class="badge ' . $status_class . '">' . $item['status'] . '</span></td>
            </tr>';
    }
    
    $html .= '
            <tr class="total-row">
                <td colspan="6" class="text-right">TOTAL KESELURUHAN:</td>
                <td class="text-right grand-total">' . format_rupiah($grand_total) . '</td>
                <td></td>
            </tr>
        </tbody>
    </table>';

} elseif ($jenis_laporan == 'pembayaran') {
    // Summary per metode
    $metode_stats = $conn->query("SELECT metode, SUM(jumlah) as total, COUNT(*) as jumlah_transaksi
        FROM pembayaran 
        WHERE tanggal BETWEEN '$tanggal_dari' AND '$tanggal_sampai'
        GROUP BY metode");
    
    $html .= '<div class="summary-box"><div class="summary-grid">';
    while($stat = $metode_stats->fetch_assoc()) {
        $html .= '
            <div class="summary-item">
                <div class="summary-value">' . format_rupiah($stat['total']) . '</div>
                <div class="summary-label">' . $stat['metode'] . '<br>(' . $stat['jumlah_transaksi'] . ' transaksi)</div>
            </div>';
    }
    $html .= '</div></div>';
    
    $html .= '
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pembayaran</th>
                <th>Tanggal</th>
                <th>ID Pesanan</th>
                <th>Pelanggan</th>
                <th>Metode</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>';
    
    $no = 1;
    foreach($data as $item) {
        $metode_class = $item['metode'] == 'Cash' ? 'badge-success' : 
                       ($item['metode'] == 'Transfer Bank' ? 'badge-info' : 'badge-warning');
        $html .= '
            <tr>
                <td>' . $no++ . '</td>
                <td class="font-bold">#' . $item['id_pembayaran'] . '</td>
                <td>' . date('d/m/Y H:i', strtotime($item['created_at'])) . '</td>
                <td>#' . $item['id_pesanan'] . '</td>
                <td class="font-bold">' . $item['nama_pelanggan'] . '</td>
                <td><span class="badge ' . $metode_class . '">' . $item['metode'] . '</span></td>
                <td class="text-right font-bold">' . format_rupiah($item['jumlah']) . '</td>
            </tr>';
    }
    
    $html .= '
            <tr class="total-row">
                <td colspan="6" class="text-right">TOTAL PEMBAYARAN:</td>
                <td class="text-right grand-total">' . format_rupiah($grand_total) . '</td>
            </tr>
        </tbody>
    </table>';

} else { // ulasan
    // Get rating summary
    $rating_summary = $conn->query("SELECT 
        COUNT(*) as total_ulasan,
        AVG(rating) as rata_rata,
        SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as bintang_5,
        SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as bintang_4,
        SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as bintang_3,
        SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as bintang_2,
        SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as bintang_1
        FROM ulasan u
        WHERE u.created_at BETWEEN '$tanggal_dari 00:00:00' AND '$tanggal_sampai 23:59:59'
    ")->fetch_assoc();
    
    $html .= '<div class="summary-box"><div class="summary-grid">';
    $html .= '
        <div class="summary-item">
            <div class="summary-value">' . $rating_summary['total_ulasan'] . '</div>
            <div class="summary-label">Total Ulasan</div>
        </div>
        <div class="summary-item">
            <div class="summary-value" style="color: #F59E0B;">' . number_format($rating_summary['rata_rata'], 1) . '/5</div>
            <div class="summary-label">Rating Rata-rata</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">' . $rating_summary['bintang_5'] . '</div>
            <div class="summary-label">Bintang 5 ⭐⭐⭐⭐⭐</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">' . $rating_summary['bintang_4'] . '</div>
            <div class="summary-label">Bintang 4 ⭐⭐⭐⭐</div>
        </div>';
    $html .= '</div></div>';
    
    $html .= '
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>ID Pesanan</th>
                <th>Pelanggan</th>
                <th class="text-center">Rating</th>
                <th>Komentar</th>
            </tr>
        </thead>
        <tbody>';
    
    $no = 1;
    foreach($data as $item) {
        $stars = str_repeat('⭐', $item['rating']);
        $html .= '
            <tr>
                <td>' . $no++ . '</td>
                <td>' . date('d/m/Y H:i', strtotime($item['created_at'])) . '</td>
                <td class="font-bold">#' . $item['id_pesanan'] . '</td>
                <td class="font-bold">' . $item['nama_pelanggan'] . '</td>
                <td class="text-center" style="font-size: 14px;">' . $stars . '</td>
                <td style="font-size: 10px;">' . $item['komentar'] . '</td>
            </tr>';
    }
    
    $html .= '
        </tbody>
    </table>';
}

// FOOTER
$html .= '
    <div class="footer">
        <div class="footer-content">
            <div class="footer-left">
                <p style="font-size: 11px; color: #6B7280;">Dicetak pada: ' . date('d F Y H:i:s') . '</p>
                <p style="font-size: 11px; color: #6B7280;">Total Data: ' . count($data) . ' record</p>
            </div>
            <div class="footer-right">
                <p style="font-size: 11px; color: #6B7280; margin-bottom: 5px;">Manado, ' . date('d F Y') . '</p>
                <div class="signature-space"></div>
                <p style="font-size: 11px; font-weight: bold;">( ' . $_SESSION['nama'] . ' )</p>
                <p style="font-size: 11px; color: #6B7280;">' . ucfirst($_SESSION['role']) . '</p>
            </div>
        </div>
    </div>';

$html .= '</body></html>';

// Generate PDF
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Arial');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Output PDF
$filename = 'Laporan_' . ucfirst($jenis_laporan) . '_' . date('Ymd_His') . '.pdf';
$dompdf->stream($filename, array('Attachment' => 0)); // 0 = preview, 1 = download
?>