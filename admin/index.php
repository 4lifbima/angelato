<?php
// admin/index.php
require_once '../config/database.php';
check_admin_login();

// Get statistik
$today = date('Y-m-d');

// Total Pesanan (All Time)
$query_pesanan = "SELECT COUNT(*) as total FROM pesanan";
$total_pesanan = $conn->query($query_pesanan)->fetch_assoc()['total'];

// Total Pendapatan (All Time - Completed Orders)
$query_pendapatan = "SELECT SUM(total_bayar) as total FROM pesanan WHERE status = 'Selesai'";
$total_pendapatan = $conn->query($query_pendapatan)->fetch_assoc()['total'] ?? 0;

// Total Menu
$total_menu = $conn->query("SELECT COUNT(*) as total FROM menu")->fetch_assoc()['total'];

// Total Ulasan (All Time)
$query_ulasan = "SELECT COUNT(*) as total FROM ulasan";
$total_ulasan = $conn->query($query_ulasan)->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - <?php echo get_setting('nama_restoran'); ?></title>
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
                        <?php echo get_setting('nama_restoran'); ?>
                    </div>
                </h1>
                <p class="text-red-200 text-sm"><?php echo $_SESSION['nama']; ?></p>
                <p class="text-red-300 text-xs"><?php echo ucfirst($_SESSION['role']); ?></p>
            </div>
            
            <nav class="mt-6">
                <a href="index.php" class="flex items-center px-6 py-3 bg-red-700 border-l-4 border-white">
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
                <a href="laporan.php" class="flex items-center px-6 py-3 hover:bg-red-700 transition">
                    <i class="fas fa-file-alt w-6"></i>
                    <span class="ml-3">Laporan</span>
                </a>
                <a href="pengaturan.php" class="flex items-center px-6 py-3 hover:bg-red-700 transition">
                    <i class="fas fa-cog w-6"></i>
                    <span class="ml-3">Pengaturan</span>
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
            <!-- Header -->
            <div class="bg-white shadow-md p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
                        <p class="text-gray-600 text-sm">Statistik - <?php echo date('d F Y'); ?></p>
                    </div>
                    <!-- Hamburger Button -->
                    <button id="hamburger" class="md:hidden text-gray-700 focus:outline-none z-40">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="p-6">
                <?php show_alert(); ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <!-- Card 1: Total Pesanan -->
                    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 transform hover:scale-105 transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm mb-1">Total Pesanan</p>
                                <h3 class="text-3xl font-bold text-gray-800"><?php echo $total_pesanan; ?></h3>
                                <p class="text-xs text-gray-500 mt-1">Semua pesanan</p>
                            </div>
                            <div class="bg-blue-100 rounded-full p-4">
                                <i class="fas fa-shopping-cart text-blue-500 text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Total Pendapatan -->
                    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 transform hover:scale-105 transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm mb-1">Total Pendapatan</p>
                                <h3 class="text-2xl font-bold text-gray-800"><?php echo format_rupiah($total_pendapatan); ?></h3>
                                <p class="text-xs text-gray-500 mt-1">Pesanan selesai</p>
                            </div>
                            <div class="bg-green-100 rounded-full p-4">
                                <i class="fas fa-money-bill-wave text-green-500 text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Total Menu -->
                    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 transform hover:scale-105 transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm mb-1">Total Menu</p>
                                <h3 class="text-3xl font-bold text-gray-800"><?php echo $total_menu; ?></h3>
                                <p class="text-xs text-gray-500 mt-1">Item tersedia</p>
                            </div>
                            <div class="bg-purple-100 rounded-full p-4">
                                <i class="fas fa-utensils text-purple-500 text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Total Ulasan -->
                    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500 transform hover:scale-105 transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm mb-1">Total Ulasan</p>
                                <h3 class="text-3xl font-bold text-gray-800"><?php echo $total_ulasan; ?></h3>
                                <p class="text-xs text-gray-500 mt-1">Semua ulasan</p>
                            </div>
                            <div class="bg-yellow-100 rounded-full p-4">
                                <i class="fas fa-star text-yellow-500 text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pesanan Terbaru -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-clock mr-2 text-red-600"></i>Pesanan Terbaru
                    </h3>
                    
                    <?php
                    $query_recent = "SELECT p.*, 
                                           GROUP_CONCAT(m.nama_menu SEPARATOR ', ') as menu_items
                                    FROM pesanan p
                                    LEFT JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
                                    LEFT JOIN menu m ON dp.id_menu = m.id_menu
                                    GROUP BY p.id_pesanan
                                    ORDER BY p.created_at DESC
                                    LIMIT 10";
                    $recent_orders = $conn->query($query_recent);
                    ?>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Pelanggan</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Menu</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jenis</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if ($recent_orders->num_rows > 0): ?>
                                    <?php while ($order = $recent_orders->fetch_assoc()): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm">#<?php echo $order['id_pesanan']; ?></td>
                                            <td class="px-4 py-3 text-sm font-medium"><?php echo $order['nama_pelanggan']; ?></td>
                                            <td class="px-4 py-3 text-sm text-gray-600"><?php echo $order['menu_items'] ? substr($order['menu_items'], 0, 30) . '...' : '-'; ?></td>
                                            <td class="px-4 py-3 text-sm">
                                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                                                    <?php echo $order['jenis_pemesanan']; ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-sm font-semibold"><?php echo format_rupiah($order['total_bayar']); ?></td>
                                            <td class="px-4 py-3 text-sm">
                                                <?php
                                                $status_class = '';
                                                switch($order['status']) {
                                                    case 'Diproses':
                                                        $status_class = 'bg-yellow-100 text-yellow-800';
                                                        break;
                                                    case 'Selesai':
                                                        $status_class = 'bg-green-100 text-green-800';
                                                        break;
                                                    case 'Dibatalkan':
                                                        $status_class = 'bg-red-100 text-red-800';
                                                        break;
                                                }
                                                ?>
                                                <span class="px-2 py-1 rounded text-xs <?php echo $status_class; ?>">
                                                    <?php echo $order['status']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                            <i class="fas fa-inbox text-4xl mb-2"></i>
                                            <p>Belum ada pesanan</p>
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