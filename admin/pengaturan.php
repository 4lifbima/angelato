<?php
// admin/pengaturan.php
require_once '../config/database.php';
check_admin_login();

// Handle update pengaturan
if (isset($_POST['update_pengaturan'])) {
    $nama_restoran = clean_input($_POST['nama_restoran']);
    
    // Update nama restoran
    $query = "UPDATE pengaturan SET nilai = ? WHERE kunci = 'nama_restoran'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $nama_restoran);
    
    if ($stmt->execute()) {
        set_alert('success', 'Pengaturan berhasil disimpan!');
    } else {
        set_alert('error', 'Gagal menyimpan pengaturan!');
    }
    header("Location: pengaturan.php");
    exit();
}

// Get current settings
$nama_restoran = get_setting('nama_restoran');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - <?php echo $nama_restoran; ?></title>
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
                        <?php echo $nama_restoran; ?>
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
                <a href="laporan.php" class="flex items-center px-6 py-3 hover:bg-red-700 transition">
                    <i class="fas fa-file-alt w-6"></i>
                    <span class="ml-3">Laporan</span>
                </a>
                <a href="pengaturan.php" class="flex items-center px-6 py-3 bg-red-700 border-l-4 border-white">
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
                        <h2 class="text-2xl font-bold text-gray-800">Pengaturan</h2>
                        <p class="text-gray-600 text-sm">Kelola pengaturan restoran</p>
                    </div>
                    <!-- Hamburger Button -->
                    <button id="hamburger" class="md:hidden text-gray-700 focus:outline-none z-40">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <?php show_alert(); ?>
                
                <!-- Pengaturan Form -->
                <div class="bg-white rounded-xl shadow-lg p-6 max-w-2xl">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-store mr-2 text-red-600"></i>Informasi Restoran
                    </h3>
                    
                    <form method="POST" action="">
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                <i class="fas fa-signature mr-2"></i>Nama Restoran
                            </label>
                            <input type="text" name="nama_restoran" value="<?php echo htmlspecialchars($nama_restoran); ?>" required
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-red-500 transition text-lg"
                                   placeholder="Masukkan nama restoran">
                            <p class="text-gray-500 text-sm mt-2">
                                <i class="fas fa-info-circle mr-1"></i>Nama ini akan ditampilkan di semua halaman website
                            </p>
                        </div>
                        
                        <div class="flex gap-4">
                            <button type="submit" name="update_pengaturan"
                                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition transform hover:scale-105">
                                <i class="fas fa-save mr-2"></i>Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Pelanggan Loyal Section -->
                <div class="bg-white rounded-xl shadow-lg p-6 max-w-4xl mt-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-users mr-2 text-green-600"></i>Pelanggan Loyal
                    </h3>
                    
                    <?php
                    $query_loyal = "SELECT * FROM pelanggan_loyal ORDER BY total_pembelian DESC LIMIT 20";
                    $result_loyal = $conn->query($query_loyal);
                    ?>
                    
                    <?php if ($result_loyal && $result_loyal->num_rows > 0): ?>
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No. Telepon</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total Pembelian</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <?php while ($pelanggan = $result_loyal->fetch_assoc()): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm font-medium"><?php echo $pelanggan['nama']; ?></td>
                                            <td class="px-4 py-3 text-sm"><?php echo $pelanggan['nomor_telepon']; ?></td>
                                            <td class="px-4 py-3 text-sm">
                                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-semibold">
                                                    <?php echo $pelanggan['total_pembelian']; ?>x
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-sm">
                                                <?php if ($pelanggan['total_pembelian'] >= 5): ?>
                                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                        <i class="fas fa-star mr-1"></i>Dapat Diskon 5%
                                                    </span>
                                                <?php else: ?>
                                                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs">
                                                        <?php echo 5 - $pelanggan['total_pembelian']; ?>x lagi untuk diskon
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-users text-4xl mb-2"></i>
                            <p>Belum ada data pelanggan loyal</p>
                        </div>
                    <?php endif; ?>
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
