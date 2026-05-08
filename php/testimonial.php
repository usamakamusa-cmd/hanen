<?php
/**
 * HAVEN OF HOPE FOUNDATION UGANDA
 * Testimonial Submission Handler
 * 
 * Endpoint: POST /php/testimonial.php
 */

define('HOH_APP', true);
require_once 'config.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

// GET: fetch approved testimonials for public display
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $pdo = getDB();
        $stmt = $pdo->query("SELECT id, full_name, location, role, rating, story, created_at FROM testimonials WHERE status = 'Approved' ORDER BY created_at DESC LIMIT 20");
        jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);
    } catch (PDOException $e) {
        jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

// POST: submit new testimonial
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['error' => 'Method not allowed'], 405); }

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

if (empty($input['full_name']) || empty($input['story'])) {
    jsonResponse(['error' => 'Name and story are required', 'success' => false], 400);
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("INSERT INTO testimonials (full_name, location, role, rating, story, consent) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        sanitize($input['full_name']),
        sanitize($input['location'] ?? ''),
        sanitize($input['role'] ?? ''),
        intval($input['rating'] ?? 5),
        sanitize($input['story']),
        1
    ]);
    jsonResponse(['success' => true, 'message' => 'Thank you! Your testimonial will be reviewed and published shortly.'], 201);
} catch (PDOException $e) {
    jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
}
