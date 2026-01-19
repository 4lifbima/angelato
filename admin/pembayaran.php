<?php
// admin/pembayaran.php
require_once '../config/database.php';
check_admin_login();


$query_cash = "SELECT SUM(jumlah) as total FROM pembayaran WHERE metode = 'Cash'";
$total_cash = $conn->query($query_cash)->fetch_assoc()['total'] ?? 0;

$query_transfer = "SELECT SUM(jumlah) as total FROM pembayaran WHERE metode = 'Transfer Bank'";
$total_transfer = $conn->query($query_transfer)->fetch_assoc()['total'] ?? 0;

$query_qris = "SELECT SUM(jumlah) as total FROM pembayaran WHERE metode IN ('QRIS', 'E-Wallet')";
$total_qris = $conn->query($query_qris)->fetch_assoc()['total'] ?? 0;

$tanggal_filter = isset($_GET['tanggal']) ? clean_input($_GET['tanggal']) : '';
$metode_filter = isset($_GET['metode']) ? clean_input($_GET['metode']) : '';

$query = "SELECT pb.*, p.nama_pelanggan, p.total_bayar 
          FROM pembayaran pb
          JOIN pesanan p ON pb.id_pesanan = p.id_pesanan
          WHERE 1=1";

if ($tanggal_filter) {
    $query .= " AND pb.tanggal = '$tanggal_filter'";
}
if ($metode_filter) {
    $query .= " AND pb.metode = '$metode_filter'";
}

$query .= " ORDER BY pb.created_at DESC LIMIT 50";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pembayaran - Angelato</title>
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
                <a href="pembayaran.php" class="flex items-center px-6 py-3 bg-red-700 border-l-4 border-white">
                    <i class="fas fa-credit-card w-6"></i>
                    <span class="ml-3">Pembayaran</span>
                </a>
                <a href="ulasan.php" class="flex items-center px-6 py-3 hover:bg-red-700 transition">
                    <i class="fas fa-star w-6"></i>
                    <span class="ml-3">Ulasan</span>
                </a>
                <a href="laporan.php" class="flex items-center px-6 py-3 hover:bg-red-700 transition">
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
                        <h2 class="text-2xl font-bold text-gray-800">Dashboard Pembayaran</h2>
                        <p class="text-gray-600 text-sm">Manajemen Pembayaran - <?php echo date('d F Y'); ?></p>
                    </div>
                    <!-- Hamburger Button -->
                    <button id="hamburger" class="md:hidden text-gray-700 focus:outline-none z-40">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <?php show_alert(); ?>
                
                <!-- Total Summary -->
                <?php
                $total_semua = $total_cash + $total_transfer + $total_qris;
                ?>
                <div class="mb-4 bg-gradient-to-r from-red-600 to-orange-600 text-white rounded-xl shadow-lg p-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-white opacity-90 text-sm mb-1">Total Pendapatan</p>
                            <h3 class="text-4xl font-bold"><?php echo format_rupiah($total_semua); ?></h3>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-6">
                            <i class="fas fa-chart-line text-5xl"></i>
                        </div>
                    </div>
                </div>


                <!-- Filter -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-filter text-red-600 mr-2"></i>Filter Riwayat Pembayaran
                    </h3>
                    <form method="GET" class="flex flex-col md:flex-row gap-4">
                        <input type="date" name="tanggal" value="<?php echo $tanggal_filter; ?>"
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        <select name="metode" 
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                            <option value="">Semua Metode</option>
                            <option value="Cash" <?php echo $metode_filter == 'Cash' ? 'selected' : ''; ?>>Cash</option>
                            <option value="Transfer Bank" <?php echo $metode_filter == 'Transfer Bank' ? 'selected' : ''; ?>>Transfer Bank</option>
                            <option value="QRIS" <?php echo $metode_filter == 'QRIS' ? 'selected' : ''; ?>>QRIS</option>
                            <option value="E-Wallet" <?php echo $metode_filter == 'E-Wallet' ? 'selected' : ''; ?>>E-Wallet</option>
                        </select>
                        <button type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition whitespace-nowrap">
                            <i class="fas fa-search mr-2"></i>Cari
                        </button>
                        <a href="pembayaran.php" 
                           class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg transition whitespace-nowrap text-center">
                            <i class="fas fa-redo mr-2"></i>Reset
                        </a>
                    </form>
                </div>

                <!-- Riwayat Pembayaran -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b">
                        <h3 class="text-xl font-bold text-gray-800">
                            <i class="fas fa-history text-red-600 mr-2"></i>Riwayat Pembayaran
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID Pembayaran</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID Pesanan</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama Pelanggan</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Metode</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($payment = $result->fetch_assoc()): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 font-semibold">#<?php echo $payment['id_pembayaran']; ?></td>
                                            <td class="px-6 py-4">#<?php echo $payment['id_pesanan']; ?></td>
                                            <td class="px-6 py-4 font-medium"><?php echo $payment['nama_pelanggan']; ?></td>
                                            <td class="px-6 py-4">
                                                <?php echo date('d/m/Y', strtotime($payment['tanggal'])); ?>
                                                <div class="text-xs text-gray-500">
                                                    <?php echo date('H:i', strtotime($payment['created_at'])); ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 font-bold text-green-600">
                                                <?php echo format_rupiah($payment['jumlah']); ?>
                                            </td>
                                            <td class="px-6 py-4">
                                                <?php
                                                $metode_class = '';
                                                $metode_icon = '';
                                                switch($payment['metode']) {
                                                    case 'Cash':
                                                        $metode_class = 'bg-green-100 text-green-800';
                                                        $metode_icon = 'fa-money-bill-wave';
                                                        break;
                                                    case 'Transfer Bank':
                                                        $metode_class = 'bg-blue-100 text-blue-800';
                                                        $metode_icon = 'fa-university';
                                                        break;
                                                    case 'QRIS':
                                                        $metode_class = 'bg-purple-100 text-purple-800';
                                                        $metode_icon = 'fa-qrcode';
                                                        break;
                                                    case 'E-Wallet':
                                                        $metode_class = 'bg-orange-100 text-orange-800';
                                                        $metode_icon = 'fa-wallet';
                                                        break;
                                                }
                                                ?>
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $metode_class; ?>">
                                                    <i class="fas <?php echo $metode_icon; ?> mr-1"></i>
                                                    <?php echo $payment['metode']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                            <i class="fas fa-inbox text-4xl mb-2"></i>
                                            <p>Tidak ada data pembayaran</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php include 'includes/modal-keluar.php'; ?>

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