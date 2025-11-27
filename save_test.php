<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Koneksi ke database visihealth
$servername = "localhost";
$username = "root"; // Ganti dengan username database Anda
$password = ""; // Ganti dengan password database Anda
$dbname = "visihealth"; // Nama database: visihealth

// Response default
$response = [
    'success' => false,
    'message' => 'Unknown error occurred',
    'data' => null
];

try {
    // Membuat koneksi
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Cek jika tabel tidak ada, buat tabel
    checkAndCreateTable($conn);

    // Mendapatkan data dari request
    $input = file_get_contents('php://input');
    
    if (empty($input)) {
        throw new Exception('No data received');
    }
    
    $data = json_decode($input, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON data: ' . json_last_error_msg());
    }

    // Validasi data required
    if (!isset($data['nama']) || empty($data['nama'])) {
        throw new Exception('Nama harus diisi');
    }

    if (!isset($data['email']) || empty($data['email'])) {
        throw new Exception('Email harus diisi');
    }

    // Sanitize data
    // Sanitize name: remove HTML tags, trim whitespace and limit length to 255 characters
    $nama = isset($data['nama']) ? trim(strip_tags($data['nama'])) : '';
    if (mb_strlen($nama) > 255) {
        $nama = mb_substr($nama, 0, 255);
    }
    $email = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Format email tidak valid');
    }

    // Menyimpan data ke database
    $sql = "INSERT INTO hasil_tes_mata (
        nama, 
        email, 
        usia, 
        gender, 
        visus_kanan, 
        visus_kiri, 
        color_test, 
        astigmatism, 
        contrast, 
        night_vision, 
        halo, 
        score, 
        max_score, 
        test_date,
        created_at
    ) VALUES (
        :nama, 
        :email, 
        :usia, 
        :gender, 
        :visus_kanan, 
        :visus_kiri, 
        :color_test, 
        :astigmatism, 
        :contrast, 
        :night_vision, 
        :halo, 
        :score, 
        :max_score, 
        :test_date,
        NOW()
    )";

    $stmt = $conn->prepare($sql);
    
    $result = $stmt->execute([
        ':nama' => $nama,
        ':email' => $email,
        ':usia' => isset($data['usia']) ? intval($data['usia']) : NULL,
        ':gender' => isset($data['gender']) ? $data['gender'] : NULL,
        ':visus_kanan' => isset($data['visus_kanan']) ? intval($data['visus_kanan']) : NULL,
        ':visus_kiri' => isset($data['visus_kiri']) ? intval($data['visus_kiri']) : NULL,
        ':color_test' => isset($data['color_test']) ? $data['color_test'] : NULL,
        ':astigmatism' => isset($data['astigmatism']) ? $data['astigmatism'] : NULL,
        ':contrast' => isset($data['contrast']) ? $data['contrast'] : NULL,
        ':night_vision' => isset($data['night_vision']) ? $data['night_vision'] : NULL,
        ':halo' => isset($data['halo']) ? $data['halo'] : NULL,
        ':score' => isset($data['score']) ? intval($data['score']) : 0,
        ':max_score' => isset($data['max_score']) ? intval($data['max_score']) : 5,
        ':test_date' => isset($data['test_date']) ? $data['test_date'] : date('Y-m-d H:i:s')
    ]);

    if ($result) {
        $lastId = $conn->lastInsertId();
        
        $response = [
            'success' => true,
            'message' => 'Data berhasil disimpan ke database VisiHealth',
            'data' => [
                'id' => $lastId,
                'created_at' => date('Y-m-d H:i:s'),
                'database' => 'visihealth'
            ]
        ];
    } else {
        throw new Exception('Gagal menyimpan data ke database');
    }

} catch (PDOException $e) {
    // Error database
    error_log("Database error: " . $e->getMessage());
    
    // Berikan pesan error yang lebih user-friendly
    if ($e->getCode() == 1045) {
        $response['message'] = 'Koneksi database gagal. Periksa username dan password.';
    } elseif ($e->getCode() == 1049) {
        $response['message'] = 'Database visihealth tidak ditemukan. Silakan buat database terlebih dahulu.';
    } else {
        $response['message'] = 'Terjadi kesalahan database: ' . $e->getMessage();
    }
    
} catch (Exception $e) {
    // Error lainnya
    error_log("General error: " . $e->getMessage());
    $response['message'] = $e->getMessage();
}

// Kirim response
echo json_encode($response);

/**
 * Fungsi untuk mengecek dan membuat tabel jika tidak ada
 */
function checkAndCreateTable($conn) {
    $checkTable = "SHOW TABLES LIKE 'hasil_tes_mata'";
    $tableExists = $conn->query($checkTable)->rowCount() > 0;
    
    if (!$tableExists) {
        $createTable = "CREATE TABLE hasil_tes_mata (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            usia INT,
            gender ENUM('L', 'P'),
            visus_kanan INT,
            visus_kiri INT,
            color_test VARCHAR(50),
            astigmatism ENUM('ya', 'tidak'),
            contrast ENUM('tinggi', 'sedang', 'rendah'),
            night_vision ENUM('tidak', 'sedikit', 'sering'),
            halo ENUM('tidak', 'kadang', 'sering'),
            score INT,
            max_score INT,
            test_date DATETIME,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_email (email),
            INDEX idx_created_at (created_at)
        )";
        
        $conn->exec($createTable);
        error_log("Tabel hasil_tes_mata berhasil dibuat di database visihealth");
    }
}
?>