<?php
// customer/keranjang.php
require_once '../config/database.php';

$session_id = get_session_id();

// Handle update jumlah
if (isset($_POST['update_jumlah'])) {
    $id_keranjang = clean_input($_POST['id_keranjang']);
    $jumlah = clean_input($_POST['jumlah']);
    
    $query = "UPDATE keranjang SET jumlah = ? WHERE id_keranjang = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $jumlah, $id_keranjang);
    $stmt->execute();
    
    header("Location: keranjang.php");
    exit();
}

// Handle hapus item
if (isset($_GET['hapus'])) {
    $id_keranjang = clean_input($_GET['hapus']);
    
    $query = "DELETE FROM keranjang WHERE id_keranjang = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_keranjang);
    $stmt->execute();
    
    set_alert('success', 'Item berhasil dihapus dari keranjang!');
    header("Location: keranjang.php");
    exit();
}

// Handle checkout
if (isset($_POST['checkout'])) {
    $nama_pelanggan = clean_input($_POST['nama_pelanggan']);
    $nomor_telepon = clean_input($_POST['nomor_telepon']);
    $jenis_pemesanan = clean_input($_POST['jenis_pemesanan']);
    $nomor_meja = ($jenis_pemesanan == 'Dine-in') ? clean_input($_POST['nomor_meja']) : NULL;
    $metode_pembayaran = clean_input($_POST['metode_pembayaran']);
    
    // Get cart items
    $query = "SELECT k.*, m.nama_menu, m.harga, m.stok FROM keranjang k 
              JOIN menu m ON k.id_menu = m.id_menu 
              WHERE k.session_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
    $cart_items = $stmt->get_result();
    
    if ($cart_items->num_rows > 0) {
        // Hitung total
        $total_harga = 0;
        $items = [];
        
        while ($item = $cart_items->fetch_assoc()) {
            $subtotal = $item['harga'] * $item['jumlah'];
            $total_harga += $subtotal;
            $items[] = $item;
        }
        
        $ppn = $total_harga * 0.10;
        
        // Cek Loyalty Discount dari tabel pelanggan_loyal
        $order_count = get_customer_order_count($nomor_telepon, $nama_pelanggan);
        $diskon = 0;
        if ($order_count >= 5) {
            $diskon = $total_harga * 0.05;
        }
        
        $total_bayar = ($total_harga + $ppn) - $diskon;
        
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Insert pesanan
            $query = "INSERT INTO pesanan (nama_pelanggan, nomor_telepon, total_harga, ppn, diskon, total_bayar, jenis_pemesanan, nomor_meja) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssddddss", $nama_pelanggan, $nomor_telepon, $total_harga, $ppn, $diskon, $total_bayar, $jenis_pemesanan, $nomor_meja);
            $stmt->execute();
            $id_pesanan = $conn->insert_id;
            
            // Insert detail pesanan
            foreach ($items as $item) {
                $query = "INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("iiid", $id_pesanan, $item['id_menu'], $item['jumlah'], $item['harga']);
                $stmt->execute();
            }
            
            // Insert pembayaran
            $tanggal = date('Y-m-d');
            $query = "INSERT INTO pembayaran (id_pesanan, metode, jumlah, tanggal) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("isds", $id_pesanan, $metode_pembayaran, $total_bayar, $tanggal);
            $stmt->execute();
            
            // Hapus keranjang
            $query = "DELETE FROM keranjang WHERE session_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $session_id);
            $stmt->execute();
            
            // Update pelanggan loyal
            update_customer_loyalty($nomor_telepon, $nama_pelanggan);
            
            $conn->commit();
            
            // Kirim WhatsApp
            $message = "*STRUK PESANAN " . strtoupper(get_setting('nama_restoran')) . "*\n\n";
            $message .= "No. Pesanan: #$id_pesanan\n";
            $message .= "Nama: $nama_pelanggan\n";
            $message .= "Tanggal: " . date('d/m/Y H:i') . "\n\n";
            $message .= "--------------------------------\n";
            foreach ($items as $item) {
                $message .= $item['nama_menu'] . " x" . $item['jumlah'] . " = " . format_rupiah($item['harga'] * $item['jumlah']) . "\n";
            }
            $message .= "--------------------------------\n";
            $message .= "Subtotal: " . format_rupiah($total_harga) . "\n";
            $message .= "PPN (10%): " . format_rupiah($ppn) . "\n";
            if ($diskon > 0) {
                $message .= "Diskon Loyalty (5%): -" . format_rupiah($diskon) . "\n";
            }
            $message .= "*Total Bayar: " . format_rupiah($total_bayar) . "*\n\n";
            $message .= "Terima kasih telah memesan!";
            
            send_whatsapp($nomor_telepon, $message);
            
            set_alert('success', 'Pesanan berhasil dibuat! ID Pesanan: #' . $id_pesanan);
            header("Location: riwayat.php");
            exit();
            
        } catch (Exception $e) {
            $conn->rollback();
            set_alert('error', 'Gagal membuat pesanan: ' . $e->getMessage());
        }
    }
}

