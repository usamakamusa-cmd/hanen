<?php
/**
 * HAVEN OF HOPE FOUNDATION UGANDA
 * Child Registration Handler
 * 
 * Endpoint: POST /php/register_child.php
 * Content-Type: application/json
 */

define('HOH_APP', true);
require_once 'config.php';

// Allow CORS for local development
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST; // Fallback to form data
}

// Validate required fields
$required = ['child_fullname', 'parent_guardian_name', 'parent_phone'];
foreach ($required as $field) {
    if (empty($input[$field])) {
        jsonResponse(['error' => "Required field missing: $field", 'success' => false], 400);
    }
}

// Generate registration number
$regNumber = generateRegNumber('HOH-CHILD');

// Prepare data
$data = [
    'reg_number'                    => $regNumber,
    'child_fullname'                => sanitize($input['child_fullname'] ?? ''),
    'date_of_birth'                 => $input['date_of_birth'] ?? null,
    'age'                           => intval($input['age'] ?? 0),
    'gender'                        => sanitize($input['gender'] ?? ''),
    'place_of_birth'                => sanitize($input['place_of_birth'] ?? ''),
    'current_address'               => sanitize($input['current_address'] ?? ''),
    'parent_guardian_name'          => sanitize($input['parent_guardian_name'] ?? ''),
    'relationship'                  => sanitize($input['relationship'] ?? ''),
    'parent_phone'                  => sanitize($input['parent_phone'] ?? ''),
    'parent_email'                  => sanitize($input['parent_email'] ?? ''),
    'parent_address'                => sanitize($input['parent_address'] ?? ''),
    'medical_conditions'            => sanitize($input['medical_conditions'] ?? ''),
    'allergies'                     => sanitize($input['allergies'] ?? ''),
    'vaccination_status'            => sanitize($input['vaccination_status'] ?? ''),
    'current_medications'           => sanitize($input['current_medications'] ?? ''),
    'current_school'                => sanitize($input['current_school'] ?? ''),
    'class_grade'                   => sanitize($input['class_grade'] ?? ''),
    'special_learning_needs'        => sanitize($input['special_learning_needs'] ?? ''),
    'program_education'             => intval($input['program_education'] ?? 0),
    'program_health'                => intval($input['program_health'] ?? 0),
    'program_recreation'            => intval($input['program_recreation'] ?? 0),
    'program_other'                 => sanitize($input['program_other'] ?? ''),
    'emergency_contact1_name'       => sanitize($input['emergency_contact1_name'] ?? ''),
    'emergency_contact1_relationship' => sanitize($input['emergency_contact1_relationship'] ?? ''),
    'emergency_contact1_phone'      => sanitize($input['emergency_contact1_phone'] ?? ''),
    'emergency_contact2_name'       => sanitize($input['emergency_contact2_name'] ?? ''),
    'emergency_contact2_relationship' => sanitize($input['emergency_contact2_relationship'] ?? ''),
    'emergency_contact2_phone'      => sanitize($input['emergency_contact2_phone'] ?? ''),
    'additional_notes'              => sanitize($input['additional_notes'] ?? ''),
    'declaration_name'              => sanitize($input['declaration_name'] ?? ''),
    'declaration_date'              => $input['declaration_date'] ?? date('Y-m-d'),
    'status'                        => 'Pending',
];

try {
    $pdo = getDB();
    $sql = "INSERT INTO child_registrations (" . implode(', ', array_keys($data)) . ")
            VALUES (:" . implode(', :', array_keys($data)) . ")";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    $insertId = $pdo->lastInsertId();

    // Log the action
    $logStmt = $pdo->prepare("INSERT INTO activity_logs (action, record_type, record_id, details, ip_address) VALUES (?, ?, ?, ?, ?)");
    $logStmt->execute(['Child Registration Submitted', 'child', $regNumber, 'Child: ' . $data['child_fullname'], $_SERVER['REMOTE_ADDR'] ?? '']);

    jsonResponse([
        'success' => true,
        'message' => 'Child registration submitted successfully!',
        'reg_number' => $regNumber,
        'id' => $insertId,
        'child_name' => $data['child_fullname'],
        'date' => date('Y-m-d'),
    ], 201);

} catch (PDOException $e) {
    jsonResponse([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ], 500);
}
