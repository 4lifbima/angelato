<?php
// customer/riwayat.php
require_once '../config/database.php';

// Handle submit feedback
if (isset($_POST['submit_feedback'])) {
    $id_pesanan = clean_input($_POST['id_pesanan']);
    $rating = clean_input($_POST['rating']);
    $komentar = clean_input($_POST['komentar']);
    
    // Cek apakah sudah pernah review
    $check = $conn->query("SELECT * FROM ulasan WHERE id_pesanan = $id_pesanan");
    
    if ($check->num_rows == 0) {
        $query = "INSERT INTO ulasan (id_pesanan, rating, komentar) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iis", $id_pesanan, $rating, $komentar);
        
        if ($stmt->execute()) {
            set_alert('success', 'Terima kasih atas feedback Anda!');
        }
    } else {
        set_alert('error', 'Anda sudah memberikan feedback untuk pesanan ini!');
    }
    
    header("Location: riwayat.php?tab=feedback");
    exit();
}

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'riwayat';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat & Feedback - <?php echo get_setting('nama_restoran'); ?></title>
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
                        <a href="riwayat.php" class="text-orange-600 font-semibold border-b-2 border-orange-600">
                            <i class="fas fa-history mr-1"></i>Riwayat & Feedback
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

        <!-- Tabs -->
        <div class="bg-white rounded-2xl shadow-lg mb-6">
            <div class="flex border-b">
                <a href="?tab=riwayat" 
                   class="flex-1 text-center px-6 py-4 font-semibold transition <?php echo $active_tab == 'riwayat' ? 'text-orange-600 border-b-4 border-orange-600' : 'text-gray-600 hover:text-orange-600'; ?>">
                    <i class="fas fa-history mr-2"></i>Riwayat Pesanan
                </a>
                <a href="?tab=feedback" 
                   class="flex-1 text-center px-6 py-4 font-semibold transition <?php echo $active_tab == 'feedback' ? 'text-orange-600 border-b-4 border-orange-600' : 'text-gray-600 hover:text-orange-600'; ?>">
                    <i class="fas fa-star mr-2"></i>Feedback
                </a>
            </div>
        </div>

        <?php if ($active_tab == 'riwayat'): ?>
            <!-- Riwayat Pesanan -->
            <div class="space-y-4 grid md:grid-cols-3 gap-2">
                <?php
                $query = "SELECT p.*, 
                                GROUP_CONCAT(CONCAT(m.nama_menu, ' (', dp.jumlah, 'x)') SEPARATOR ', ') as menu_items,
                                MAX(pb.metode) as metode_pembayaran
                          FROM pesanan p
                          LEFT JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
                          LEFT JOIN menu m ON dp.id_menu = m.id_menu
                          LEFT JOIN pembayaran pb ON p.id_pesanan = pb.id_pesanan
                          GROUP BY p.id_pesanan
                          ORDER BY p.created_at ASC     
                          LIMIT 20";
                $result = $conn->query($query);
                ?>
                
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($pesanan = $result->fetch_assoc()): ?>
                        <div class="bg-white rounded-2xl shadow-lg p-6">
                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-800">
                                        Pesanan #<?php echo $pesanan['id_pesanan']; ?>
                                    </h3>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-calendar mr-1"></i>
                                        <?php echo date('d F Y, H:i', strtotime($pesanan['created_at'])); ?>
                                    </p>
                                </div>
                                <div class="mt-2 md:mt-0">
                                    <?php
                                    $status_class = '';
                                    $status_icon = '';
                                    switch($pesanan['status']) {
                                        case 'Diproses':
                                            $status_class = 'bg-yellow-100 text-yellow-800';
                                            $status_icon = 'fa-clock';
                                            break;
                                        case 'Selesai':
                                            $status_class = 'bg-green-100 text-green-800';
                                            $status_icon = 'fa-check-circle';
                                            break;
                                        case 'Dibatalkan':
                                            $status_class = 'bg-red-100 text-red-800';
                                            $status_icon = 'fa-times-circle';
                                            break;
                                    }
                                    ?>
                                    <span class="px-4 py-2 rounded-full text-sm font-semibold <?php echo $status_class; ?>">
                                        <i class="fas <?php echo $status_icon; ?> mr-1"></i>
                                        <?php echo $pesanan['status']; ?>
                                    </span>
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <p class="text-sm text-gray-600"><strong>Nama:</strong> <?php echo $pesanan['nama_pelanggan']; ?></p>
                                    <p class="text-sm text-gray-600"><strong>Telepon:</strong> <?php echo $pesanan['nomor_telepon']; ?></p>
                                    <p class="text-sm text-gray-600">
                                        <strong>Jenis:</strong> 
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                                            <?php echo $pesanan['jenis_pemesanan']; ?>
                                        </span>
                                        <?php if ($pesanan['nomor_meja']): ?>
                                            - Meja <?php echo $pesanan['nomor_meja']; ?>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600"><strong>Menu:</strong> <?php echo $pesanan['menu_items']; ?></p>
                                    <p class="text-sm text-gray-600">
                                        <strong>Pembayaran:</strong> 
                                        <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs">
                                            <?php echo $pesanan['metode_pembayaran']; ?>
                                        </span>
                                    </p>
                                </div>
                            </div>

                            <div class="border-t pt-4">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="text-sm text-gray-600">Subtotal: <?php echo format_rupiah($pesanan['total_harga']); ?></p>
                                        <p class="text-sm text-gray-600">PPN (10%): <?php echo format_rupiah($pesanan['ppn']); ?></p>
                                        <p class="text-xl font-bold text-orange-600">
                                            Total: <?php echo format_rupiah($pesanan['total_bayar']); ?>
                                        </p>
                                    </div>
                                    <?php if ($pesanan['status'] == 'Selesai'): ?>
                                        <?php
                                        $check_ulasan = $conn->query("SELECT * FROM ulasan WHERE id_pesanan = " . $pesanan['id_pesanan']);
                                        if ($check_ulasan->num_rows == 0):
                                        ?>
                                            <button onclick="openFeedbackModal(<?php echo $pesanan['id_pesanan']; ?>)"
                                                    class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-2 rounded-lg transition">
                                                <i class="fas fa-star mr-2"></i>Beri Feedback
                                            </button>
                                        <?php else: ?>
                                            <span class="text-green-600 font-semibold">
                                                <i class="fas fa-check-circle mr-1"></i>Sudah direview
                                            </span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                        <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-2xl font-bold text-gray-700 mb-2">Belum Ada Pesanan</h3>
                        <p class="text-gray-500">Riwayat pesanan Anda akan muncul di sini</p>
                    </div>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <!-- Feedback Section -->
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Testimoni Pelanggan -->
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-comments text-orange-600 mr-2"></i>Testimoni Pelanggan
                    </h3>
                    <div class="space-y-4">
                        <?php
                        $query = "SELECT u.*, p.nama_pelanggan, p.created_at as tanggal_pesanan
                                  FROM ulasan u
                                  JOIN pesanan p ON u.id_pesanan = p.id_pesanan
                                  ORDER BY u.created_at DESC
                                  LIMIT 10";
                        $result = $conn->query($query);
                        ?>
                        
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($ulasan = $result->fetch_assoc()): ?>
                                <div class="bg-white rounded-xl shadow-lg p-6">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="font-bold text-gray-800"><?php echo $ulasan['nama_pelanggan']; ?></h4>
                                        <div class="text-yellow-500">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star<?php echo $i <= $ulasan['rating'] ? '' : ' text-gray-300'; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <p class="text-sm text-gray-600 mb-2">
                                        <i class="fas fa-calendar mr-1"></i>
                                        <?php echo date('d F Y', strtotime($ulasan['created_at'])); ?>
                                    </p>
                                    <p class="text-gray-700"><?php echo $ulasan['komentar']; ?></p>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                                <i class="fas fa-comment-slash text-4xl text-gray-300 mb-2"></i>
                                <p class="text-gray-500">Belum ada testimoni</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Rating Summary -->
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-chart-bar text-orange-600 mr-2"></i>Rating Kami
                    </h3>
                    
                    <?php
                    $rating_stats = $conn->query("SELECT 
                        COUNT(*) as total_ulasan,
                        AVG(rating) as rata_rata,
                        SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as bintang_5,
                        SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as bintang_4,
                        SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as bintang_3,
                        SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as bintang_2,
                        SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as bintang_1
                        FROM ulasan")->fetch_assoc();
                    
                    $total = $rating_stats['total_ulasan'];
                    $rata = round($rating_stats['rata_rata'], 1);
                    ?>
                    
                    <div class="bg-white rounded-xl shadow-lg p-6 mb-4">
                        <div class="text-center mb-6">
                            <div class="text-6xl font-bold text-orange-600"><?php echo $rata; ?></div>
                            <div class="text-yellow-500 text-2xl my-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star<?php echo $i <= round($rata) ? '' : ' text-gray-300'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="text-gray-600"><?php echo $total; ?> ulasan</p>
                        </div>
                        
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <?php $count = $rating_stats["bintang_$i"]; ?>
                            <?php $percent = $total > 0 ? ($count / $total) * 100 : 0; ?>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-sm w-12"><?php echo $i; ?> <i class="fas fa-star text-yellow-500 text-xs"></i></span>
                                <div class="flex-1 bg-gray-200 rounded-full h-4 overflow-hidden">
                                    <div class="bg-orange-500 h-full transition-all" style="width: <?php echo $percent; ?>%"></div>
                                </div>
                                <span class="text-sm w-12 text-right"><?php echo $count; ?></span>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal Feedback -->
    <div id="modalFeedback" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl p-6 max-w-md w-full">
            <h3 class="text-xl font-bold mb-4">Berikan Feedback Anda</h3>
            <form method="POST" action="">
                <input type="hidden" name="id_pesanan" id="feedback_id_pesanan">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Rating</label>
                    <div class="flex gap-2 text-3xl justify-center">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <input type="radio" name="rating" value="<?php echo $i; ?>" id="rating<?php echo $i; ?>" class="hidden" required>
                            <label for="rating<?php echo $i; ?>" class="cursor-pointer text-gray-300 hover:text-yellow-500 transition" onclick="highlightStars(<?php echo $i; ?>)">
                                <i class="fas fa-star"></i>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Komentar</label>
                    <textarea name="komentar" rows="4" required
                              class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                              placeholder="Ceritakan pengalaman Anda..."></textarea>
                </div>
                
                <div class="flex gap-2">
                    <button type="submit" name="submit_feedback" 
                            class="flex-1 bg-orange-600 hover:bg-orange-700 text-white py-2 rounded-lg transition">
                        Kirim
                    </button>
                    <button type="button" onclick="document.getElementById('modalFeedback').classList.add('hidden')"
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openFeedbackModal(idPesanan) {
            document.getElementById('feedback_id_pesanan').value = idPesanan;
            document.getElementById('modalFeedback').classList.remove('hidden');
        }
        
        function highlightStars(rating) {
            for (let i = 1; i <= 5; i++) {
                const label = document.querySelector(`label[for="rating${i}"]`);
                if (i <= rating) {
                    label.classList.remove('text-gray-300');
                    label.classList.add('text-yellow-500');
                } else {
                    label.classList.add('text-gray-300');
                    label.classList.remove('text-yellow-500');
                }
            }
        }
    </script>
</body>
</html>