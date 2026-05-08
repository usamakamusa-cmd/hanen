<?php
/**
 * HAVEN OF HOPE FOUNDATION UGANDA
 * Contact Form Handler
 * 
 * Endpoint: POST /php/contact.php
 */

define('HOH_APP', true);
require_once 'config.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['error' => 'Method not allowed'], 405); }

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

if (empty($input['full_name']) || empty($input['phone']) || empty($input['message'])) {
    jsonResponse(['error' => 'Name, phone and message are required', 'success' => false], 400);
}

$data = [
    'full_name' => sanitize($input['full_name'] ?? ''),
    'email'     => sanitize($input['email'] ?? ''),
    'phone'     => sanitize($input['phone'] ?? ''),
    'subject'   => sanitize($input['subject'] ?? 'General Inquiry'),
    'message'   => sanitize($input['message'] ?? ''),
    'status'    => 'Unread',
];

try {
    $pdo = getDB();
    $sql = "INSERT INTO contact_messages (full_name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$data['full_name'], $data['email'], $data['phone'], $data['subject'], $data['message']]);

    jsonResponse(['success' => true, 'message' => 'Message received. We will contact you within 24–48 hours.'], 201);

} catch (PDOException $e) {
    jsonResponse(['success' => false, 'error' => 'Failed to send message: ' . $e->getMessage()], 500);
}
