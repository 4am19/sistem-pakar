<?php
/**
 * Admin Panel untuk melihat hasil tes
 * File: view_results.php
 */

require_once 'config_tes.php';

$conn = getDatabaseConnection();

// Pagination
$limit = 20;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Search
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$whereClause = '';
if (!empty($search)) {
    $whereClause = "WHERE nama LIKE '%$search%' OR email LIKE '%$search%'";
}

// Count total records
$countQuery = "SELECT COUNT(*) as total FROM hasil_tes_mata $whereClause";
$countResult = $conn->query($countQuery);
$totalRecords = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $limit);

// Ambil data hasil tes dengan pagination
$query = "SELECT * FROM hasil_tes_mata $whereClause ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($query);

// Ambil statistik
$statsQuery = "SELECT 
    COUNT(*) as total_tests,
    AVG(usia) as avg_age,
    SUM(CASE WHEN gender = 'L' THEN 1 ELSE 0 END) as male_count,
    SUM(CASE WHEN gender = 'P' THEN 1 ELSE 0 END) as female_count,
    SUM(CASE WHEN astigmatism = 'ya' THEN 1 ELSE 0 END) as astigmatism_cases,
    SUM(CASE WHEN color_test != 'merah' THEN 1 ELSE 0 END) as color_blind_cases
FROM hasil_tes_mata";
$statsResult = $conn->query($statsQuery);
$stats = $statsResult->fetch_assoc();

// Handle pesan
$message = '';
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'deleted':
            $message = '<div class="alert alert-success">✅ Data berhasil dihapus!</div>';
            break;
        case 'error':
            $message = '<div class="alert alert-danger">❌ Terjadi kesalahan!</div>';
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Vision Screening</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 30px;
        }

        .header {
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 2em;
        }

        .header p {
            color: #666;
            font-size: 1.1em;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .stat-card .value {
            font-size: 36px;
            font-weight: bold;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
        }

        .search-box form {
            display: flex;
            gap: 10px;
        }

        .search-box input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
        }

        .search-box input:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            padding: 8px 15px;
            font-size: 12px;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        }

        .table-container {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
            position: sticky;
            top: 0;
            text-transform: uppercase;
            font-size: 12px;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
        }

        .pagination a:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .pagination .active {
            background: #667eea;
            color: white;
            border-color: #667eea;
            font-weight: bold;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .gender-icon {
            display: inline-block;
            width: 30px;
            height: 30px;
            line-height: 30px;
            text-align: center;
            border-radius: 50%;
            font-weight: bold;
        }

        .gender-male {
            background: #d1ecf1;
            color: #0c5460;
        }

        .gender-female {
            background: #f8d7da;
            color: #721c24;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔍 Admin Panel - Vision Screening System</h1>
            <p>Dashboard untuk melihat dan mengelola hasil pemeriksaan mata</p>
        </div>

        <?php echo $message; ?>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>📊 Total Tes</h3>
                <div class="value"><?php echo number_format($stats['total_tests'] ?? 0); ?></div>
            </div>
            <div class="stat-card">
                <h3>👤 Rata-rata Usia</h3>
                <div class="value"><?php echo round($stats['avg_age'] ?? 0); ?> th</div>
            </div>
            <div class="stat-card">
                <h3>👨 Laki-laki</h3>
                <div class="value"><?php echo number_format($stats['male_count'] ?? 0); ?></div>
            </div>
            <div class="stat-card">
                <h3>👩 Perempuan</h3>
                <div class="value"><?php echo number_format($stats['female_count'] ?? 0); ?></div>
            </div>
            <div class="stat-card">
                <h3>📐 Astigmatisme</h3>
                <div class="value"><?php echo number_format($stats['astigmatism_cases'] ?? 0); ?></div>
            </div>
            <div class="stat-card">
                <h3>🎨 Buta Warna</h3>
                <div class="value"><?php echo number_format($stats['color_blind_cases'] ?? 0); ?></div>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="toolbar">
            <div class="search-box">
                <form method="GET" action="">
                    <input type="text" name="search" placeholder="🔍 Cari nama atau email..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn">Cari</button>
                    <?php if (!empty($search)): ?>
                        <a href="view_results.php" class="btn btn-secondary">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
            <div>
                <a href="export_csv.php" class="btn">📥 Export CSV</a>
                <a href="index.html" class="btn btn-secondary">← Kembali</a>
            </div>
        </div>

        <!-- Results Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Usia</th>
                        <th>Gender</th>
                        <th>Visus</th>
                        <th>Warna</th>
                        <th>Astigmatism</th>
                        <th>Kontras</th>
                        <th>Malam</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><strong>#<?php echo $row['id']; ?></strong></td>
                                <td><strong><?php echo htmlspecialchars($row['nama']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo $row['usia']; ?> th</td>
                                <td>
                                    <span class="gender-icon <?php echo $row['gender'] == 'L' ? 'gender-male' : 'gender-female'; ?>">
                                        <?php echo $row['gender'] == 'L' ? '♂' : '♀'; ?>
                                    </span>
                                </td>
                                <td>
                                    K: <?php echo $row['visus_kanan']; ?><br>
                                    L: <?php echo $row['visus_kiri']; ?>
                                </td>
                                <td>
                                    <?php if ($row['color_test'] == 'merah'): ?>
                                        <span class="badge badge-success">Normal</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Cek</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['astigmatism'] == 'tidak'): ?>
                                        <span class="badge badge-success">Normal</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Ya</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge badge-info"><?php echo ucfirst($row['contrast']); ?></span></td>
                                <td><?php echo ucfirst($row['night_vision']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="delete_result.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-danger" 
                                       onclick="return confirm('⚠️ Yakin ingin menghapus data <?php echo htmlspecialchars($row['nama']); ?>?')">
                                       🗑️
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="12" class="empty-state">
                                <h3>📭 Tidak ada data</h3>
                                <p>Belum ada hasil tes yang tersimpan<?php echo !empty($search) ? ' dengan pencarian "' . htmlspecialchars($search) . '"' : ''; ?></p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">← Prev</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i == $page): ?>
                    <span class="active"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">Next →</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px; text-align: center;">
            <p style="color: #666;">
                <strong>Total: <?php echo number_format($totalRecords); ?> hasil tes</strong> | 
                Halaman <?php echo $page; ?> dari <?php echo $totalPages; ?>
            </p>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>