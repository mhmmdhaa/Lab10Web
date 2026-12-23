<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

try {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        echo json_encode([
            'success' => false,
            'message' => 'Method tidak diizinkan.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $conn = new mysqli(
        $config['host'],
        $config['username'],
        $config['password'],
        $config['db_name']
    );

    if ($conn->connect_error) {
        throw new RuntimeException('Koneksi database gagal.');
    }

    $conn->set_charset('utf8mb4');

    $keywordRaw = $_GET['q'] ?? '';
    $keyword = is_string($keywordRaw) ? trim($keywordRaw) : '';
    $perPage = 10;
    $requestedPage = $_GET['page'] ?? 1;
    $pageRaw = is_string($requestedPage) || is_int($requestedPage)
        ? filter_var($requestedPage, FILTER_VALIDATE_INT)
        : false;
    $page = ($pageRaw !== false && $pageRaw !== null && $pageRaw > 0) ? $pageRaw : 1;
    $like = '%' . $keyword . '%';

    // Hitung total data sesuai keyword
    $countSql = 'SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?';
    $countStmt = $conn->prepare($countSql);
    if (!$countStmt) {
        throw new RuntimeException('Gagal menyiapkan query count.');
    }
    $countStmt->bind_param('s', $like);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $total = (int) ($countResult->fetch_assoc()['total'] ?? 0);
    $countStmt->close();

    $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 0;
    $page = $totalPages > 0 ? min($page, $totalPages) : 1;
    $offset = ($page - 1) * $perPage;

    // Ambil data halaman aktif
    $dataSql = 'SELECT id, judul, kategori, status, tag, isi FROM artikel WHERE judul LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?';
    $dataStmt = $conn->prepare($dataSql);
    if (!$dataStmt) {
        throw new RuntimeException('Gagal menyiapkan query data.');
    }
    $dataStmt->bind_param('sii', $like, $perPage, $offset);
    $dataStmt->execute();
    $result = $dataStmt->get_result();

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'id' => (int) $row['id'],
            'judul' => (string) $row['judul'],
            'kategori' => (string) $row['kategori'],
            'status' => (string) $row['status'],
            'tag' => (string) $row['tag'],
            'isi' => (string) $row['isi'],
        ];
    }
    $dataStmt->close();

    $conn->close();

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $items,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
        ],
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    error_log('[artikel-list.php] ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.',
    ], JSON_UNESCAPED_UNICODE);
}