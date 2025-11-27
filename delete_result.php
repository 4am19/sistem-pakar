<?php
/**
 * Hapus data hasil tes
 * File: delete_result.php
 */

// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'visihealth');

// Fungsi koneksi database
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Koneksi database gagal: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Fungsi untuk log aktivitas
function logActivity($message) {
    $logFile = __DIR__ . '/delete.log';
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $logMessage = "[$timestamp] [IP: $ip] $message\n";
    error_log($logMessage, 3, $logFile);
}

// Cek apakah ID ada
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: view_results.php?msg=error");
    exit;
}

$id = intval($_GET['id']);

// Validasi ID
if ($id <= 0) {
    header("Location: view_results.php?msg=error");
    exit;
}

try {
    // Koneksi ke database
    $conn = getDBConnection();
    
    // Ambil data sebelum dihapus untuk log
    $checkQuery = "SELECT id, nama, email FROM hasil_tes_mata WHERE id = ?";
    $checkStmt = $conn->prepare($checkQuery);
    
    if (!$checkStmt) {
        throw new Exception("Error preparing check statement: " . $conn->error);
    }
    
    $checkStmt->bind_param("i", $id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows === 0) {
        // Data tidak ditemukan
        $checkStmt->close();
        $conn->close();
        header("Location: view_results.php?msg=notfound");
        exit;
    }
    
    $dataToDelete = $result->fetch_assoc();
    $checkStmt->close();
    
    // Hapus data
    $deleteQuery = "DELETE FROM hasil_tes_mata WHERE id = ?";
    $deleteStmt = $conn->prepare($deleteQuery);
    
    if (!$deleteStmt) {
        throw new Exception("Error preparing delete statement: " . $conn->error);
    }
    
    $deleteStmt->bind_param("i", $id);
    
    if ($deleteStmt->execute()) {
        // Log aktivitas penghapusan
        $logMessage = "Data deleted - ID: {$dataToDelete['id']}, Nama: {$dataToDelete['nama']}, Email: {$dataToDelete['email']}";
        logActivity($logMessage);
        
        $deleteStmt->close();
        $conn->close();
        
        // Redirect dengan pesan sukses
        header("Location: view_results.php?msg=deleted");
        exit;
    } else {
        throw new Exception("Error executing delete: " . $deleteStmt->error);
    }
    
} catch (Exception $e) {
    // Log error
    logActivity("Error: " . $e->getMessage());
    
    // Redirect dengan pesan error
    header("Location: view_results.php?msg=error");
    exit;
}
?>