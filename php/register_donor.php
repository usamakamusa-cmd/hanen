<?php
/**
 * HAVEN OF HOPE FOUNDATION UGANDA
 * Donor Registration & Commitment Handler
 * 
 * Endpoint: POST /php/register_donor.php
 * Content-Type: application/json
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

// Validate
if (empty($input['full_name'])) {
    jsonResponse(['error' => 'Full name is required', 'success' => false], 400);
}
if (empty($input['donor_type'])) {
    jsonResponse(['error' => 'Donor type is required', 'success' => false], 400);
}

$refNumber = generateRegNumber('HOH-DON');

$data = [
    'ref_number'             => $refNumber,
    'donor_type'             => sanitize($input['donor_type'] ?? 'donation_commitment'),
    'full_name'              => sanitize($input['full_name'] ?? ''),
    'contact_person'         => sanitize($input['contact_person'] ?? ''),
    'phone'                  => sanitize($input['phone'] ?? ''),
    'email'                  => sanitize($input['email'] ?? ''),
    'physical_address'       => sanitize($input['physical_address'] ?? ''),
    'support_type_financial' => intval($input['support_type_financial'] ?? 0),
    'support_type_inkind'    => intval($input['support_type_inkind'] ?? 0),
    'support_type_partnership' => intval($input['support_type_partnership'] ?? 0),
    'support_type_volunteer' => intval($input['support_type_volunteer'] ?? 0),
    'support_type_other'     => sanitize($input['support_type_other'] ?? ''),
    'amount'                 => sanitize($input['amount'] ?? ''),
    'inkind_items'           => sanitize($input['inkind_items'] ?? ''),
    'purpose'                => sanitize($input['purpose'] ?? ''),
    'purpose_other'          => sanitize($input['purpose_other'] ?? ''),
    'contribution_frequency' => sanitize($input['contribution_frequency'] ?? ''),
    'payment_method'         => sanitize($input['payment_method'] ?? ''),
    'recognition_preference' => sanitize($input['recognition_preference'] ?? ''),
    'participation_mode'     => sanitize($input['participation_mode'] ?? ''),
    'engagement_method'      => sanitize($input['engagement_method'] ?? ''),
    'area_general'           => intval($input['area_general'] ?? 0),
    'area_education'         => intval($input['area_education'] ?? 0),
    'area_health'            => intval($input['area_health'] ?? 0),
    'area_community'         => intval($input['area_community'] ?? 0),
    'area_events'            => intval($input['area_events'] ?? 0),
    'additional_comments'    => sanitize($input['additional_comments'] ?? ''),
    'description'            => sanitize($input['description'] ?? ''),
    'status'                 => ($input['donor_type'] === 'donor_registration') ? 'Registered' : 
                                (($input['donor_type'] === 'partnership_application') ? 'Under Review' : 'Pending'),
];

try {
    $pdo = getDB();
    $sql = "INSERT INTO donor_commitments (" . implode(', ', array_keys($data)) . ")
            VALUES (:" . implode(', :', array_keys($data)) . ")";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);

    // Log action
    $logStmt = $pdo->prepare("INSERT INTO activity_logs (action, record_type, record_id, details, ip_address) VALUES (?, ?, ?, ?, ?)");
    $logStmt->execute([$data['donor_type'] . ' submitted', 'donor', $refNumber, 'Donor: ' . $data['full_name'], $_SERVER['REMOTE_ADDR'] ?? '']);

    jsonResponse([
        'success' => true,
        'message' => 'Donor registration submitted successfully!',
        'ref_number' => $refNumber,
        'donor_name' => $data['full_name'],
        'status' => $data['status'],
        'date' => date('Y-m-d'),
    ], 201);

} catch (PDOException $e) {
    jsonResponse(['success' => false, 'error' => 'Database error: ' . $e->getMessage()], 500);
}
