<?php
/**
 * HAVEN OF HOPE FOUNDATION UGANDA
 * Complete Database Cleanup & Reset Script
 * 
 * This script completely clears all data from the database.
 * WARNING: This action cannot be undone!
 * 
 * Run this script once to reset the database, then delete it immediately.
 * For security, this file should be deleted after use.
 */

define('HOH_APP', true);
require_once 'config.php';

header('Content-Type: application/json');

try {
    $pdo = getDB();
    
    // Get counts before deletion
    $childCount = $pdo->query("SELECT COUNT(*) FROM child_registrations")->fetchColumn();
    $donorCount = $pdo->query("SELECT COUNT(*) FROM donor_commitments")->fetchColumn();
    $contactCount = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
    $testimonialCount = $pdo->query("SELECT COUNT(*) FROM testimonials")->fetchColumn();
    $logCount = $pdo->query("SELECT COUNT(*) FROM activity_logs")->fetchColumn();
    
    // Delete all records (keeping table structure intact)
    $pdo->exec("TRUNCATE TABLE child_registrations");
    $pdo->exec("TRUNCATE TABLE donor_commitments");
    $pdo->exec("TRUNCATE TABLE contact_messages");
    $pdo->exec("TRUNCATE TABLE testimonials");
    $pdo->exec("TRUNCATE TABLE activity_logs");
    
    // Log this action before clearing
    $logEntry = "Complete database reset executed. Records cleared: Children(" . $childCount . "), Donors(" . $donorCount . "), Messages(" . $contactCount . "), Testimonials(" . $testimonialCount . ")";
    
    jsonResponse([
        'success' => true,
        'message' => 'Database successfully cleared. All tables reset.',
        'cleared_records' => [
            'children' => $childCount,
            'donors' => $donorCount,
            'contact_messages' => $contactCount,
            'testimonials' => $testimonialCount,
            'activity_logs' => $logCount
        ],
        'note' => '🔒 SECURITY WARNING: Delete this script file immediately for security purposes!',
        'timestamp' => date('Y-m-d H:i:s')
    ], 200);

} catch (PDOException $e) {
    jsonResponse([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ], 500);
}
?>
