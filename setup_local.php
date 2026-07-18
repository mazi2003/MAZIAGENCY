<?php
// setup_local.php — One-click local setup for Mazi Agency
// Run this ONCE at http://localhost/setup_local.php
// It creates the database, all tables, and the admin account.

$host   = 'localhost';
$user   = 'root';
$pass   = '';
$dbname = 'mazi_agency';

// ================================================================
// Admin credentials to create
// ================================================================
$admin_name     = 'Abdul Nour';
$admin_email    = 'admin@maziagency.com';
$admin_password = 'Mazi@2024';
$admin_role     = 'admin';

$errors  = [];
$success = [];

try {
    // 1. Connect without selecting DB
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $success[] = "✅ Database <strong>{$dbname}</strong> created (or already exists).";

    // 3. Select DB
    $pdo->exec("USE `{$dbname}`");

    // 4. Create all tables
    $tables = [
        "CREATE TABLE IF NOT EXISTS `agencies` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(255) NOT NULL,
            `slug` VARCHAR(255) UNIQUE NOT NULL,
            `logo_url` VARCHAR(255) NULL,
            `primary_color` VARCHAR(50) DEFAULT '#0d47a1',
            `is_active` TINYINT(1) DEFAULT 1,
            `subscription_status` VARCHAR(50) DEFAULT 'trial',
            `package_type` VARCHAR(100) NULL,
            `trial_ends_at` DATETIME NULL,
            `subscription_ends_at` DATETIME NULL,
            `payment_proof` VARCHAR(255) NULL,
            `signed_contract_path` VARCHAR(255) DEFAULT NULL,
            `logo_path` VARCHAR(255) NULL,
            `cover_path` VARCHAR(255) NULL,
            `phone` VARCHAR(20) DEFAULT NULL,
            `whatsapp` VARCHAR(20) DEFAULT NULL,
            `instagram` VARCHAR(255) DEFAULT NULL,
            `feature_tickets` TINYINT(1) DEFAULT 0,
            `feature_airport` TINYINT(1) DEFAULT 0,
            `max_students` INT DEFAULT 50,
            `welcome_message` TEXT DEFAULT NULL,
            `contract_terms` TEXT NULL,
            `currency` VARCHAR(10) DEFAULT '$',
            `landing_config` TEXT NULL,
            `last_payment_date` DATETIME DEFAULT NULL,
            `last_payment_amount` DECIMAL(10,2) DEFAULT 0.00,
            `custom_domain` VARCHAR(255) NULL,
            `favicon_path` VARCHAR(255) NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `users` (
            `id`                  INT AUTO_INCREMENT PRIMARY KEY,
            `agency_id`           INT NULL,
            `role`                VARCHAR(20)  NOT NULL DEFAULT 'student',
            `name`                VARCHAR(255) NOT NULL,
            `email`               VARCHAR(255) UNIQUE NOT NULL,
            `password`            VARCHAR(255) NOT NULL,
            `file_status`         VARCHAR(100) DEFAULT 'استلام الاوراق',
            `is_verified`         TINYINT(1)   DEFAULT 0,
            `verification_token`  VARCHAR(255) NULL,
            `reset_token`         VARCHAR(255) DEFAULT NULL,
            `reset_token_expires` DATETIME     DEFAULT NULL,
            `google_id`           VARCHAR(255) NULL,
            `created_by`          INT          NULL,
            `phone`               VARCHAR(20)  NULL,
            `study_level`         VARCHAR(100) NULL,
            `study_language`      VARCHAR(100) NULL,
            `prep_year`           VARCHAR(10)  DEFAULT 'no',
            `desired_major`       VARCHAR(255) NULL,
            `pending_preferences` TEXT         NULL,
            `travel_date`         DATE         DEFAULT NULL,
            `arrival_date`        DATETIME     DEFAULT NULL,
            `flight_number`       VARCHAR(100) DEFAULT NULL,
            `receiver_name`       VARCHAR(100) DEFAULT NULL,
            `receiver_phone`      VARCHAR(50)  DEFAULT NULL,
            `created_at`          DATETIME     DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`agency_id`) REFERENCES `agencies`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `countries` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `name`       VARCHAR(255) NOT NULL,
            `flag_icon`  VARCHAR(50)  DEFAULT NULL,
            `created_at` DATETIME     DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `universities` (
            `id`          INT AUTO_INCREMENT PRIMARY KEY,
            `country_id`  INT          NOT NULL DEFAULT 1,
            `agency_id`   INT          NULL,
            `name`        VARCHAR(255) NOT NULL,
            `location`    VARCHAR(255) NULL,
            `city`        VARCHAR(100) NULL,
            `description` TEXT         NULL,
            `tuition_fees` VARCHAR(100) NULL,
            `specialties` TEXT         NULL,
            `logo_path`   VARCHAR(255) NULL,
            `created_at`  DATETIME     DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`country_id`) REFERENCES `countries`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`agency_id`) REFERENCES `agencies`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `applications` (
            `id`            INT AUTO_INCREMENT PRIMARY KEY,
            `student_id`    INT          NOT NULL,
            `university_id` INT          NOT NULL,
            `agency_id`     INT          NOT NULL,
            `status`        VARCHAR(50)  DEFAULT 'pending',
            `notes`         TEXT         NULL,
            `created_at`    DATETIME     DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`university_id`) REFERENCES `universities`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`agency_id`) REFERENCES `agencies`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `documents` (
            `id`             INT AUTO_INCREMENT PRIMARY KEY,
            `student_id`     INT          NOT NULL,
            `application_id` INT          NULL,
            `file_path`      VARCHAR(255) NOT NULL,
            `doc_type`       VARCHAR(100) NOT NULL,
            `status`         VARCHAR(50)  DEFAULT 'قيد المراجعة',
            `notes`          TEXT         NULL,
            `uploaded_by`    VARCHAR(20)  DEFAULT 'student',
            `uploaded_at`    DATETIME     DEFAULT CURRENT_TIMESTAMP,
            `created_at`     DATETIME     DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`application_id`) REFERENCES `applications`(`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `agency_commissions` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `agency_id`  INT            NOT NULL,
            `student_id` INT            NOT NULL,
            `amount`     DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
            `status`     VARCHAR(50)    DEFAULT 'pending',
            `notes`      TEXT           NULL,
            `created_at` DATETIME       DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`agency_id`) REFERENCES `agencies`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `announcements` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `title`      VARCHAR(255) NOT NULL,
            `message`    TEXT         NOT NULL,
            `type`       VARCHAR(50)  DEFAULT 'info',
            `created_at` DATETIME     DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `student_invoices` (
            `id`           INT AUTO_INCREMENT PRIMARY KEY,
            `student_id`   INT            NOT NULL,
            `agency_id`    INT            NOT NULL,
            `total_amount` DECIMAL(10,2)  DEFAULT 0.00,
            `paid_amount`  DECIMAL(10,2)  DEFAULT 0.00,
            `currency`     VARCHAR(10)    DEFAULT 'USD',
            `notes`        TEXT           NULL,
            `updated_at`   DATETIME       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`agency_id`) REFERENCES `agencies`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `agency_universities` (
            `agency_id`     INT NOT NULL,
            `university_id` INT NOT NULL,
            PRIMARY KEY (`agency_id`, `university_id`),
            FOREIGN KEY (`agency_id`) REFERENCES `agencies`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`university_id`) REFERENCES `universities`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `notifications` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `user_id`    INT          NOT NULL,
            `title`      VARCHAR(255) DEFAULT 'إشعار',
            `message`    TEXT         NOT NULL,
            `link`       VARCHAR(255) DEFAULT NULL,
            `is_read`    TINYINT(1)   DEFAULT 0,
            `created_at` DATETIME     DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `tickets` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `agency_id`  INT          NOT NULL,
            `student_id` INT          NOT NULL,
            `subject`    VARCHAR(255) NOT NULL,
            `status`     VARCHAR(20)  DEFAULT 'open',
            `created_at` DATETIME     DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`agency_id`) REFERENCES `agencies`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `ticket_messages` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `ticket_id`  INT      NOT NULL,
            `sender_id`  INT      NOT NULL,
            `message`    TEXT     NOT NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`ticket_id`) REFERENCES `tickets`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`sender_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `platform_settings` (
            `setting_key`   VARCHAR(100) PRIMARY KEY,
            `setting_value` TEXT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `packages` (
            `id`            INT AUTO_INCREMENT PRIMARY KEY,
            `name`          VARCHAR(100)   NOT NULL,
            `price`         DECIMAL(10,2)  NOT NULL,
            `currency`      VARCHAR(10)    DEFAULT '$',
            `billing_cycle` VARCHAR(50)    DEFAULT 'yearly',
            `max_students`  INT            DEFAULT 50,
            `features`      TEXT           NULL,
            `is_active`     TINYINT(1)     DEFAULT 1,
            `created_at`    DATETIME       DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS `payment_receipts` (
            `id`           INT AUTO_INCREMENT PRIMARY KEY,
            `student_id`   INT            NOT NULL,
            `agency_id`    INT            NOT NULL,
            `amount`       DECIMAL(10,2)  NOT NULL,
            `currency`     VARCHAR(10)    DEFAULT 'USD',
            `payment_date` DATETIME       DEFAULT CURRENT_TIMESTAMP,
            `proof_path`   VARCHAR(255)   DEFAULT NULL,
            `status`       VARCHAR(50)    DEFAULT 'pending',
            `notes`        TEXT           NULL,
            `created_at`   DATETIME       DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`agency_id`) REFERENCES `agencies`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    foreach ($tables as $sql) {
        $pdo->exec($sql);
    }
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    $success[] = "✅ All tables created successfully.";

    // 5. Seed countries
    $pdo->exec("INSERT IGNORE INTO `countries` (`id`, `name`, `flag_icon`) VALUES
        (1, 'روسيا / Russia', '🇷🇺'),
        (2, 'تركيا / Turkey',  '🇹🇷'),
        (3, 'المجر / Hungary', '🇭🇺'),
        (4, 'رومانيا / Romania','🇷🇴'),
        (5, 'أوكرانيا / Ukraine','🇺🇦'),
        (6, 'الجزائر / Algeria','🇩🇿')
    ");
    $success[] = "✅ Countries seeded.";

    // 6. Create admin user
    $stmtCheck = $pdo->prepare("SELECT id FROM `users` WHERE email = ?");
    $stmtCheck->execute([$admin_email]);
    if ($stmtCheck->fetch()) {
        $success[] = "ℹ️ Admin user <strong>{$admin_email}</strong> already exists — skipped.";
    } else {
        $hashed = password_hash($admin_password, PASSWORD_DEFAULT);
        $stmtInsert = $pdo->prepare(
            "INSERT INTO `users` (`role`, `name`, `email`, `password`, `is_verified`, `phone`)
             VALUES (?, ?, ?, ?, 1, '+213 000 000 000')"
        );
        $stmtInsert->execute([$admin_role, $admin_name, $admin_email, $hashed]);
        $success[] = "✅ Admin user created.";
    }

} catch (PDOException $e) {
    $errors[] = "❌ Database error: " . htmlspecialchars($e->getMessage());
}

$all_ok = empty($errors);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mazi Agency — Local Setup</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
    background: #0f1b35;
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px 20px;
}
.card {
    background: #1a2f52;
    border: 1px solid rgba(201,162,39,0.3);
    border-radius: 20px;
    padding: 44px;
    max-width: 540px;
    width: 100%;
    box-shadow: 0 20px 60px rgba(0,0,0,0.5);
}
.logo {
    display: flex; align-items: center; gap: 12px;
    margin-bottom: 28px;
}
.logo-mark {
    width: 48px; height: 48px; border-radius: 12px;
    background: linear-gradient(135deg,#c9a227,#e8c547);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
}
.logo-name { font-size: 1.3rem; font-weight: 900; color: white; }
.logo-name span { color: #c9a227; }
h1 { font-size: 1.6rem; font-weight: 900; color: white; margin-bottom: 8px; }
.sub { color: rgba(255,255,255,0.55); font-size: 0.9rem; margin-bottom: 28px; }
.result-list { display: flex; flex-direction: column; gap: 10px; margin-bottom: 28px; }
.result-item {
    background: rgba(255,255,255,0.05);
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 0.88rem;
    color: rgba(255,255,255,0.8);
    border-left: 3px solid #10b981;
}
.result-item.error { border-color: #ef4444; color: #fca5a5; }

.creds {
    background: rgba(201,162,39,0.1);
    border: 1px solid rgba(201,162,39,0.25);
    border-radius: 14px;
    padding: 22px 24px;
    margin-bottom: 24px;
}
.creds h3 { color: #c9a227; font-size: 1rem; font-weight: 800; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
.cred-row { display: flex; justify-content: space-between; align-items: center; padding: 9px 0; border-bottom: 1px solid rgba(255,255,255,0.06); }
.cred-row:last-child { border-bottom: none; }
.cred-label { font-size: 0.8rem; color: rgba(255,255,255,0.45); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
.cred-value { font-size: 0.92rem; color: white; font-weight: 700; font-family: 'Courier New', monospace; background: rgba(255,255,255,0.07); padding: 4px 10px; border-radius: 6px; }

.btn-go {
    display: flex; align-items: center; justify-content: center; gap: 10px;
    width: 100%; padding: 15px;
    background: linear-gradient(135deg, #c9a227 0%, #e8c547 100%);
    color: #0f1b35;
    border-radius: 12px;
    font-weight: 900; font-size: 1rem;
    text-decoration: none;
    transition: transform 0.2s, box-shadow 0.2s;
    margin-top: 6px;
}
.btn-go:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(201,162,39,0.4); }
.btn-secondary {
    display: block; text-align: center; margin-top: 12px;
    color: rgba(255,255,255,0.5); font-size: 0.85rem; text-decoration: none;
}
.btn-secondary:hover { color: white; }
.warning {
    background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3);
    border-radius: 10px; padding: 12px 16px;
    font-size: 0.82rem; color: #fca5a5; margin-top: 16px;
}
</style>
</head>
<body>
<div class="card">
    <div class="logo">
        <div class="logo-mark">🌍</div>
        <div class="logo-name">Mazi <span>Agency</span></div>
    </div>

    <h1><?php echo $all_ok ? '🚀 Setup Complete!' : '⚠️ Setup Failed'; ?></h1>
    <p class="sub">Local database setup for development</p>

    <div class="result-list">
        <?php foreach ($success as $msg): ?>
        <div class="result-item"><?php echo $msg; ?></div>
        <?php endforeach; ?>
        <?php foreach ($errors as $msg): ?>
        <div class="result-item error"><?php echo $msg; ?></div>
        <?php endforeach; ?>
    </div>

    <?php if ($all_ok): ?>
    <div class="creds">
        <h3>🔑 Admin Login Credentials</h3>
        <div class="cred-row">
            <span class="cred-label">URL</span>
            <span class="cred-value">http://localhost</span>
        </div>
        <div class="cred-row">
            <span class="cred-label">Email</span>
            <span class="cred-value"><?php echo $admin_email; ?></span>
        </div>
        <div class="cred-row">
            <span class="cred-label">Password</span>
            <span class="cred-value"><?php echo $admin_password; ?></span>
        </div>
        <div class="cred-row">
            <span class="cred-label">Role</span>
            <span class="cred-value">Admin</span>
        </div>
        <div class="cred-row">
            <span class="cred-label">Database</span>
            <span class="cred-value"><?php echo $dbname; ?></span>
        </div>
    </div>

    <a href="/" class="btn-go">➜ Go to Mazi Agency Homepage</a>
    <a href="/?page=auth/login" class="btn-secondary">Or go directly to Login →</a>

    <div class="warning">
        ⚠️ <strong>Delete this file after setup!</strong> Remove <code>setup_local.php</code> before going live.
    </div>
    <?php else: ?>
    <p style="color:rgba(255,255,255,0.6);font-size:0.9rem;text-align:center;margin-top:10px;">
        Make sure XAMPP MySQL is running, then <a href="" style="color:#c9a227;">try again</a>.
    </p>
    <?php endif; ?>
</div>
</body>
</html>
