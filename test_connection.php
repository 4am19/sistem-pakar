<?php
require_once 'config_tes.php';

$test = testDatabaseConnection();

if ($test['success']) {
    echo "✅ Koneksi database berhasil!<br>";
    echo "MySQL Version: " . $test['mysql_version'];
} else {
    echo "❌ Koneksi gagal!<br>";
    echo "Error: " . $test['message'];
}

?>