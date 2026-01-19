<?php
// admin/laporan.php
require_once '../config/database.php';
check_admin_login();

// Get filter parameters
$jenis_laporan = isset($_GET['jenis']) ? clean_input($_GET['jenis']) : 'menu';
$tanggal_dari = isset($_GET['dari']) ? clean_input($_GET['dari']) : date('Y-m-01');
$tanggal_sampai = isset($_GET['sampai']) ? clean_input($_GET['sampai']) : date('Y-m-d');

// Get data based on report type
$data = [];
$total_records = 0;
$grand_total = 0;
$grand_total_profit = 0;

switch($jenis_laporan) {
    case 'menu':
        $query = "SELECT m.*, 
                         COALESCE(SUM(dp.jumlah), 0) as total_terjual,
                         COALESCE(SUM(dp.jumlah * dp.harga_satuan), 0) as total_pendapatan,
                         COALESCE(SUM(dp.jumlah * m.harga_pokok), 0) as total_modal
                  FROM menu m
                  LEFT JOIN detail_pesanan dp ON m.id_menu = dp.id_menu
                  LEFT JOIN pesanan p ON dp.id_pesanan = p.id_pesanan 
                  WHERE p.created_at BETWEEN '$tanggal_dari 00:00:00' AND '$tanggal_sampai 23:59:59'
                     OR p.id_pesanan IS NULL
                  GROUP BY m.id_menu
                  ORDER BY total_terjual DESC";
        $result = $conn->query($query);
        while($row = $result->fetch_assoc()) {
            $row['profit'] = $row['total_pendapatan'] - $row['total_modal'];
            $data[] = $row;
            $grand_total += $row['total_pendapatan'];
            $grand_total_profit += $row['profit'];
        }
        $total_records = count($data);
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
        $result = $conn->query($query);
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
            $grand_total += $row['total_bayar'];
        }
        $total_records = count($data);
        break;
        
    case 'pembayaran':
        $query = "SELECT pb.*, p.nama_pelanggan, p.jenis_pemesanan
                  FROM pembayaran pb
                  JOIN pesanan p ON pb.id_pesanan = p.id_pesanan
                  WHERE pb.tanggal BETWEEN '$tanggal_dari' AND '$tanggal_sampai'
                  ORDER BY pb.created_at DESC";
        $result = $conn->query($query);
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
            $grand_total += $row['jumlah'];
        }
        $total_records = count($data);
        break;
        
    case 'ulasan':
        $query = "SELECT u.*, p.nama_pelanggan, p.id_pesanan, p.created_at as tanggal_pesanan
                  FROM ulasan u
                  JOIN pesanan p ON u.id_pesanan = p.id_pesanan
                  WHERE u.created_at BETWEEN '$tanggal_dari 00:00:00' AND '$tanggal_sampai 23:59:59'
                  ORDER BY u.created_at DESC";
        $result = $conn->query($query);
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $total_records = count($data);
        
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
        break;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Angelato</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-gradient-to-b from-red-600 to-red-800 text-white flex-shrink-0 transform -translate-x-full md:translate-x-0 md:static transition-transform duration-300 ease-in-out">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-2">
                    <div class="flex items-center">
                        <i class="fas fa-utensils mr-2 bg-white text-red-600 text-fs px-2 py-2 rounded-md"></i>
                        ANGELATO
                    </div>
                </h1>
                <p class="text-red-200 text-sm"><?php echo $_SESSION['nama']; ?></p>
                <p class="text-red-300 text-xs"><?php echo ucfirst($_SESSION['role']); ?></p>
            </div>
            
            <nav class="mt-6">
                <a href="index.php" class="flex items-center px-6 py-3 hover:bg-red-700 transition">
                    <i class="fas fa-home w-6"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
                <a href="menu.php" class="flex items-center px-6 py-3 hover:bg-red-700 transition">
                    <i class="fas fa-utensils w-6"></i>
                    <span class="ml-3">Kelola Menu</span>
                </a>
                <a href="pesanan.php" class="flex items-center px-6 py-3 hover:bg-red-700 transition">
                    <i class="fas fa-shopping-cart w-6"></i>
                    <span class="ml-3">Kelola Pesanan</span>
                </a>
                <a href="pembayaran.php" class="flex items-center px-6 py-3 hover:bg-red-700 transition">
                    <i class="fas fa-credit-card w-6"></i>
                    <span class="ml-3">Pembayaran</span>
                </a>
                <a href="ulasan.php" class="flex items-center px-6 py-3 hover:bg-red-700 transition">
                    <i class="fas fa-star w-6"></i>
                    <span class="ml-3">Ulasan</span>
                </a>
                <a href="laporan.php" class="flex items-center px-6 py-3 bg-red-700 border-l-4 border-white">
                    <i class="fas fa-file-alt w-6"></i>
                    <span class="ml-3">Laporan</span>
                </a>
                <a href="#" onclick="openModalKeluar(); return false;" 
                class="flex items-center px-6 py-3 hover:bg-red-700 transition mt-6">
                    <i class="fas fa-sign-out-alt w-6"></i>
                    <span class="ml-3">Logout</span>
                </a>
            </nav>
        </div>

        <!-- Overlay for mobile sidebar -->
        <div id="overlay" class="fixed inset-0 z-20 bg-black bg-opacity-50 hidden transition-opacity duration-300 ease-in-out md:hidden"></div>

        <!-- Main Content -->
        <div class="flex-1 overflow-x-hidden overflow-y-auto md:ml-0">
            <div class="bg-white shadow-md p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Laporan</h2>
                        <p class="text-gray-600 text-sm">Cetak & Export Laporan</p>
                    </div>
                    <!-- Hamburger Button -->
                    <button id="hamburger" class="md:hidden text-gray-700 focus:outline-none z-40">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <?php show_alert(); ?>

                <!-- Filter Section -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-filter text-red-600 mr-2"></i>Filter Laporan
                    </h3>
                    <form method="GET" action="" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Jenis Laporan</label>
                                <select name="jenis" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-red-500">
                                    <option value="menu" <?php echo $jenis_laporan == 'menu' ? 'selected' : ''; ?>>Laporan Menu</option>
                                    <option value="pesanan" <?php echo $jenis_laporan == 'pesanan' ? 'selected' : ''; ?>>Laporan Pesanan</option>
                                    <option value="pembayaran" <?php echo $jenis_laporan == 'pembayaran' ? 'selected' : ''; ?>>Laporan Pembayaran</option>
                                    <option value="ulasan" <?php echo $jenis_laporan == 'ulasan' ? 'selected' : ''; ?>>Laporan Ulasan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Tanggal Dari</label>
                                <input type="date" name="dari" value="<?php echo $tanggal_dari; ?>" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-red-500">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Tanggal Sampai</label>
                                <input type="date" name="sampai" value="<?php echo $tanggal_sampai; ?>" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-red-500">
                            </div>
                            <div class="flex items-end">
                                <button type="submit" 
                                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                                    <i class="fas fa-search mr-2"></i>Tampilkan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Export Buttons -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-download text-red-600 mr-2"></i>Export Laporan
                    </h3>
                    <div class="flex flex-wrap gap-4">
                        <a href="export_pdf.php?jenis=<?php echo $jenis_laporan; ?>&dari=<?php echo $tanggal_dari; ?>&sampai=<?php echo $tanggal_sampai; ?>" 
                           target="_blank"
                           class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg transition font-semibold">
                            <i class="fas fa-file-pdf mr-2"></i>Export PDF
                        </a>
                        <a href="export_excel.php?jenis=<?php echo $jenis_laporan; ?>&dari=<?php echo $tanggal_dari; ?>&sampai=<?php echo $tanggal_sampai; ?>" 
                           class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg transition font-semibold">
                            <i class="fas fa-file-excel mr-2"></i>Export Excel
                        </a>
                        <button onclick="window.print()" 
                                class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg transition font-semibold">
                            <i class="fas fa-print mr-2"></i>Cetak
                        </button>
                    </div>
                </div>

                <!-- Laporan Content -->
                <div class="bg-white rounded-xl shadow-lg p-8" id="laporan-content">
                    <!-- KOP SURAT -->
                    <div class="border-b-4 border-red-600 pb-4 mb-6">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0">
                                <!-- Logo -->
                                <img src="../assets/icon.webp" alt="Logo" class="w-20 h-20">
                            </div>
                            <div class="flex-1">
                                <h1 class="text-3xl font-bold text-red-600 mb-1">RUMAH MAKAN ANGELATO</h1>
                                <p class="text-gray-700 text-sm leading-relaxed">
                                    Jl. Raya Manado No. 123, Manado, Sulawesi Utara<br>
                                    Telp: (0431) 123456 | Email: info@angelato.com | Website: www.angelato.com
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Judul Laporan -->
                    <div class="text-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">
                            LAPORAN <?php echo strtoupper(str_replace('_', ' ', $jenis_laporan)); ?>
                        </h2>
                        <p class="text-gray-600">
                            Periode: <?php echo date('d F Y', strtotime($tanggal_dari)); ?> - <?php echo date('d F Y', strtotime($tanggal_sampai)); ?>
                        </p>
                    </div>

                    <!-- Content based on report type -->
                    <?php if ($jenis_laporan == 'menu'): ?>
                        <!-- Laporan Menu -->
                        <table class="w-full mb-6">
                            <thead>
                                <tr class="bg-red-600 text-white">
                                    <th class="px-4 py-3 text-left">No</th>
                                    <th class="px-4 py-3 text-left">Nama Menu</th>
                                    <th class="px-4 py-3 text-left">Kategori</th>
                                    <th class="px-4 py-3 text-right">Harga Jual</th>
                                    <th class="px-4 py-3 text-right">Harga Pokok</th>
                                    <th class="px-4 py-3 text-right">Terjual</th>
                                    <th class="px-4 py-3 text-right">Pendapatan</th>
                                    <th class="px-4 py-3 text-right">Profit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($data) > 0): ?>
                                    <?php $no = 1; foreach($data as $item): ?>
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-3"><?php echo $no++; ?></td>
                                            <td class="px-4 py-3 font-medium"><?php echo $item['nama_menu']; ?></td>
                                            <td class="px-4 py-3"><?php echo $item['kategori']; ?></td>
                                            <td class="px-4 py-3 text-right"><?php echo format_rupiah($item['harga']); ?></td>
                                            <td class="px-4 py-3 text-right text-gray-600"><?php echo format_rupiah($item['harga_pokok']); ?></td>
                                            <td class="px-4 py-3 text-right"><?php echo $item['total_terjual']; ?></td>
                                            <td class="px-4 py-3 text-right font-semibold"><?php echo format_rupiah($item['total_pendapatan']); ?></td>
                                            <td class="px-4 py-3 text-right font-bold text-green-600"><?php echo format_rupiah($item['profit']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="bg-gray-100 font-bold">
                                        <td colspan="6" class="px-4 py-3 text-right">TOTAL:</td>
                                        <td class="px-4 py-3 text-right text-red-600"><?php echo format_rupiah($grand_total); ?></td>
                                        <td class="px-4 py-3 text-right text-green-600"><?php echo format_rupiah($grand_total_profit); ?></td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">Tidak ada data</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                    <?php elseif ($jenis_laporan == 'pesanan'): ?>
                        <!-- Laporan Pesanan -->
                        <table class="w-full mb-6">
                            <thead>
                                <tr class="bg-red-600 text-white">
                                    <th class="px-4 py-3 text-left">No</th>
                                    <th class="px-4 py-3 text-left">ID Pesanan</th>
                                    <th class="px-4 py-3 text-left">Tanggal</th>
                                    <th class="px-4 py-3 text-left">Pelanggan</th>
                                    <th class="px-4 py-3 text-left">Jenis</th>
                                    <th class="px-4 py-3 text-left">Menu</th>
                                    <th class="px-4 py-3 text-right">Total</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($data) > 0): ?>
                                    <?php $no = 1; foreach($data as $item): ?>
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-3"><?php echo $no++; ?></td>
                                            <td class="px-4 py-3 font-semibold">#<?php echo $item['id_pesanan']; ?></td>
                                            <td class="px-4 py-3"><?php echo date('d/m/Y H:i', strtotime($item['created_at'])); ?></td>
                                            <td class="px-4 py-3">
                                                <div class="font-medium"><?php echo $item['nama_pelanggan']; ?></div>
                                                <div class="text-xs text-gray-600"><?php echo $item['nomor_telepon']; ?></div>
                                            </td>
                                            <td class="px-4 py-3"><?php echo $item['jenis_pemesanan']; ?></td>
                                            <td class="px-4 py-3 text-sm"><?php echo substr($item['menu_items'], 0, 50) . '...'; ?></td>
                                            <td class="px-4 py-3 text-right font-semibold"><?php echo format_rupiah($item['total_bayar']); ?></td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="px-2 py-1 <?php 
                                                    echo $item['status'] == 'Selesai' ? 'bg-green-100 text-green-800' : 
                                                        ($item['status'] == 'Diproses' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); 
                                                ?> rounded text-xs">
                                                    <?php echo $item['status']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="bg-gray-100 font-bold">
                                        <td colspan="6" class="px-4 py-3 text-right">TOTAL KESELURUHAN:</td>
                                        <td class="px-4 py-3 text-right text-red-600"><?php echo format_rupiah($grand_total); ?></td>
                                        <td></td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">Tidak ada data</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                    <?php elseif ($jenis_laporan == 'pembayaran'): ?>
                        <!-- Laporan Pembayaran -->
                        <table class="w-full mb-6">
                            <thead>
                                <tr class="bg-red-600 text-white">
                                    <th class="px-4 py-3 text-left">No</th>
                                    <th class="px-4 py-3 text-left">ID Pembayaran</th>
                                    <th class="px-4 py-3 text-left">Tanggal</th>
                                    <th class="px-4 py-3 text-left">ID Pesanan</th>
                                    <th class="px-4 py-3 text-left">Pelanggan</th>
                                    <th class="px-4 py-3 text-left">Metode</th>
                                    <th class="px-4 py-3 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($data) > 0): ?>
                                    <?php $no = 1; foreach($data as $item): ?>
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-3"><?php echo $no++; ?></td>
                                            <td class="px-4 py-3 font-semibold">#<?php echo $item['id_pembayaran']; ?></td>
                                            <td class="px-4 py-3"><?php echo date('d/m/Y H:i', strtotime($item['created_at'])); ?></td>
                                            <td class="px-4 py-3">#<?php echo $item['id_pesanan']; ?></td>
                                            <td class="px-4 py-3 font-medium"><?php echo $item['nama_pelanggan']; ?></td>
                                            <td class="px-4 py-3">
                                                <span class="px-2 py-1 <?php 
                                                    echo $item['metode'] == 'Cash' ? 'bg-green-100 text-green-800' : 
                                                        ($item['metode'] == 'Transfer Bank' ? 'bg-blue-100 text-blue-800' : 
                                                        ($item['metode'] == 'QRIS' ? 'bg-purple-100 text-purple-800' : 'bg-orange-100 text-orange-800')); 
                                                ?> rounded text-xs">
                                                    <?php echo $item['metode']; ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-right font-semibold"><?php echo format_rupiah($item['jumlah']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="bg-gray-100 font-bold">
                                        <td colspan="6" class="px-4 py-3 text-right">TOTAL PEMBAYARAN:</td>
                                        <td class="px-4 py-3 text-right text-red-600"><?php echo format_rupiah($grand_total); ?></td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">Tidak ada data</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                        <!-- Summary per Metode -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                            <?php
                            $metode_stats = $conn->query("SELECT metode, SUM(jumlah) as total 
                                FROM pembayaran 
                                WHERE tanggal BETWEEN '$tanggal_dari' AND '$tanggal_sampai'
                                GROUP BY metode");
                            while($stat = $metode_stats->fetch_assoc()):
                            ?>
                                <div class="bg-gray-50 p-4 rounded-lg border">
                                    <p class="text-sm text-gray-600"><?php echo $stat['metode']; ?></p>
                                    <p class="text-xl font-bold text-red-600"><?php echo format_rupiah($stat['total']); ?></p>
                                </div>
                            <?php endwhile; ?>
                        </div>

                    <?php else: ?>
                        <!-- Laporan Ulasan -->
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
                            <div class="bg-gray-50 p-4 rounded-lg border text-center">
                                <p class="text-sm text-gray-600">Total Ulasan</p>
                                <p class="text-3xl font-bold text-red-600"><?php echo $rating_summary['total_ulasan']; ?></p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg border text-center">
                                <p class="text-sm text-gray-600">Rating Rata-rata</p>
                                <p class="text-3xl font-bold text-orange-600"><?php echo number_format($rating_summary['rata_rata'], 1); ?>/5</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg border text-center">
                                <p class="text-sm text-gray-600 mb-2">Distribusi Rating</p>
                                <?php for($i = 5; $i >= 1; $i--): ?>
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span><?php echo $i; ?>★</span>
                                        <div class="flex-1 mx-2 bg-gray-200 rounded-full h-2">
                                            <div class="bg-yellow-500 h-2 rounded-full" style="width: <?php echo $rating_summary['total_ulasan'] > 0 ? ($rating_summary["bintang_$i"] / $rating_summary['total_ulasan'] * 100) : 0; ?>%"></div>
                                        </div>
                                        <span><?php echo $rating_summary["bintang_$i"]; ?></span>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <table class="w-full mb-6">
                            <thead>
                                <tr class="bg-red-600 text-white">
                                    <th class="px-4 py-3 text-left">No</th>
                                    <th class="px-4 py-3 text-left">Tanggal</th>
                                    <th class="px-4 py-3 text-left">ID Pesanan</th>
                                    <th class="px-4 py-3 text-left">Pelanggan</th>
                                    <th class="px-4 py-3 text-center">Rating</th>
                                    <th class="px-4 py-3 text-left">Komentar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($data) > 0): ?>
                                    <?php $no = 1; foreach($data as $item): ?>
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-3"><?php echo $no++; ?></td>
                                            <td class="px-4 py-3"><?php echo date('d/m/Y H:i', strtotime($item['created_at'])); ?></td>
                                            <td class="px-4 py-3 font-semibold">#<?php echo $item['id_pesanan']; ?></td>
                                            <td class="px-4 py-3 font-medium"><?php echo $item['nama_pelanggan']; ?></td>
                                            <td class="px-4 py-3 text-center">
                                                <div class="text-yellow-500">
                                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fas fa-star<?php echo $i <= $item['rating'] ? '' : ' text-gray-300'; ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3"><?php echo $item['komentar']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada data</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>

                    <!-- Footer -->
                    <div class="mt-8 pt-4 border-t">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm text-gray-600">Dicetak pada: <?php echo date('d F Y H:i:s'); ?></p>
                                <p class="text-sm text-gray-600">Total Data: <?php echo $total_records; ?> record</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-600 mb-8">Manado, <?php echo date('d F Y'); ?></p>
                                <p class="text-sm font-semibold text-gray-800">( <?php echo $_SESSION['nama']; ?> )</p>
                                <p class="text-sm text-gray-600"><?php echo ucfirst($_SESSION['role']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/modal-keluar.php'; ?>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #laporan-content, #laporan-content * {
                visibility: visible;
            }
            #laporan-content {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const hamburger = document.getElementById('hamburger');
            const overlay = document.getElementById('overlay');

            hamburger.addEventListener('click', function() {
                sidebar.classList.toggle('translate-x-0');
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            });

            overlay.addEventListener('click', function() {
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                overlay.classList.add('hidden');
            });
        });
    </script>
</body>
</html>