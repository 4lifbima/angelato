<?php
// admin/menu.php
require_once '../config/database.php';
check_admin_login();

// Handle Tambah Menu
if (isset($_POST['tambah_menu'])) {
    $nama_menu = clean_input($_POST['nama_menu']);
    $kategori = clean_input($_POST['kategori']);
    $harga = clean_input($_POST['harga']);
    $harga_pokok = clean_input($_POST['harga_pokok']);
    $stok = clean_input($_POST['stok']);
    $foto_url = clean_input($_POST['foto_url']);
    
    $query = "INSERT INTO menu (nama_menu, kategori, harga, harga_pokok, stok, foto_url) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssddis", $nama_menu, $kategori, $harga, $harga_pokok, $stok, $foto_url);
    
    if ($stmt->execute()) {
        set_alert('success', 'Menu berhasil ditambahkan!');
    } else {
        set_alert('error', 'Gagal menambahkan menu!');
    }
    header("Location: menu.php");
    exit();
}

// Handle Edit Menu
if (isset($_POST['edit_menu'])) {
    $id_menu = clean_input($_POST['id_menu']);
    $nama_menu = clean_input($_POST['nama_menu']);
    $kategori = clean_input($_POST['kategori']);
    $harga = clean_input($_POST['harga']);
    $harga_pokok = clean_input($_POST['harga_pokok']);
    $stok = clean_input($_POST['stok']);
    $foto_url = clean_input($_POST['foto_url']);
    $status = clean_input($_POST['status']);
    
    $query = "UPDATE menu SET nama_menu=?, kategori=?, harga=?, harga_pokok=?, stok=?, foto_url=?, status=? WHERE id_menu=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssddissi", $nama_menu, $kategori, $harga, $harga_pokok, $stok, $foto_url, $status, $id_menu);
    
    if ($stmt->execute()) {
        set_alert('success', 'Menu berhasil diupdate!');
    } else {
        set_alert('error', 'Gagal mengupdate menu!');
    }
    header("Location: menu.php");
    exit();
}

// Handle Hapus Menu
if (isset($_GET['hapus'])) {
    $id_menu = clean_input($_GET['hapus']);
    
    $query = "DELETE FROM menu WHERE id_menu=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_menu);
    
    if ($stmt->execute()) {
        set_alert('success', 'Menu berhasil dihapus!');
    } else {
        set_alert('error', 'Gagal menghapus menu!');
    }
    header("Location: menu.php");
    exit();
}

// Get all menu
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$kategori_filter = isset($_GET['kategori']) ? clean_input($_GET['kategori']) : '';

