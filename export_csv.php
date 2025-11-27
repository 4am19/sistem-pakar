<?php
/**
 * Export data hasil tes ke format CSV
 * File: export_csv.php
 */

require_once 'config_tes.php';

try {
    // Koneksi ke database
    $conn = getDatabaseConnection();
    
    // Query untuk mengambil semua data
    $query = "SELECT 
                id,
                nama,
                email,
                usia,
                CASE 
                    WHEN gender = 'L' THEN 'Laki-laki'
                    WHEN gender = 'P' THEN 'Perempuan'
                    ELSE gender
                END as jenis_kelamin,
                visus_kanan,
                visus_kiri,
                color_test,
                CASE 
                    WHEN astigmatism = 'ya' THEN 'Ya'
                    WHEN astigmatism = 'tidak' THEN 'Tidak'
                    ELSE astigmatism
                END as astigmatism,
                contrast,
                night_vision,
                halo,
                DATE_FORMAT(created_at, '%d/%m/%Y %H:%i:%s') as tanggal_tes
              FROM hasil_tes_mata
              ORDER BY created_at DESC";
    
    $result = $conn->query($query);
    
    if (!$result) {
        throw new Exception("Error mengambil data: " . $conn->error);
    }
    
    // Generate nama file dengan timestamp
    $filename = "vision_screening_" . date('Y-m-d_His') . ".csv";
    
    // Set headers untuk download CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    // Buka output stream
    $output = fopen('php://output', 'w');
    
    // Tambahkan BOM untuk Excel UTF-8 support
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Header CSV
    $headers = [
        'ID',
        'Nama Lengkap',
        'Email',
        'Usia (Tahun)',
        'Jenis Kelamin',
        'Visus Mata Kanan',
        'Visus Mata Kiri',
        'Hasil Tes Warna',
        'Astigmatisme',
        'Sensitivitas Kontras',
        'Penglihatan Malam',
        'Halo Effect',
        'Tanggal & Waktu Tes'
    ];
    
    fputcsv($output, $headers);
    
    // Data rows
    $rowCount = 0;
    while ($row = $result->fetch_assoc()) {
        // Format data untuk lebih readable
        $csvRow = [
            $row['id'],
            $row['nama'],
            $row['email'],
            $row['usia'],
            $row['jenis_kelamin'],
            'Baris ' . $row['visus_kanan'],
            'Baris ' . $row['visus_kiri'],
            $row['color_test'] == 'merah' ? 'Normal' : 'Perlu Pemeriksaan',
            $row['astigmatism'],
            ucfirst($row['contrast']),
            ucfirst($row['night_vision']),
            ucfirst($row['halo']),
            $row['tanggal_tes']
        ];
        
        fputcsv($output, $csvRow);
        $rowCount++;
    }
    
    // Tambahkan summary di akhir file
    fputcsv($output, []); // Baris kosong
    fputcsv($output, ['=== RINGKASAN ===']);
    fputcsv($output, ['Total Data Diekspor', $rowCount . ' records']);
    fputcsv($output, ['Tanggal Export', date('d/m/Y H:i:s')]);
    fputcsv($output, ['Sistem', 'Vision Screening System v1.0']);
    
    // Tutup stream
    fclose($output);
    
    // Tutup koneksi database
    $conn->close();
    
    // Log aktivitas export
    logActivity('CSV_EXPORT', "$rowCount records exported to $filename");
    
    exit;
    
} catch (Exception $e) {
    // Log error
    logError("Export CSV Error: " . $e->getMessage());
    
    // Jika terjadi error, tampilkan halaman error
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error - Export CSV</title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                padding: 50px;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                margin: 0;
            }
            .error-container {
                background: white;
                padding: 40px;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                max-width: 500px;
                text-align: center;
            }
            .error-icon {
                font-size: 64px;
                margin-bottom: 20px;
            }
            h1 {
                color: #dc3545;
                margin-bottom: 20px;
            }
            p {
                color: #666;
                margin-bottom: 30px;
                line-height: 1.6;
            }
            .btn {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 12px 30px;
                border: none;
                border-radius: 8px;
                text-decoration: none;
                display: inline-block;
                cursor: pointer;
                font-weight: 600;
                transition: transform 0.3s;
            }
            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            }
            .error-details {
                background: #f8f9fa;
                padding: 15px;
                border-radius: 8px;
                margin: 20px 0;
                font-family: monospace;
                font-size: 12px;
                color: #dc3545;
                text-align: left;
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <div class="error-icon">❌</div>
            <h1>Error Export CSV</h1>
            <p>Terjadi kesalahan saat mengekspor data ke CSV.</p>
            
            <div class="error-details">
                <?php echo htmlspecialchars($e->getMessage()); ?>
            </div>
            
            <p style="font-size: 14px; color: #999;">
                Kemungkinan penyebab:<br>
                • Database tidak terhubung<br>
                • Tabel tidak ditemukan<br>
                • Permission file error
            </p>
            
            <a href="view_results.php" class="btn">← Kembali ke Admin Panel</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>