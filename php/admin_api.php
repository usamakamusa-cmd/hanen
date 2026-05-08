<?php
/**
 * HAVEN OF HOPE FOUNDATION UGANDA
 * Admin API Handler
 * 
 * All admin operations require authentication.
 * Endpoint: /php/admin_api.php?action=ACTION_NAME
 */

define('HOH_APP', true);
require_once 'config.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

// ===== AUTHENTICATION =====
function checkAuth() {
    if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
        jsonResponse(['error' => 'Unauthorized. Please login.', 'redirect' => 'login.html'], 401);
    }
}

$action = $_GET['action'] ?? '';
$pdo = getDB();

switch ($action) {

    // ===== LOGIN =====
    case 'login':
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $username = sanitize($input['username'] ?? '');
        $password = $input['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? AND is_active = 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_user'] = $user['full_name'];
            $_SESSION['admin_role'] = $user['role'];
            $_SESSION['admin_id'] = $user['id'];

            $pdo->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);
            $pdo->prepare("INSERT INTO activity_logs (admin_user, action, ip_address) VALUES (?, ?, ?)")
                ->execute([$user['full_name'], 'Admin Login', $_SERVER['REMOTE_ADDR'] ?? '']);

            jsonResponse(['success' => true, 'user' => $user['full_name'], 'role' => $user['role']]);
        } else {
            jsonResponse(['success' => false, 'error' => 'Invalid credentials'], 401);
        }
        break;

    // ===== LOGOUT =====
    case 'logout':
        session_destroy();
        jsonResponse(['success' => true, 'message' => 'Logged out successfully']);
        break;

    // ===== DASHBOARD STATS =====
    case 'dashboard_stats':
        checkAuth();
        $stats = [
            'children' => $pdo->query("SELECT COUNT(*) FROM child_registrations")->fetchColumn(),
            'donors'   => $pdo->query("SELECT COUNT(*) FROM donor_commitments")->fetchColumn(),
            'messages' => $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'Unread'")->fetchColumn(),
            'testimonials' => $pdo->query("SELECT COUNT(*) FROM testimonials WHERE status = 'Pending Review'")->fetchColumn(),
            'total_messages' => $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn(),
            'total_testimonials' => $pdo->query("SELECT COUNT(*) FROM testimonials")->fetchColumn(),
        ];
        jsonResponse(['success' => true, 'data' => $stats]);
        break;

    // ===== GET CHILDREN =====
    case 'get_children':
        checkAuth();
        $page = intval($_GET['page'] ?? 1);
        $limit = intval($_GET['limit'] ?? 20);
        $search = sanitize($_GET['search'] ?? '');
        $status = sanitize($_GET['status'] ?? '');
        $offset = ($page - 1) * $limit;

        $where = '1=1';
        $params = [];
        if ($search) { $where .= ' AND (child_fullname LIKE ? OR parent_guardian_name LIKE ? OR reg_number LIKE ?)'; $params = array_merge($params, ["%$search%", "%$search%", "%$search%"]); }
        if ($status) { $where .= ' AND status = ?'; $params[] = $status; }

        $total = $pdo->prepare("SELECT COUNT(*) FROM child_registrations WHERE $where");
        $total->execute($params);
        $totalCount = $total->fetchColumn();

        $stmt = $pdo->prepare("SELECT * FROM child_registrations WHERE $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
        $stmt->execute($params);

        jsonResponse(['success' => true, 'data' => $stmt->fetchAll(), 'total' => $totalCount, 'page' => $page, 'limit' => $limit]);
        break;

    // ===== GET DONORS =====
    case 'get_donors':
        checkAuth();
        $page = intval($_GET['page'] ?? 1);
        $limit = intval($_GET['limit'] ?? 20);
        $search = sanitize($_GET['search'] ?? '');
        $type = sanitize($_GET['type'] ?? '');
        $offset = ($page - 1) * $limit;

        $where = '1=1';
        $params = [];
        if ($search) { $where .= ' AND (full_name LIKE ? OR ref_number LIKE ?)'; $params = array_merge($params, ["%$search%", "%$search%"]); }
        if ($type) { $where .= ' AND donor_type = ?'; $params[] = $type; }

        $total = $pdo->prepare("SELECT COUNT(*) FROM donor_commitments WHERE $where");
        $total->execute($params);

        $stmt = $pdo->prepare("SELECT * FROM donor_commitments WHERE $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
        $stmt->execute($params);

        jsonResponse(['success' => true, 'data' => $stmt->fetchAll(), 'total' => $total->fetchColumn(), 'page' => $page, 'limit' => $limit]);
        break;

    // ===== GET MESSAGES =====
    case 'get_messages':
        checkAuth();
        $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 50");
        jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);
        break;

    // ===== GET TESTIMONIALS =====
    case 'get_testimonials':
        checkAuth();
        $status = sanitize($_GET['status'] ?? '');
        $where = $status ? "WHERE status = ?" : "";
        $stmt = $pdo->prepare("SELECT * FROM testimonials $where ORDER BY created_at DESC");
        $stmt->execute($status ? [$status] : []);
        jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);
        break;

    // ===== UPDATE CHILD STATUS =====
    case 'update_child_status':
        checkAuth();
        $input = json_decode(file_get_contents('php://input'), true);
        $id = intval($input['id'] ?? 0);
        $status = sanitize($input['status'] ?? '');
        if (!$id || !$status) { jsonResponse(['error' => 'Invalid input'], 400); }
        $pdo->prepare("UPDATE child_registrations SET status = ? WHERE id = ?")->execute([$status, $id]);
        $pdo->prepare("INSERT INTO activity_logs (admin_user, action, record_type, record_id) VALUES (?, ?, ?, ?)")
            ->execute([$_SESSION['admin_user'] ?? 'admin', 'Updated status to '.$status, 'child', $id]);
        jsonResponse(['success' => true, 'message' => 'Status updated']);
        break;

    // ===== APPROVE TESTIMONIAL =====
    case 'approve_testimonial':
        checkAuth();
        $input = json_decode(file_get_contents('php://input'), true);
        $id = intval($input['id'] ?? 0);
        $status = sanitize($input['status'] ?? 'Approved');
        $pdo->prepare("UPDATE testimonials SET status = ?, reviewed_by = ? WHERE id = ?")->execute([$status, $_SESSION['admin_user'] ?? 'admin', $id]);
        jsonResponse(['success' => true]);
        break;

    // ===== DELETE RECORD =====
    case 'delete_record':
        checkAuth();
        $input = json_decode(file_get_contents('php://input'), true);
        $type = sanitize($input['type'] ?? '');
        $id = intval($input['id'] ?? 0);
        $tables = ['child' => 'child_registrations', 'donor' => 'donor_commitments', 'message' => 'contact_messages', 'testimonial' => 'testimonials'];
        if (!isset($tables[$type]) || !$id) { jsonResponse(['error' => 'Invalid input'], 400); }
        $pdo->prepare("DELETE FROM {$tables[$type]} WHERE id = ?")->execute([$id]);
        jsonResponse(['success' => true, 'message' => 'Record deleted']);
        break;

    // ===== MARK MESSAGE READ =====
    case 'mark_message_read':
        checkAuth();
        $id = intval($_GET['id'] ?? 0);
        $pdo->prepare("UPDATE contact_messages SET status = 'Read' WHERE id = ?")->execute([$id]);
        jsonResponse(['success' => true]);
        break;

    default:
        jsonResponse(['error' => 'Unknown action: ' . $action], 400);
}
