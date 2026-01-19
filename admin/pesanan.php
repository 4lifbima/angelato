<?php
// admin/pesanan.php
require_once '../config/database.php';
check_admin_login();

// Handle Update Status
if (isset($_POST['update_status'])) {
    $id_pesanan = clean_input($_POST['id_pesanan']);
    $status = clean_input($_POST['status']);
    
    // Cek status sebelumnya
    $check_query = "SELECT status FROM pesanan WHERE id_pesanan = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("i", $id_pesanan);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $current_order = $check_result->fetch_assoc();
    $old_status = $current_order['status'];
    
    // Update status pesanan
    $query = "UPDATE pesanan SET status = ? WHERE id_pesanan = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $status, $id_pesanan);
    
    if ($stmt->execute()) {
        // Kurangi stok hanya jika status berubah MENJADI "Selesai" (dari status lain)
        if ($status == 'Selesai' && $old_status != 'Selesai') {
            // Ambil semua item dari detail_pesanan
            $detail_query = "SELECT id_menu, jumlah FROM detail_pesanan WHERE id_pesanan = ?";
            $detail_stmt = $conn->prepare($detail_query);
            $detail_stmt->bind_param("i", $id_pesanan);
            $detail_stmt->execute();
            $detail_result = $detail_stmt->get_result();
            
            while ($item = $detail_result->fetch_assoc()) {
                // Kurangi stok menu
                $update_stok_query = "UPDATE menu SET 
                    stok = stok - ?, 
                    status = CASE WHEN (stok - ?) <= 0 THEN 'Habis' ELSE 'Tersedia' END 
                    WHERE id_menu = ?";
                $stok_stmt = $conn->prepare($update_stok_query);
                $stok_stmt->bind_param("iii", $item['jumlah'], $item['jumlah'], $item['id_menu']);
                $stok_stmt->execute();
            }
        }
        
        // Kembalikan stok jika status berubah DARI "Selesai" ke status lain
        if ($old_status == 'Selesai' && $status != 'Selesai') {
            // Ambil semua item dari detail_pesanan
            $detail_query = "SELECT id_menu, jumlah FROM detail_pesanan WHERE id_pesanan = ?";
            $detail_stmt = $conn->prepare($detail_query);
            $detail_stmt->bind_param("i", $id_pesanan);
            $detail_stmt->execute();
            $detail_result = $detail_stmt->get_result();
            
            while ($item = $detail_result->fetch_assoc()) {
                // Tambah kembali stok menu
                $update_stok_query = "UPDATE menu SET 
                    stok = stok + ?, 
                    status = 'Tersedia' 
                    WHERE id_menu = ?";
                $stok_stmt = $conn->prepare($update_stok_query);
                $stok_stmt->bind_param("ii", $item['jumlah'], $item['id_menu']);
                $stok_stmt->execute();
            }
        }
        
        set_alert('success', 'Status pesanan berhasil diupdate!');
    } else {
        set_alert('error', 'Gagal mengupdate status!');
    }
    header("Location: pesanan.php");
    exit();
}

// Handle Hapus Pesanan
if (isset($_GET['hapus'])) {
    $id_pesanan = clean_input($_GET['hapus']);
    
    $query = "DELETE FROM pesanan WHERE id_pesanan = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_pesanan);
    
    if ($stmt->execute()) {
        set_alert('success', 'Pesanan berhasil dihapus!');
    } else {
        set_alert('error', 'Gagal menghapus pesanan!');
    }
    header("Location: pesanan.php");
    exit();
}

// Get filter
$status_filter = isset($_GET['status']) ? clean_input($_GET['status']) : '';
$tanggal_filter = isset($_GET['tanggal']) ? clean_input($_GET['tanggal']) : '';

