<?php
// config/database.php
session_start();

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'angelato_db');

// Koneksi Database
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Fungsi untuk membersihkan input
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}

// Fungsi untuk format rupiah
function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi untuk cek login admin
function check_admin_login() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header("Location: ../login.php");
        exit();
    }
}

// Fungsi untuk generate session ID untuk pelanggan
function get_session_id() {
    if (!isset($_SESSION['customer_session'])) {
        $_SESSION['customer_session'] = uniqid('cust_', true);
    }
    return $_SESSION['customer_session'];
}

// Fungsi untuk mendapatkan jumlah item di keranjang
function get_cart_count() {
    global $conn;
    $session_id = get_session_id();
    
    $query = "SELECT SUM(jumlah) as total FROM keranjang WHERE session_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    return $row['total'] ?? 0;
}

// Fungsi untuk alert JavaScript
function set_alert($type, $message) {
    $_SESSION['alert_type'] = $type;
    $_SESSION['alert_message'] = $message;
}

function show_alert() {
    if (isset($_SESSION['alert_type']) && isset($_SESSION['alert_message'])) {
        $type = $_SESSION['alert_type'];
        $message = $_SESSION['alert_message'];
        
        $color = '';
        switch($type) {
            case 'success':
                $color = 'bg-green-100 border-green-400 text-green-700';
                break;
            case 'error':
                $color = 'bg-red-100 border-red-400 text-red-700';
                break;
            case 'warning':
                $color = 'bg-yellow-100 border-yellow-400 text-yellow-700';
                break;
            default:
                $color = 'bg-blue-100 border-blue-400 text-blue-700';
        }
        
        echo "<div class='$color border px-4 py-3 rounded relative mb-4' role='alert'>
                <span class='block sm:inline'>$message</span>
              </div>";
        
        unset($_SESSION['alert_type']);
        unset($_SESSION['alert_message']);
    }
}

// Fungsi untuk mengambil pengaturan
function get_setting($key) {
    global $conn;
    $key = clean_input($key);
    $query = "SELECT nilai FROM pengaturan WHERE kunci = '$key'";
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['nilai'];
    }
    return '';
}

// Fungsi untuk mengirim WhatsApp via Fonnte
function send_whatsapp($target, $message) {
    $token = "TOKEN_FONNTE_ANDA"; // Ganti dengan token Fonnte Anda
    
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://api.fonnte.com/send',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => array(
        'target' => $target,
        'message' => $message,
        'countryCode' => '62', // optional
      ),
      CURLOPT_HTTPHEADER => array(
        "Authorization: $token"
      ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);
    
    return $response;
}

// Fungsi untuk cek loyalitas dari tabel pelanggan_loyal
function get_customer_order_count($phone, $name) {
    global $conn;
    $phone = clean_input($phone);
    $name = clean_input($name);
    
    $query = "SELECT total_pembelian FROM pelanggan_loyal WHERE nomor_telepon = ? AND nama = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $phone, $name);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['total_pembelian'];
    }
    
    return 0;
}

// Fungsi untuk update/insert pelanggan loyal
function update_customer_loyalty($phone, $name) {
    global $conn;
    $phone = clean_input($phone);
    $name = clean_input($name);
    
    // Cek apakah pelanggan sudah ada
    $query = "SELECT id_pelanggan FROM pelanggan_loyal WHERE nomor_telepon = ? AND nama = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $phone, $name);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update total_pembelian
        $query = "UPDATE pelanggan_loyal SET total_pembelian = total_pembelian + 1 WHERE nomor_telepon = ? AND nama = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $phone, $name);
        $stmt->execute();
    } else {
        // Insert baru
        $query = "INSERT INTO pelanggan_loyal (nama, nomor_telepon, total_pembelian) VALUES (?, ?, 1)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $name, $phone);
        $stmt->execute();
    }
}
?>