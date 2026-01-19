<?php
// customer/index.php
require_once '../config/database.php';

// Handle add to cart
if (isset($_POST['add_to_cart'])) {
    $id_menu = clean_input($_POST['id_menu']);
    $jumlah = clean_input($_POST['jumlah']);
    $session_id = get_session_id();
    
    // Cek stok
    $query_stok = "SELECT stok, status FROM menu WHERE id_menu = ?";
    $stmt = $conn->prepare($query_stok);
    $stmt->bind_param("i", $id_menu);
    $stmt->execute();
    $menu = $stmt->get_result()->fetch_assoc();
    
    if ($menu['status'] == 'Habis' || $menu['stok'] < $jumlah) {
        set_alert('error', 'Stok tidak mencukupi!');
    } else {
        // Cek apakah sudah ada di keranjang
        $query_check = "SELECT * FROM keranjang WHERE session_id = ? AND id_menu = ?";
        $stmt = $conn->prepare($query_check);
        $stmt->bind_param("si", $session_id, $id_menu);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update jumlah
            $query = "UPDATE keranjang SET jumlah = jumlah + ? WHERE session_id = ? AND id_menu = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("isi", $jumlah, $session_id, $id_menu);
        } else {
            // Insert baru
            $query = "INSERT INTO keranjang (session_id, id_menu, jumlah) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sii", $session_id, $id_menu, $jumlah);
        }
        
        if ($stmt->execute()) {
            set_alert('success', 'Berhasil ditambahkan ke keranjang!');
        }
    }
    header("Location: index.php");
    exit();
}

// Get menu with filters
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$kategori_filter = isset($_GET['kategori']) ? clean_input($_GET['kategori']) : '';

$query = "SELECT * FROM menu WHERE status = 'Tersedia'";
if ($search) {
    $query .= " AND nama_menu LIKE '%$search%'";
}
if ($kategori_filter) {
    $query .= " AND kategori = '$kategori_filter'";
}
$query .= " ORDER BY kategori, nama_menu";

