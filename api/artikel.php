<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

/**
 * Validasi autentikasi session Praktikum 11
 */
function requireApiAuth(): void
{
    if (
        !isset($_SESSION['user']) &&
        !isset($_SESSION['user_id']) &&
        !isset($_SESSION['is_login'])
    ) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized: Silakan login terlebih dahulu'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

try {
    $db = new Database();

    // 1. GET: Mengambil seluruh data artikel
    if ($method === 'GET') {
        $data = $db->getAllArtikel();
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 2. POST: Menambah artikel baru (Wajib Login)
    if ($method === 'POST') {
        requireApiAuth();

        $input    = json_decode(file_get_contents('php://input'), true);
        $judul    = trim($input['judul'] ?? '');
        $kategori = trim($input['kategori'] ?? 'Umum');
        $status   = trim($input['status'] ?? 'Published');
        $tag      = trim($input['tag'] ?? 'API');
        $isi      = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($db->insertArtikel($judul, $kategori, $status, $tag, $isi)) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // 3. PUT / PATCH: Memperbarui artikel berdasarkan ?id=... (Wajib Login)
    if ($method === 'PUT' || $method === 'PATCH') {
        requireApiAuth();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID artikel tidak valid'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $input    = json_decode(file_get_contents('php://input'), true);
        $judul    = trim($input['judul'] ?? '');
        $kategori = trim($input['kategori'] ?? 'Umum');
        $status   = trim($input['status'] ?? 'Published');
        $tag      = trim($input['tag'] ?? 'API');
        $isi      = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($db->updateArtikel($id, $judul, $kategori, $status, $tag, $isi)) {
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil diperbarui'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal memperbarui artikel'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // 4. DELETE: Menghapus artikel berdasarkan ?id=... (Wajib Login)
    if ($method === 'DELETE') {
        requireApiAuth();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID artikel tidak valid'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($db->deleteArtikel($id)) {
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil dihapus'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menghapus artikel'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ], JSON_UNESCAPED_UNICODE);
}