<?php
// api/projects.php — CRUD Galeri Proyek
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

// GET publik — tampilkan semua proyek
if ($method === 'GET') {
    try {
        $db   = getDB();
        $stmt = $db->query('SELECT * FROM projects ORDER BY created_at DESC');
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// Semua method selain GET butuh login admin
if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Silakan login.']);
    exit;
}

$db = getDB();

if ($method === 'POST') {
    // Tambah proyek baru (dengan upload gambar opsional)
    $judul      = trim($_POST['judul']      ?? '');
    $deskripsi  = trim($_POST['deskripsi']  ?? '');
    $teknologi  = trim($_POST['teknologi']  ?? '');
    $link_demo  = trim($_POST['link_demo']  ?? '');
    $link_github= trim($_POST['link_github']?? '');
    $gambar     = null;

    if (empty($judul) || empty($deskripsi)) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Judul dan deskripsi wajib diisi.']);
        exit;
    }

    if (!empty($_FILES['gambar']['tmp_name'])) {
        $ext    = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $nama_file = uniqid('proj_') . '.' . $ext;
        $target = __DIR__ . '/../assets/img/projects/' . $nama_file;
        if (!is_dir(dirname($target))) mkdir(dirname($target), 0755, true);
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
            $gambar = $nama_file;
        }
    }

    try {
        $stmt = $db->prepare(
            'INSERT INTO projects (judul, deskripsi, teknologi, gambar, link_demo, link_github)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$judul, $deskripsi, $teknologi, $gambar, $link_demo, $link_github]);
        echo json_encode(['success' => true, 'message' => 'Proyek berhasil ditambahkan.', 'id' => $db->lastInsertId()]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

if ($method === 'PUT') {
    parse_str(file_get_contents('php://input'), $data);
    $id         = intval($data['id']         ?? 0);
    $judul      = trim($data['judul']        ?? '');
    $deskripsi  = trim($data['deskripsi']    ?? '');
    $teknologi  = trim($data['teknologi']    ?? '');
    $link_demo  = trim($data['link_demo']    ?? '');
    $link_github= trim($data['link_github']  ?? '');

    if (!$id || empty($judul)) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'ID dan Judul wajib diisi.']);
        exit;
    }
    try {
        $stmt = $db->prepare(
            'UPDATE projects SET judul=?, deskripsi=?, teknologi=?, link_demo=?, link_github=? WHERE id=?'
        );
        $stmt->execute([$judul, $deskripsi, $teknologi, $link_demo, $link_github, $id]);
        echo json_encode(['success' => true, 'message' => 'Proyek berhasil diperbarui.']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

if ($method === 'DELETE') {
    parse_str(file_get_contents('php://input'), $data);
    $id = intval($data['id'] ?? 0);
    if (!$id) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'ID tidak valid.']);
        exit;
    }
    try {
        // Hapus gambar jika ada
        $row = $db->prepare('SELECT gambar FROM projects WHERE id=?');
        $row->execute([$id]);
        $proj = $row->fetch();
        if ($proj && $proj['gambar']) {
            $path = __DIR__ . '/../assets/img/projects/' . $proj['gambar'];
            if (file_exists($path)) unlink($path);
        }
        $db->prepare('DELETE FROM projects WHERE id=?')->execute([$id]);
        echo json_encode(['success' => true, 'message' => 'Proyek berhasil dihapus.']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan.']);
