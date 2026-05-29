<?php
// api/auth.php — Login / Register / Logout Admin
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? '';

// ---- LOGOUT ----
if ($action === 'logout') {
    session_destroy();
    echo json_encode(['success' => true, 'message' => 'Berhasil logout.']);
    exit;
}

// ---- STATUS ----
if ($action === 'status') {
    echo json_encode([
        'success'      => true,
        'logged_in'    => !empty($_SESSION['admin_id']),
        'admin_nama'   => $_SESSION['admin_nama'] ?? null,
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

// ---- LOGIN ----
if ($action === 'login') {
    $username = trim($data['username'] ?? '');
    $password = trim($data['password'] ?? '');

    if (empty($username) || empty($password)) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Username dan password wajib diisi.']);
        exit;
    }

    try {
        $db   = getDB();
        $stmt = $db->prepare('SELECT * FROM admins WHERE username=? OR email=? LIMIT 1');
        $stmt->execute([$username, $username]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($password, $admin['password'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Username atau password salah.']);
            exit;
        }

        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_nama'] = $admin['nama'];
        echo json_encode(['success' => true, 'message' => 'Login berhasil.', 'nama' => $admin['nama']]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// ---- REGISTER ----
if ($action === 'register') {
    $nama     = trim($data['nama']     ?? '');
    $username = trim($data['username'] ?? '');
    $email    = trim($data['email']    ?? '');
    $password = trim($data['password'] ?? '');
    $konfirm  = trim($data['konfirmasi']?? '');

    $errors = [];
    if (empty($nama))     $errors[] = 'Nama wajib diisi.';
    if (empty($username)) $errors[] = 'Username wajib diisi.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $konfirm) $errors[] = 'Konfirmasi password tidak cocok.';

    if (!empty($errors)) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
        exit;
    }

    try {
        $db = getDB();

        // Cek duplikat
        $cek = $db->prepare('SELECT id FROM admins WHERE username=? OR email=?');
        $cek->execute([$username, $email]);
        if ($cek->fetch()) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => 'Username atau email sudah digunakan.']);
            exit;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $db->prepare('INSERT INTO admins (nama, username, email, password) VALUES (?, ?, ?, ?)');
        $stmt->execute([$nama, $username, $email, $hash]);
        echo json_encode(['success' => true, 'message' => 'Akun admin berhasil dibuat. Silakan login.']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Action tidak dikenali.']);