// Get pesanan
$query = "SELECT p.*, 
                 GROUP_CONCAT(CONCAT(m.nama_menu, ' (', dp.jumlah, 'x)') SEPARATOR ', ') as menu_items,
                 GROUP_CONCAT(m.kategori SEPARATOR ', ') as kategori_items,
                 MAX(pb.metode) as metode_pembayaran
          FROM pesanan p
          LEFT JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
          LEFT JOIN menu m ON dp.id_menu = m.id_menu
          LEFT JOIN pembayaran pb ON p.id_pesanan = pb.id_pesanan
          WHERE 1=1";

if ($status_filter) {
    $query .= " AND p.status = '$status_filter'";
}
if ($tanggal_filter) {
    $query .= " AND DATE(p.created_at) = '$tanggal_filter'";
}

$query .= " GROUP BY p.id_pesanan ORDER BY p.created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Angelato</title>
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
                <a href="pesanan.php" class="flex items-center px-6 py-3 bg-red-700 border-l-4 border-white">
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
                        <h2 class="text-2xl font-bold text-gray-800">Kelola Pesanan</h2>
                        <p class="text-gray-600 text-sm">Manajemen Pesanan Pelanggan</p>
                    </div>
                    <!-- Hamburger Button -->
                    <button id="hamburger" class="md:hidden text-gray-700 focus:outline-none z-40">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <?php show_alert(); ?>

                <!-- Filter -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <form method="GET" class="flex flex-col md:flex-row gap-4">
                        <select name="status" 
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                            <option value="">Semua Status</option>
                            <option value="Diproses" <?php echo $status_filter == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                            <option value="Selesai" <?php echo $status_filter == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                            <option value="Dibatalkan" <?php echo $status_filter == 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                        </select>
                        <input type="date" name="tanggal" value="<?php echo $tanggal_filter; ?>"
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        <button type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition whitespace-nowrap">
                            <i class="fas fa-filter mr-2"></i>Filter
                        </button>
                    </form>
                </div>

                <!-- Table Pesanan -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-red-600 text-white">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Pelanggan</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Menu</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Jenis</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Total</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Pembayaran</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($pesanan = $result->fetch_assoc()): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 font-semibold">#<?php echo $pesanan['id_pesanan']; ?></td>
                                            <td class="px-4 py-3">
                                                <div class="font-medium"><?php echo $pesanan['nama_pelanggan']; ?></div>
                                                <div class="text-xs text-gray-600"><?php echo $pesanan['nomor_telepon']; ?></div>
                                                <div class="text-xs text-gray-500"><?php echo date('d/m/Y H:i', strtotime($pesanan['created_at'])); ?></div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="text-sm max-w-xs"><?php echo $pesanan['menu_items']; ?></div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                                                    <?php echo $pesanan['jenis_pemesanan']; ?>
                                                </span>
                                                <?php if ($pesanan['nomor_meja']): ?>
                                                    <div class="text-xs text-gray-600 mt-1">Meja: <?php echo $pesanan['nomor_meja']; ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-4 py-3 font-semibold"><?php echo format_rupiah($pesanan['total_bayar']); ?></td>
                                            <td class="px-4 py-3">
                                                <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs">
                                                    <?php echo $pesanan['metode_pembayaran']; ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-3">
                                                <form method="POST" action="" class="inline">
                                                    <input type="hidden" name="id_pesanan" value="<?php echo $pesanan['id_pesanan']; ?>">
                                                    <input type="hidden" name="update_status" value="1">
                                                    <select name="status" onchange="this.form.submit()"
                                                            class="px-2 py-1 border rounded text-sm <?php 
                                                            echo $pesanan['status'] == 'Diproses' ? 'bg-yellow-100 text-yellow-800 border-yellow-300' : 
                                                                 ($pesanan['status'] == 'Selesai' ? 'bg-green-100 text-green-800 border-green-300' : 
                                                                  'bg-red-100 text-red-800 border-red-300'); ?>">
                                                        <option value="Diproses" <?php echo $pesanan['status'] == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                                                        <option value="Selesai" <?php echo $pesanan['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                                                        <option value="Dibatalkan" <?php echo $pesanan['status'] == 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td class="px-4 py-3">
                                                <button onclick='viewDetail(<?php echo json_encode($pesanan); ?>)' 
                                                        class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm mr-2">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <a href="?hapus=<?php echo $pesanan['id_pesanan']; ?>" 
                                                   onclick="return confirm('Yakin ingin menghapus pesanan ini?')"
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
                                            <p>Tidak ada pesanan</p>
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

    <!-- Modal Detail -->
    <div id="modalDetail" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl p-6 max-w-2xl w-full max-h-screen overflow-y-auto">
            <h3 class="text-2xl font-bold mb-4">Detail Pesanan <span id="detail_id"></span></h3>
            <div id="detail_content" class="space-y-4">
                <!-- Content will be loaded by JavaScript -->
            </div>
            <button onclick="document.getElementById('modalDetail').classList.add('hidden')"
                    class="mt-4 w-full bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg transition">
                Tutup
            </button>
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

        function viewDetail(pesanan) {
            document.getElementById('detail_id').textContent = '#' + pesanan.id_pesanan;
            
            let statusClass = '';
            switch(pesanan.status) {
                case 'Diproses':
                    statusClass = 'bg-yellow-100 text-yellow-800';
                    break;
                case 'Selesai':
                    statusClass = 'bg-green-100 text-green-800';
                    break;
                case 'Dibatalkan':
                    statusClass = 'bg-red-100 text-red-800';
                    break;
            }
            
            const content = `
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-1"><strong>Nama Pelanggan:</strong></p>
                        <p class="text-lg font-semibold">${pesanan.nama_pelanggan}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1"><strong>Nomor Telepon:</strong></p>
                        <p class="text-lg font-semibold">${pesanan.nomor_telepon}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1"><strong>Jenis Pemesanan:</strong></p>
                        <p><span class="px-3 py-1 bg-blue-100 text-blue-800 rounded">${pesanan.jenis_pemesanan}</span></p>
                    </div>
                    ${pesanan.nomor_meja ? `
                    <div>
                        <p class="text-sm text-gray-600 mb-1"><strong>Nomor Meja:</strong></p>
                        <p class="text-lg font-semibold">${pesanan.nomor_meja}</p>
                    </div>` : ''}
                    <div>
                        <p class="text-sm text-gray-600 mb-1"><strong>Status:</strong></p>
                        <p><span class="px-3 py-1 rounded ${statusClass}">${pesanan.status}</span></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1"><strong>Metode Pembayaran:</strong></p>
                        <p><span class="px-3 py-1 bg-purple-100 text-purple-800 rounded">${pesanan.metode_pembayaran}</span></p>
                    </div>
                </div>
                
                <div class="mt-4 border-t pt-4">
                    <p class="text-sm text-gray-600 mb-2"><strong>Menu:</strong></p>
                    <p class="text-gray-800">${pesanan.menu_items}</p>
                </div>
                
                <div class="mt-4 border-t pt-4">
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-semibold">Rp ${parseFloat(pesanan.total_harga).toLocaleString('id-ID')}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">PPN (10%):</span>
                            <span class="font-semibold">Rp ${parseFloat(pesanan.ppn).toLocaleString('id-ID')}</span>
                        </div>
                        <div class="flex justify-between text-xl font-bold text-red-600 border-t pt-2">
                            <span>Total Bayar:</span>
                            <span>Rp ${parseFloat(pesanan.total_bayar).toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 text-sm text-gray-500">
                    <i class="fas fa-calendar mr-1"></i>
                    Dibuat: ${new Date(pesanan.created_at).toLocaleString('id-ID')}
                </div>
            `;
            
            document.getElementById('detail_content').innerHTML = content;
            document.getElementById('modalDetail').classList.remove('hidden');
        }
    </script>
</body>
</html>