$result = $conn->query($query);
$cart_count = get_cart_count();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - <?php echo get_setting('nama_restoran'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .menu-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-orange-50 to-amber-50 min-h-screen">
    <!-- Header -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-8">
                    <h1 class="text-3xl font-bold text-orange-600">
                        <div class="flex items-center">
                            <i class="fas fa-utensils mr-2 bg-orange-600 text-fs text-white px-2 py-2 rounded-xl"></i>
                            <?php echo get_setting('nama_restoran'); ?>
                        </div>
                    </h1>
                    <div class="hidden md:flex space-x-6">
                        <a href="index.php" class="text-orange-600 font-semibold hover:text-orange-700 transition border-b-2 border-orange-600">
                            <i class="fas fa-home mr-1"></i>Beranda
                        </a>
                        <a href="riwayat.php" class="text-gray-700 hover:text-orange-600 transition">
                            <i class="fas fa-history mr-1"></i>Riwayat & Feedback
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="keranjang.php" class="relative bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-full transition transform hover:scale-105">
                        <i class="fas fa-shopping-cart mr-2"></i>Keranjang
                        <?php if ($cart_count > 0): ?>
                            <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold rounded-full h-6 w-6 flex items-center justify-center">
                                <?php echo $cart_count; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <a href="../login.php" class="hidden md:block text-gray-600 hover:text-orange-600 transition">
                        <i class="fas fa-user-shield mr-1"></i>Admin
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <?php show_alert(); ?>

        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-3xl p-8 md:p-12 mb-8 shadow-2xl">
            <div class="max-w-3xl">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">Selamat Datang di <?php echo get_setting('nama_restoran'); ?>! 🎉</h2>
                <p class="text-xl opacity-90 mb-6">Nikmati berbagai menu lezat kami dengan harga terjangkau. Pesan sekarang dan rasakan kelezatannya!</p>
                <div class="flex flex-wrap gap-4">
                    <div class="bg-white bg-opacity-20 px-6 py-3 rounded-full">
                        <i class="fas fa-star mr-2"></i>Rating 4.8/5
                    </div>
                    <div class="bg-white bg-opacity-20 px-6 py-3 rounded-full">
                        <i class="fas fa-clock mr-2"></i>Buka 08:00 - 22:00
                    </div>
                    <div class="bg-white bg-opacity-20 px-6 py-3 rounded-full">
                        <i class="fas fa-shipping-fast mr-2"></i>Fast Service
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
            <form method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" name="search" value="<?php echo $search; ?>" 
                               placeholder="Cari menu favorit Anda..."
                               class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 transition">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>
                <select name="kategori" 
                        class="px-6 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 transition">
                    <option value="">Semua Kategori</option>
                    <option value="Makanan" <?php echo $kategori_filter == 'Makanan' ? 'selected' : ''; ?>>🍴 Makanan</option>
                    <option value="Minuman" <?php echo $kategori_filter == 'Minuman' ? 'selected' : ''; ?>>🥤 Minuman</option>
                </select>
                <button type="submit" 
                        class="bg-orange-600 hover:bg-orange-700 text-white px-8 py-3 rounded-xl font-semibold transition transform hover:scale-105">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
            </form>
        </div>

        <!-- Menu Grid -->
        <h2 class="text-3xl font-bold text-gray-800 mb-6">
            <i class="fas fa-utensils text-orange-600 mr-2"></i>
            <?php echo $kategori_filter ? $kategori_filter : 'Semua Menu'; ?>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($menu = $result->fetch_assoc()): ?>
                    <div class="menu-card bg-white rounded-2xl overflow-hidden shadow-lg">
                        <div class="relative">
                            <img src="<?php echo $menu['foto_url']; ?>" 
                                 alt="<?php echo $menu['nama_menu']; ?>"
                                 class="w-full h-48 object-cover">
                            <div class="absolute top-3 right-3">
                                <span class="bg-<?php echo $menu['kategori'] == 'Makanan' ? 'orange' : 'blue'; ?>-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <?php echo $menu['kategori'] == 'Makanan' ? '🍴' : '🥤'; ?> <?php echo $menu['kategori']; ?>
                                </span>
                            </div>
                            <div class="absolute top-3 left-3">
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-check-circle mr-1"></i>Tersedia
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-5">
                            <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo $menu['nama_menu']; ?></h3>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-2xl font-bold text-orange-600">
                                    <?php echo format_rupiah($menu['harga']); ?>
                                </span>
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-box mr-1"></i>Stok: <?php echo $menu['stok']; ?>
                                </span>
                            </div>
                            
                            <form method="POST" action="" class="flex gap-2">
                                <input type="hidden" name="id_menu" value="<?php echo $menu['id_menu']; ?>">
                                <input type="number" name="jumlah" value="1" min="1" max="<?php echo $menu['stok']; ?>"
                                       class="w-20 px-3 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-orange-500 text-center">
                                <button type="submit" name="add_to_cart" 
                                        class="flex-1 bg-orange-600 hover:bg-orange-700 text-white font-semibold py-2 px-4 rounded-lg transition transform hover:scale-105">
                                    <i class="fas fa-cart-plus mr-2"></i>Tambah
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-20">
                    <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                    <p class="text-xl text-gray-500">Tidak ada menu yang ditemukan</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16 py-8">
        <div class="container mx-auto px-4 text-center">
            <h3 class="text-2xl font-bold mb-2">🍽️ <?php echo get_setting('nama_restoran'); ?></h3>
            <p class="text-gray-400 mb-4">Rumah Makan dengan Cita Rasa Terbaik</p>
            <div class="flex justify-center space-x-6 text-2xl">
                <a href="#" class="hover:text-orange-500 transition"><i class="fab fa-facebook"></i></a>
                <a href="#" class="hover:text-orange-500 transition"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-orange-500 transition"><i class="fab fa-whatsapp"></i></a>
            </div>
            <p class="text-gray-500 text-sm mt-4">© <?php echo date('Y'); ?> <?php echo get_setting('nama_restoran'); ?>. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>