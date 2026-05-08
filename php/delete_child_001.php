<?php
/**
 * HAVEN OF HOPE FOUNDATION UGANDA
 * Delete Child Record Script
 * 
 * This script deletes the first registered child (id = 1) from the database.
 * All other records (id 2+) will remain intact.
 * 
 * Run this script once, then delete it for security.
 */

define('HOH_APP', true);
require_once 'config.php';

header('Content-Type: application/json');

try {
    $pdo = getDB();
    
    // First, retrieve the child record to confirm it exists
    $stmt = $pdo->prepare("SELECT id, reg_number, child_fullname FROM child_registrations WHERE id = 1");
    $stmt->execute();
    $child = $stmt->fetch();
    
    if (!$child) {
        jsonResponse(['success' => false, 'error' => 'No child found with id 1'], 404);
    }
    
    // Delete the record
    $deleteStmt = $pdo->prepare("DELETE FROM child_registrations WHERE id = 1");
    $deleteStmt->execute();
    
    // Log the action
    $pdo->prepare("INSERT INTO activity_logs (action, record_type, record_id, details, ip_address) VALUES (?, ?, ?, ?, ?)")
        ->execute(['Child Record Deleted', 'child', $child['reg_number'], 'Deleted: ' . $child['child_fullname'] . ' (ID: 1)', $_SERVER['REMOTE_ADDR'] ?? 'CLI']);
    
    jsonResponse([
        'success' => true,
        'message' => 'Child record deleted successfully',
        'deleted_child' => [
            'id' => $child['id'],
            'reg_number' => $child['reg_number'],
            'child_fullname' => $child['child_fullname']
        ],
        'note' => 'Please delete this script file for security purposes.'
    ], 200);

} catch (PDOException $e) {
    jsonResponse([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ], 500);
}
?>
