<?php
// api/contacts_admin.php — Manajemen Pesan Kontak (Admin Only)
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../config/database.php';

if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $search  = trim($_GET['search'] ?? '');
    $filter  = $_GET['filter'] ?? 'all'; // all | read | unread
    $page    = max(1, intval($_GET['page'] ?? 1));
    $limit   = 10;
    $offset  = ($page - 1) * $limit;

    $where  = [];
    $params = [];

    if ($search !== '') {
        $where[]  = '(nama LIKE ? OR email LIKE ? OR pesan LIKE ?)';
        $params   = array_merge($params, ["%$search%", "%$search%", "%$search%"]);
    }
    if ($filter === 'read')   { $where[] = 'is_read=1'; }
    if ($filter === 'unread') { $where[] = 'is_read=0'; }

    $sql_where = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $total = $db->prepare("SELECT COUNT(*) FROM contacts $sql_where");
    $total->execute($params);
    $total_rows = $total->fetchColumn();

    $stmt = $db->prepare("SELECT * FROM contacts $sql_where ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
    $stmt->execute($params);

    echo json_encode([
        'success' => true,
        'data'    => $stmt->fetchAll(),
        'total'   => (int)$total_rows,
        'page'    => $page,
        'pages'   => ceil($total_rows / $limit),
        'unread'  => (int)$db->query('SELECT COUNT(*) FROM contacts WHERE is_read=0')->fetchColumn(),
    ]);
    exit;
}

if ($method === 'PUT') {
    parse_str(file_get_contents('php://input'), $data);
    $id      = intval($data['id']      ?? 0);
    $is_read = intval($data['is_read'] ?? 1);
    if (!$id) { http_response_code(422); echo json_encode(['success' => false, 'message' => 'ID tidak valid.']); exit; }
    $db->prepare('UPDATE contacts SET is_read=? WHERE id=?')->execute([$is_read, $id]);
    echo json_encode(['success' => true, 'message' => 'Status diperbarui.']);
    exit;
}

if ($method === 'DELETE') {
    parse_str(file_get_contents('php://input'), $data);
    $id = intval($data['id'] ?? 0);
    if (!$id) { http_response_code(422); echo json_encode(['success' => false, 'message' => 'ID tidak valid.']); exit; }
    $db->prepare('DELETE FROM contacts WHERE id=?')->execute([$id]);
    echo json_encode(['success' => true, 'message' => 'Pesan berhasil dihapus.']);
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan.']);
