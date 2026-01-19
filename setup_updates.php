<?php
// setup_updates.php
require_once 'config/database.php';

echo "Starting database updates...\n";

// 1. Create pengaturan table
$query = "CREATE TABLE IF NOT EXISTS pengaturan (
    id_pengaturan INT AUTO_INCREMENT PRIMARY KEY,
    kunci VARCHAR(50) UNIQUE NOT NULL,
    nilai TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($query) === TRUE) {
    echo "Table 'pengaturan' created successfully.\n";
} else {
    echo "Error creating table 'pengaturan': " . $conn->error . "\n";
}

// Insert default restaurant name
$query = "INSERT IGNORE INTO pengaturan (kunci, nilai) VALUES ('nama_restoran', 'ANGELATO')";
if ($conn->query($query) === TRUE) {
    echo "Default restaurant name inserted.\n";
} else {
    echo "Error inserting default name: " . $conn->error . "\n";
}

// 2. Add harga_pokok to menu table
// Check if column exists first
$query = "SHOW COLUMNS FROM menu LIKE 'harga_pokok'";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    $query = "ALTER TABLE menu ADD COLUMN harga_pokok DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER harga";
    if ($conn->query($query) === TRUE) {
        echo "Column 'harga_pokok' added to 'menu' table.\n";
    } else {
        echo "Error adding column 'harga_pokok': " . $conn->error . "\n";
    }
} else {
    echo "Column 'harga_pokok' already exists.\n";
}

// 3. Add diskon to pesanan table (to track discount)
$query = "SHOW COLUMNS FROM pesanan LIKE 'diskon'";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    $query = "ALTER TABLE pesanan ADD COLUMN diskon DECIMAL(10,2) DEFAULT 0 AFTER total_harga";
    if ($conn->query($query) === TRUE) {
        echo "Column 'diskon' added to 'pesanan' table.\n";
    } else {
        echo "Error adding column 'diskon': " . $conn->error . "\n";
    }
} else {
    echo "Column 'diskon' already exists.\n";
}

// 4. Create pelanggan_loyal table
$query = "CREATE TABLE IF NOT EXISTS pelanggan_loyal (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nomor_telepon VARCHAR(20) NOT NULL,
    total_pembelian INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_customer (nama, nomor_telepon)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($query) === TRUE) {
    echo "Table 'pelanggan_loyal' created successfully.\n";
} else {
    echo "Error creating table 'pelanggan_loyal': " . $conn->error . "\n";
}

echo "Database updates completed.\n";
?>
