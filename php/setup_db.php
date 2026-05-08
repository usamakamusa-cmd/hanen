<?php
/**
 * HAVEN OF HOPE FOUNDATION UGANDA
 * Database Setup Script
 * 
 * Run this script ONCE to create all required database tables.
 * Access it via: http://yourdomain.com/php/setup_db.php
 * Delete or restrict this file after setup is complete.
 */

define('HOH_APP', true);
require_once 'config.php';

$pdo = getDB();
$errors = [];
$created = [];

// ===== CREATE DATABASE TABLES =====

// 1. Children Registrations Table
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS child_registrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            reg_number VARCHAR(40) UNIQUE NOT NULL,
            child_fullname VARCHAR(150) NOT NULL,
            date_of_birth DATE,
            age INT,
            gender VARCHAR(20),
            place_of_birth VARCHAR(200),
            current_address TEXT,
            parent_guardian_name VARCHAR(150),
            relationship VARCHAR(50),
            parent_phone VARCHAR(30),
            parent_email VARCHAR(100),
            parent_address TEXT,
            medical_conditions TEXT,
            allergies TEXT,
            vaccination_status VARCHAR(50),
            current_medications TEXT,
            current_school VARCHAR(200),
            class_grade VARCHAR(50),
            special_learning_needs TEXT,
            program_education TINYINT(1) DEFAULT 0,
            program_health TINYINT(1) DEFAULT 0,
            program_recreation TINYINT(1) DEFAULT 0,
            program_other VARCHAR(200),
            emergency_contact1_name VARCHAR(150),
            emergency_contact1_relationship VARCHAR(100),
            emergency_contact1_phone VARCHAR(30),
            emergency_contact2_name VARCHAR(150),
            emergency_contact2_relationship VARCHAR(100),
            emergency_contact2_phone VARCHAR(30),
            additional_notes TEXT,
            declaration_name VARCHAR(150),
            declaration_date DATE,
            status ENUM('Pending','Approved','Active','Rejected') DEFAULT 'Pending',
            registered_by VARCHAR(100) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $created[] = 'child_registrations';
} catch (PDOException $e) {
    $errors[] = 'child_registrations: ' . $e->getMessage();
}

// 2. Donor Commitments Table
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS donor_commitments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ref_number VARCHAR(30) UNIQUE NOT NULL,
            donor_type ENUM('donation_commitment','donor_registration','partnership_application') NOT NULL,
            full_name VARCHAR(200) NOT NULL,
            contact_person VARCHAR(150),
            phone VARCHAR(30),
            email VARCHAR(100),
            physical_address TEXT,
            support_type_financial TINYINT(1) DEFAULT 0,
            support_type_inkind TINYINT(1) DEFAULT 0,
            support_type_partnership TINYINT(1) DEFAULT 0,
            support_type_volunteer TINYINT(1) DEFAULT 0,
            support_type_other VARCHAR(200),
            amount VARCHAR(100),
            inkind_items TEXT,
            purpose VARCHAR(100),
            purpose_other VARCHAR(200),
            contribution_frequency VARCHAR(50),
            payment_method VARCHAR(50),
            recognition_preference VARCHAR(50),
            participation_mode VARCHAR(50),
            engagement_method VARCHAR(50),
            area_general TINYINT(1) DEFAULT 0,
            area_education TINYINT(1) DEFAULT 0,
            area_health TINYINT(1) DEFAULT 0,
            area_community TINYINT(1) DEFAULT 0,
            area_events TINYINT(1) DEFAULT 0,
            additional_comments TEXT,
            description TEXT,
            status ENUM('Pending','Approved','Registered','Under Review','Rejected') DEFAULT 'Pending',
            received_by VARCHAR(100) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $created[] = 'donor_commitments';
} catch (PDOException $e) {
    $errors[] = 'donor_commitments: ' . $e->getMessage();
}

// 3. Contact Messages Table
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(150) NOT NULL,
            email VARCHAR(100),
            phone VARCHAR(30),
            subject VARCHAR(200),
            message TEXT NOT NULL,
            status ENUM('Unread','Read','Replied','Archived') DEFAULT 'Unread',
            admin_notes TEXT,
            replied_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $created[] = 'contact_messages';
} catch (PDOException $e) {
    $errors[] = 'contact_messages: ' . $e->getMessage();
}

// 4. Testimonials Table
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS testimonials (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(150) NOT NULL,
            location VARCHAR(100),
            role VARCHAR(50),
            rating INT DEFAULT 5,
            story TEXT NOT NULL,
            consent TINYINT(1) DEFAULT 1,
            status ENUM('Pending Review','Approved','Rejected') DEFAULT 'Pending Review',
            reviewed_by VARCHAR(100) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $created[] = 'testimonials';
} catch (PDOException $e) {
    $errors[] = 'testimonials: ' . $e->getMessage();
}

// 5. Admin Users Table
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admin_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(150),
            role ENUM('admin','director','deputy_director','staff') DEFAULT 'staff',
            email VARCHAR(100),
            last_login TIMESTAMP NULL,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $created[] = 'admin_users';

    // Insert default admin user
    $stmt = $pdo->prepare("SELECT id FROM admin_users WHERE username = 'admin'");
    $stmt->execute();
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO admin_users (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin', password_hash('hoh2024', PASSWORD_BCRYPT), 'Administrator', 'admin']);
        $stmt->execute(['director', password_hash('director2024', PASSWORD_BCRYPT), 'Director - Kamusa Basharu', 'director']);
    }
} catch (PDOException $e) {
    $errors[] = 'admin_users: ' . $e->getMessage();
}

// 6. Activity Logs Table
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS activity_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            admin_user VARCHAR(100),
            action VARCHAR(200),
            record_type VARCHAR(50),
            record_id VARCHAR(50),
            details TEXT,
            ip_address VARCHAR(50),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $created[] = 'activity_logs';
} catch (PDOException $e) {
    $errors[] = 'activity_logs: ' . $e->getMessage();
}

// Output result
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Database Setup | Haven of Hope Foundation Uganda</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; padding: 20px; }
        h1 { color: #1a7a1a; }
        .success { background: #d4edda; padding: 10px; border-radius: 5px; margin: 5px 0; color: #155724; }
        .error { background: #f8d7da; padding: 10px; border-radius: 5px; margin: 5px 0; color: #721c24; }
        .info { background: #d1ecf1; padding: 12px; border-radius: 5px; margin-top: 20px; }
    </style>
</head>
<body>
    <h1> Haven of Hope Foundation Uganda</h1>
    <h2>Database Setup</h2>
    <?php foreach ($created as $table): ?>
        <div class="success">✅ Table created/verified: <strong><?= $table ?></strong></div>
    <?php endforeach; ?>
    <?php foreach ($errors as $error): ?>
        <div class="error">❌ Error: <?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>
    <div class="info">
        <strong>⚠️ Important:</strong> Delete or restrict access to this file (<code>php/setup_db.php</code>) after setup is complete.<br><br>
        <strong>Default Admin Credentials:</strong><br>
        Username: <strong>admin</strong> | Password: <strong>hoh2024</strong><br>
        Username: <strong>director</strong> | Password: <strong>director2024</strong><br><br>
        <strong>Change these passwords immediately after first login.</strong>
    </div>
</body>
</html>