// Get cart items
$query = "SELECT k.*, m.nama_menu, m.harga, m.foto_url, m.kategori, m.stok 
          FROM keranjang k 
          JOIN menu m ON k.id_menu = m.id_menu 
          WHERE k.session_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $session_id);
$stmt->execute();
$cart_items = $stmt->get_result();

$total_harga = 0;
$items = [];
while ($item = $cart_items->fetch_assoc()) {
    $subtotal = $item['harga'] * $item['jumlah'];
    $total_harga += $subtotal;
    $items[] = $item;
}

$ppn = $total_harga * 0.10;
$total_bayar = $total_harga + $ppn;
$cart_count = count($items);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - <?php echo get_setting('nama_restoran'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-orange-50 to-amber-50 min-h-screen">
    <!-- Header -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-8">
                    <h1 class="text-3xl font-bold text-orange-600">🍽️ <?php echo get_setting('nama_restoran'); ?></h1>
                    <div class="hidden md:flex space-x-6">
                        <a href="index.php" class="text-gray-700 hover:text-orange-600 transition">
                            <i class="fas fa-home mr-1"></i>Beranda
                        </a>
                        <a href="keranjang.php" class="text-orange-600 font-semibold border-b-2 border-orange-600">
                            <i class="fas fa-shopping-cart mr-1"></i>Keranjang
                        </a>
                        <a href="riwayat.php" class="text-gray-700 hover:text-orange-600 transition">
                            <i class="fas fa-history mr-1"></i>Riwayat
                        </a>
                    </div>
                </div>
                <a href="index.php" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-full transition">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <?php show_alert(); ?>

        <h2 class="text-3xl font-bold text-gray-800 mb-6">
            <i class="fas fa-shopping-cart text-orange-600 mr-2"></i>Keranjang Belanja
        </h2>

        <?php if (count($items) > 0): ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-4">
                    <?php foreach ($items as $item): ?>
                        <div class="bg-white rounded-2xl shadow-lg p-4 flex flex-col md:flex-row gap-4">
                            <img src="<?php echo $item['foto_url']; ?>" 
                                 alt="<?php echo $item['nama_menu']; ?>"
                                 class="w-full md:w-32 h-32 object-cover rounded-xl">
                            
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-800"><?php echo $item['nama_menu']; ?></h3>
                                <span class="inline-block mt-1 px-3 py-1 bg-<?php echo $item['kategori'] == 'Makanan' ? 'orange' : 'blue'; ?>-100 text-<?php echo $item['kategori'] == 'Makanan' ? 'orange' : 'blue'; ?>-800 rounded-full text-xs">
                                    <?php echo $item['kategori']; ?>
                                </span>
                                <p class="text-2xl font-bold text-orange-600 mt-2">
                                    <?php echo format_rupiah($item['harga']); ?>
                                </p>
                                <p class="text-sm text-gray-500">Stok: <?php echo $item['stok']; ?></p>
                            </div>
                            
                            <div class="flex md:flex-col items-center justify-between md:justify-center gap-2">
                                <form method="POST" class="flex items-center gap-2">
                                    <input type="hidden" name="id_keranjang" value="<?php echo $item['id_keranjang']; ?>">
                                    <input type="hidden" name="update_jumlah" value="1">
                                    <input type="number" name="jumlah" value="<?php echo $item['jumlah']; ?>" 
                                           min="1" max="<?php echo $item['stok']; ?>"
                                           class="w-20 px-3 py-2 border-2 border-gray-200 rounded-lg text-center"
                                           onchange="this.form.submit()">
                                </form>
                                
                                <a href="?hapus=<?php echo $item['id_keranjang']; ?>" 
                                   onclick="return confirm('Hapus item ini dari keranjang?')"
                                   class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Checkout Form -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">Ringkasan Pesanan</h3>
                        
                        <div class="space-y-2 mb-4 pb-4 border-b">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-semibold"><?php echo format_rupiah($total_harga); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">PPN (10%)</span>
                                <span class="font-semibold"><?php echo format_rupiah($ppn); ?></span>
                            </div>
                            <div class="flex justify-between text-xl font-bold text-orange-600">
                                <span>Total Bayar</span>
                                <span><?php echo format_rupiah($total_bayar); ?></span>
                            </div>
                        </div>

                        <form method="POST" action="" class="space-y-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-user mr-2"></i>Nama Lengkap
                                </label>
                                <input type="text" name="nama_pelanggan" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-orange-500"
                                       placeholder="Masukkan nama Anda">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-phone mr-2"></i>Nomor Telepon
                                </label>
                                <input type="tel" name="nomor_telepon" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-orange-500"
                                       placeholder="08xxxxxxxxxx">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-utensils mr-2"></i>Jenis Pemesanan
                                </label>
                                <select name="jenis_pemesanan" id="jenis_pemesanan" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-orange-500"
                                        onchange="toggleNomorMeja()">
                                    <option value="Dine-in">🍽️ Dine-in</option>
                                    <option value="Take Away">📦 Take Away</option>
                                    <option value="Catering">🎉 Catering</option>
                                </select>
                            </div>

                            <div id="nomor_meja_div">
                                <label class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-chair mr-2"></i>Nomor Meja
                                </label>
                                <input type="text" name="nomor_meja" id="nomor_meja"
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-orange-500"
                                       placeholder="Contoh: 5">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-credit-card mr-2"></i>Metode Pembayaran
                                </label>
                                <select name="metode_pembayaran" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-orange-500">
                                    <option value="Cash">💵 Cash</option>
                                    <option value="QRIS">📱 QRIS</option>
                                    <option value="Transfer Bank">🏦 Transfer Bank</option>
                                    <option value="E-Wallet">💳 E-Wallet</option>
                                </select>
                            </div>

                            <button type="submit" name="checkout"
                                    class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-4 rounded-lg transition transform hover:scale-105">
                                <i class="fas fa-check-circle mr-2"></i>Konfirmasi Pesanan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-700 mb-2">Keranjang Kosong</h3>
                <p class="text-gray-500 mb-6">Belum ada item di keranjang Anda</p>
                <a href="index.php" class="inline-block bg-orange-600 hover:bg-orange-700 text-white font-semibold px-8 py-3 rounded-lg transition">
                    <i class="fas fa-arrow-left mr-2"></i>Lihat Menu
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function toggleNomorMeja() {
            const jenis = document.getElementById('jenis_pemesanan').value;
            const nomorMejaDiv = document.getElementById('nomor_meja_div');
            const nomorMejaInput = document.getElementById('nomor_meja');
            
            if (jenis === 'Dine-in') {
                nomorMejaDiv.style.display = 'block';
                nomorMejaInput.required = true;
            } else {
                nomorMejaDiv.style.display = 'none';
                nomorMejaInput.required = false;
                nomorMejaInput.value = '';
            }
        }
        
        // Call on page load
        toggleNomorMeja();
    </script>
</body>
</html>