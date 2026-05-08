<?php
/**
 * HAVEN OF HOPE FOUNDATION UGANDA
 * Database Reset Script - Delete All Children
 * 
 * This script completely clears all child registrations from the database.
 * WARNING: This action cannot be undone!
 * 
 * Run this script once, then delete it for security.
 */

define('HOH_APP', true);
require_once 'config.php';

header('Content-Type: application/json');

try {
    $pdo = getDB();
    
    // Get count of children before deletion
    $countBefore = $pdo->query("SELECT COUNT(*) FROM child_registrations")->fetchColumn();
    
    // Get all children to log deletion
    $allChildren = $pdo->query("SELECT id, reg_number, child_fullname FROM child_registrations")->fetchAll();
    
    // Clear all child registrations
    $pdo->exec("TRUNCATE TABLE child_registrations");
    
    // Log the action
    $pdo->prepare("INSERT INTO activity_logs (action, record_type, details, ip_address) VALUES (?, ?, ?, ?)")
        ->execute(['Database Reset - All Children Deleted', 'child', "Deleted all $countBefore child records", $_SERVER['REMOTE_ADDR'] ?? 'CLI']);
    
    jsonResponse([
        'success' => true,
        'message' => 'Database reset successfully. All child registrations deleted.',
        'deleted_count' => $countBefore,
        'deleted_children' => $allChildren,
        'note' => 'Please delete this script file for security purposes.'
    ], 200);

} catch (PDOException $e) {
    jsonResponse([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ], 500);
}
?>
