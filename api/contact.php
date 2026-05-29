<?php
// api/contact.php — Endpoint kirim pesan kontak
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

$nama      = trim($data['nama']      ?? '');
$email     = trim($data['email']     ?? '');
$whatsapp  = trim($data['whatsapp']  ?? '');
$pesan     = trim($data['pesan']     ?? '');

// Validasi
$errors = [];
if (empty($nama))     $errors[] = 'Nama wajib diisi.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
if (empty($whatsapp)) $errors[] = 'Nomor WhatsApp wajib diisi.';
if (empty($pesan))    $errors[] = 'Pesan wajib diisi.';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

try {
    $db   = getDB();
    $stmt = $db->prepare(
        'INSERT INTO contacts (nama, email, whatsapp, pesan) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$nama, $email, $whatsapp, $pesan]);
    echo json_encode(['success' => true, 'message' => 'Pesan berhasil dikirim! Terima kasih.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan pesan: ' . $e->getMessage()]);
}