$query = "SELECT * FROM menu WHERE 1=1";
if ($search) {
    $query .= " AND nama_menu LIKE '%$search%'";
}
if ($kategori_filter) {
    $query .= " AND kategori = '$kategori_filter'";
}
$query .= " ORDER BY created_at DESC";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Angelato</title>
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
                <a href="menu.php" class="flex items-center px-6 py-3 bg-red-700 border-l-4 border-white">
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
                    <i class="fas fa-chart-bar w-6"></i>
                    <span class="ml-3">Laporan</span>
                </a>
                <a href="pengaturan.php" class="flex items-center px-6 py-3 hover:bg-red-700 transition">
                    <i class="fas fa-cog w-6"></i>
                    <span class="ml-3">Pengaturan</span>
                </a>
                <hr class="my-4 border-red-500">
                <a href="#" onclick="document.getElementById('modalKeluar').classList.remove('hidden'); return false;" class="flex items-center px-6 py-3 hover:bg-red-700 transition">
                    <i class="fas fa-sign-out-alt w-6"></i>
                    <span class="ml-3">Keluar</span>
                </a>
            </nav>
        </div>
        
        <div id="overlay" class="fixed inset-0 z-20 bg-black bg-opacity-50 hidden transition-opacity duration-300 ease-in-out md:hidden"></div>

        <!-- Main Content -->
        <div class="flex-1 overflow-x-hidden overflow-y-auto md:ml-0">
            <div class="bg-white shadow-md p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Kelola Menu</h2>
                        <p class="text-gray-600 text-sm">Manajemen Menu Makanan & Minuman</p>
                    </div>
                    <!-- Hamburger Button -->
                    <button id="hamburger" class="md:hidden text-gray-700 focus:outline-none z-40">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <?php show_alert(); ?>

                <!-- Filter & Search -->
                <div class="bg-white rounded-xl shadow-lg p-4 md:p-6 mb-6">
                    <div class="flex flex-col gap-3">
                        <!-- Form Search & Filter -->
                        <form method="GET" class="w-full">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                                <!-- Input Search -->
                                <div class="sm:col-span-2 lg:col-span-5">
                                    <input type="text" name="search" value="<?php echo $search; ?>" 
                                           placeholder="Cari menu..."
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-sm">
                                </div>
                                
                                <!-- Select Kategori -->
                                <div class="sm:col-span-1 lg:col-span-4">
                                    <select name="kategori" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-sm">
                                        <option value="">Semua Kategori</option>
                                        <option value="Makanan" <?php echo $kategori_filter == 'Makanan' ? 'selected' : ''; ?>>Makanan</option>
                                        <option value="Minuman" <?php echo $kategori_filter == 'Minuman' ? 'selected' : ''; ?>>Minuman</option>
                                    </select>
                                </div>
                                
                                <!-- Button Search -->
                                <div class="sm:col-span-1 lg:col-span-3">
                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg transition text-sm font-medium">
                                        <i class="fas fa-search mr-2"></i>
                                        <span class="hidden sm:inline">Cari</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        <!-- Button Tambah Menu -->
                        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" 
                                class="w-full sm:w-auto bg-red-600 hover:bg-red-700 text-white px-6 py-2.5 rounded-lg transition text-sm font-medium">
                            <i class="fas fa-plus mr-2"></i>Tambah Menu Baru
                        </button>
                    </div>
                </div>

                <!-- Table Menu -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-red-600 text-white">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Foto</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Nama Menu</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Kategori</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Harga Jual</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Harga Pokok</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Stok</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($menu = $result->fetch_assoc()): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3">
                                                <img src="<?php echo $menu['foto_url']; ?>" 
                                                     alt="<?php echo $menu['nama_menu']; ?>"
                                                     class="w-16 h-16 object-cover rounded-lg">
                                            </td>
                                            <td class="px-4 py-3 font-medium"><?php echo $menu['nama_menu']; ?></td>
                                            <td class="px-4 py-3">
                                                <span class="px-2 py-1 <?php echo $menu['kategori'] == 'Makanan' ? 'bg-orange-100 text-orange-800' : 'bg-blue-100 text-blue-800'; ?> rounded text-xs">
                                                    <?php echo $menu['kategori']; ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 font-semibold"><?php echo format_rupiah($menu['harga']); ?></td>
                                            <td class="px-4 py-3 text-gray-600"><?php echo format_rupiah($menu['harga_pokok']); ?></td>
                                            <td class="px-4 py-3"><?php echo $menu['stok']; ?></td>
                                            <td class="px-4 py-3">
                                                <span class="px-2 py-1 <?php echo $menu['status'] == 'Tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?> rounded text-xs">
                                                    <?php echo $menu['status']; ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-3">
                                                <button onclick='editMenu(<?php echo json_encode($menu); ?>)' 
                                                        class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded mr-2 text-sm">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="?hapus=<?php echo $menu['id_menu']; ?>" 
                                                   onclick="return confirm('Yakin ingin menghapus menu ini?')"
                                                   class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm inline-block">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                            <i class="fas fa-inbox text-4xl mb-2"></i>
                                            <p>Tidak ada menu</p>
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

    <!-- Modal Tambah Menu -->
    <div id="modalTambah" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl p-6 max-w-md w-full max-h-screen overflow-y-auto">
            <h3 class="text-xl font-bold mb-4">Tambah Menu Baru</h3>
            <form method="POST" action="">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Menu</label>
                    <input type="text" name="nama_menu" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                    <select name="kategori" required
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="Makanan">Makanan</option>
                        <option value="Minuman">Minuman</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Harga Jual</label>
                    <input type="number" name="harga" required min="0" step="0.01"
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Harga Pokok</label>
                    <input type="number" name="harga_pokok" required min="0" step="0.01"
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Stok</label>
                    <input type="number" name="stok" required min="0"
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">URL Foto</label>
                    <input type="text" name="foto_url" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                           placeholder="https://example.com/foto.jpg">
                </div>
                <div class="flex gap-2">
                    <button type="submit" name="tambah_menu" 
                            class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg transition">
                        Tambah
                    </button>
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')"
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Menu -->
    <div id="modalEdit" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl p-6 max-w-md w-full max-h-screen overflow-y-auto">
            <h3 class="text-xl font-bold mb-4">Edit Menu</h3>
            <form method="POST" action="">
                <input type="hidden" name="id_menu" id="edit_id_menu">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Menu</label>
                    <input type="text" name="nama_menu" id="edit_nama_menu" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                    <select name="kategori" id="edit_kategori" required
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="Makanan">Makanan</option>
                        <option value="Minuman">Minuman</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Harga Jual</label>
                    <input type="number" name="harga" id="edit_harga" required min="0" step="0.01"
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Harga Pokok</label>
                    <input type="number" name="harga_pokok" id="edit_harga_pokok" required min="0" step="0.01"
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Stok</label>
                    <input type="number" name="stok" id="edit_stok" required min="0"
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                    <select name="status" id="edit_status" required
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">URL Foto</label>
                    <input type="text" name="foto_url" id="edit_foto_url" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div class="flex gap-2">
                    <button type="submit" name="edit_menu" 
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg transition">
                        Update
                    </button>
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')"
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg transition">
                        Batal
                    </button>
                </div>
            </form>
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

        function editMenu(menu) {
            document.getElementById('edit_id_menu').value = menu.id_menu;
            document.getElementById('edit_nama_menu').value = menu.nama_menu;
            document.getElementById('edit_kategori').value = menu.kategori;
            document.getElementById('edit_harga').value = menu.harga;
            document.getElementById('edit_harga_pokok').value = menu.harga_pokok;
            document.getElementById('edit_stok').value = menu.stok;
            document.getElementById('edit_status').value = menu.status;
            document.getElementById('edit_foto_url').value = menu.foto_url;
            document.getElementById('modalEdit').classList.remove('hidden');
        }
    </script>
</body>
</html>