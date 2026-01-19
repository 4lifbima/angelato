<?php
// admin/ulasan.php
require_once '../config/database.php';
check_admin_login();

// Handle Hapus Ulasan
if (isset($_GET['hapus'])) {
    $id_ulasan = clean_input($_GET['hapus']);
    
    $query = "DELETE FROM ulasan WHERE id_ulasan = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_ulasan);
    
    if ($stmt->execute()) {
        set_alert('success', 'Ulasan berhasil dihapus!');
    } else {
        set_alert('error', 'Gagal menghapus ulasan!');
    }
    header("Location: ulasan.php");
    exit();
}

// Get filter parameters
$rating_filter = isset($_GET['rating']) ? clean_input($_GET['rating']) : '';
$tanggal_filter = isset($_GET['tanggal']) ? clean_input($_GET['tanggal']) : '';

// Get statistik ulasan
$total_ulasan = $conn->query("SELECT COUNT(*) as total FROM ulasan")->fetch_assoc()['total'];
$rating_summary = $conn->query("SELECT 
    AVG(rating) as rata_rata,
    SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as bintang_5,
    SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as bintang_4,
    SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as bintang_3,
    SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as bintang_2,
    SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as bintang_1
    FROM ulasan")->fetch_assoc();

// Get ulasan dengan filter
$query = "SELECT u.*, p.nama_pelanggan, p.nomor_telepon, p.id_pesanan, p.jenis_pemesanan
          FROM ulasan u
          JOIN pesanan p ON u.id_pesanan = p.id_pesanan
          WHERE 1=1";

if ($rating_filter) {
    $query .= " AND u.rating = '$rating_filter'";
}
if ($tanggal_filter) {
    $query .= " AND DATE(u.created_at) = '$tanggal_filter'";
}

$query .= " ORDER BY u.created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Ulasan - Angelato</title>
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
                <a href="ulasan.php" class="flex items-center px-6 py-3 bg-red-700 border-l-4 border-white">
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
            <!-- Header -->
            <div class="bg-white shadow-md p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Kelola Ulasan</h2>
                        <p class="text-gray-600 text-sm">Manajemen Ulasan & Rating Pelanggan</p>
                    </div>
                    <!-- Hamburger Button -->
                    <button id="hamburger" class="md:hidden text-gray-700 focus:outline-none z-40">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <?php show_alert(); ?>

                <!-- Statistik Rating -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <!-- Total Ulasan -->
                    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm mb-1">Total Ulasan</p>
                                <h3 class="text-4xl font-bold text-gray-800"><?php echo $total_ulasan; ?></h3>
                                <p class="text-xs text-gray-500 mt-1">Semua ulasan</p>
                            </div>
                            <div class="bg-yellow-100 rounded-full p-4">
                                <i class="fas fa-comments text-yellow-500 text-3xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Rating Rata-rata -->
                    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm mb-1">Rating Rata-rata</p>
                                <h3 class="text-4xl font-bold text-orange-600">
                                    <?php echo number_format($rating_summary['rata_rata'], 1); ?>
                                </h3>
                                <div class="text-yellow-500 text-lg mt-1">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star<?php echo $i <= round($rating_summary['rata_rata']) ? '' : ' text-gray-300'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="bg-orange-100 rounded-full p-4">
                                <i class="fas fa-chart-line text-orange-500 text-3xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Distribusi Rating -->
                    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
                        <p class="text-gray-600 text-sm font-semibold mb-3">Distribusi Rating</p>
                        <?php for($i = 5; $i >= 1; $i--): ?>
                            <?php 
                            $count = $rating_summary["bintang_$i"];
                            $percent = $total_ulasan > 0 ? ($count / $total_ulasan) * 100 : 0;
                            ?>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-sm w-12 font-semibold text-gray-700"><?php echo $i; ?> <i class="fas fa-star text-yellow-500 text-xs"></i></span>
                                <div class="flex-1 bg-gray-200 rounded-full h-3 overflow-hidden">
                                    <div class="bg-gradient-to-r from-yellow-400 to-orange-500 h-full transition-all duration-500" style="width: <?php echo $percent; ?>%"></div>
                                </div>
                                <span class="text-sm w-12 text-right font-semibold text-gray-700"><?php echo $count; ?></span>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Filter -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-filter text-red-600 mr-2"></i>Filter Ulasan
                    </h3>
                    <form method="GET" class="flex flex-col md:flex-row gap-4">
                        <select name="rating" 
                                class="flex-1 px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-red-500">
                            <option value="">Semua Rating</option>
                            <option value="5" <?php echo $rating_filter == '5' ? 'selected' : ''; ?>>⭐⭐⭐⭐⭐ (5 Bintang)</option>
                            <option value="4" <?php echo $rating_filter == '4' ? 'selected' : ''; ?>>⭐⭐⭐⭐ (4 Bintang)</option>
                            <option value="3" <?php echo $rating_filter == '3' ? 'selected' : ''; ?>>⭐⭐⭐ (3 Bintang)</option>
                            <option value="2" <?php echo $rating_filter == '2' ? 'selected' : ''; ?>>⭐⭐ (2 Bintang)</option>
                            <option value="1" <?php echo $rating_filter == '1' ? 'selected' : ''; ?>>⭐ (1 Bintang)</option>
                        </select>
                        <input type="date" name="tanggal" value="<?php echo $tanggal_filter; ?>"
                               class="flex-1 px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-red-500">
                        <button type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg transition font-semibold whitespace-nowrap">
                            <i class="fas fa-search mr-2"></i>Filter
                        </button>
                        <a href="ulasan.php" 
                           class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-8 py-3 rounded-lg transition font-semibold whitespace-nowrap text-center">
                            <i class="fas fa-redo mr-2"></i>Reset
                        </a>
                    </form>
                </div>

                <!-- Daftar Ulasan -->
                <div class="grid grid-cols-1 gap-6">
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($ulasan = $result->fetch_assoc()): ?>
                            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition-shadow duration-300">
                                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
                                    <div class="mb-3 md:mb-0">
                                        <h3 class="text-xl font-bold text-gray-800 flex items-center">
                                            <i class="fas fa-user-circle text-red-600 mr-2"></i>
                                            <?php echo $ulasan['nama_pelanggan']; ?>
                                        </h3>
                                        <div class="flex flex-wrap gap-2 mt-2">
                                            <span class="text-sm text-gray-600 flex items-center">
                                                <i class="fas fa-phone mr-1"></i>
                                                <?php echo $ulasan['nomor_telepon']; ?>
                                            </span>
                                            <span class="text-sm text-gray-600 flex items-center">
                                                <i class="fas fa-receipt mr-1"></i>
                                                Pesanan #<?php echo $ulasan['id_pesanan']; ?>
                                            </span>
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                                                <?php echo $ulasan['jenis_pemesanan']; ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="text-yellow-500 text-2xl">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star<?php echo $i <= $ulasan['rating'] ? '' : ' text-gray-300'; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="text-2xl font-bold text-orange-600"><?php echo $ulasan['rating']; ?>/5</span>
                                    </div>
                                </div>

                                <div class="mb-4 p-4 bg-gray-50 rounded-lg border-l-4 border-orange-500">
                                    <p class="text-gray-700 leading-relaxed">
                                        <i class="fas fa-quote-left text-orange-500 mr-2"></i>
                                        <?php echo $ulasan['komentar']; ?>
                                        <i class="fas fa-quote-right text-orange-500 ml-2"></i>
                                    </p>
                                </div>

                                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                                    <div class="text-sm text-gray-500 flex items-center mb-2 md:mb-0">
                                        <i class="fas fa-calendar-alt mr-2"></i>
                                        <?php echo date('d F Y, H:i', strtotime($ulasan['created_at'])); ?> WIB
                                    </div>
                                    <div class="flex gap-2">
                                        <button onclick='viewDetail(<?php echo json_encode($ulasan); ?>)' 
                                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition font-semibold">
                                            <i class="fas fa-eye mr-2"></i>Detail
                                        </button>
                                        <a href="?hapus=<?php echo $ulasan['id_ulasan']; ?>" 
                                           onclick="return confirm('Yakin ingin menghapus ulasan ini?')"
                                           class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition font-semibold">
                                            <i class="fas fa-trash mr-2"></i>Hapus
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                            <i class="fas fa-comment-slash text-6xl text-gray-300 mb-4"></i>
                            <h3 class="text-2xl font-bold text-gray-700 mb-2">Tidak Ada Ulasan</h3>
                            <p class="text-gray-500">Belum ada ulasan yang sesuai dengan filter</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Ulasan -->
    <div id="modalDetail" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl p-6 max-w-2xl w-full max-h-screen overflow-y-auto">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-star text-yellow-500 mr-2"></i>Detail Ulasan
                </h3>
                <button onclick="document.getElementById('modalDetail').classList.add('hidden')"
                        class="text-gray-400 hover:text-gray-600 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="detail_content" class="space-y-4">
                <!-- Content will be loaded by JavaScript -->
            </div>
        </div>
    </div>

    <?php include 'includes/modal-keluar.php'; ?>

    <script>
        // Hamburger Menu Toggle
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

        // View Detail Ulasan
        function viewDetail(ulasan) {
            const stars = '⭐'.repeat(ulasan.rating);
            
            const content = `
                <div class="bg-gradient-to-r from-orange-50 to-yellow-50 rounded-xl p-6 mb-4">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="text-2xl font-bold text-gray-800 mb-1">
                                <i class="fas fa-user-circle text-red-600 mr-2"></i>
                                ${ulasan.nama_pelanggan}
                            </h4>
                            <p class="text-gray-600 flex items-center">
                                <i class="fas fa-phone mr-2"></i>
                                ${ulasan.nomor_telepon}
                            </p>
                        </div>
                        <div class="text-center">
                            <div class="text-yellow-500 text-3xl mb-2">${stars}</div>
                            <span class="text-3xl font-bold text-orange-600">${ulasan.rating}/5</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-3 mb-4">
                    <div class="flex items-start">
                        <div class="bg-blue-100 rounded-full p-2 mr-3">
                            <i class="fas fa-receipt text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">ID Pesanan</p>
                            <p class="font-semibold text-gray-800">#${ulasan.id_pesanan}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-purple-100 rounded-full p-2 mr-3">
                            <i class="fas fa-utensils text-purple-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Jenis Pemesanan</p>
                            <p class="font-semibold text-gray-800">${ulasan.jenis_pemesanan}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-green-100 rounded-full p-2 mr-3">
                            <i class="fas fa-calendar-alt text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Tanggal Ulasan</p>
                            <p class="font-semibold text-gray-800">${new Date(ulasan.created_at).toLocaleString('id-ID', {
                                day: 'numeric',
                                month: 'long',
                                year: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            })} WIB</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-xl p-6 border-l-4 border-orange-500">
                    <h5 class="font-bold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-comment-dots text-orange-500 mr-2"></i>
                        Komentar Pelanggan
                    </h5>
                    <p class="text-gray-700 leading-relaxed text-justify">
                        <i class="fas fa-quote-left text-orange-400 mr-2"></i>
                        ${ulasan.komentar}
                        <i class="fas fa-quote-right text-orange-400 ml-2"></i>
                    </p>
                </div>
            `;
            
            document.getElementById('detail_content').innerHTML = content;
            document.getElementById('modalDetail').classList.remove('hidden');
        }
    </script>
</body>
</html>