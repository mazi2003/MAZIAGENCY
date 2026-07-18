<?php
// fix_orphan_students.php — ربط الطلاب المسجلين سابقاً بالوكالة الرئيسية
require 'includes/db.php';

try {
    // جلب رقم الوكالة الأولى
    $stmtA = $pdo->query("SELECT id FROM agencies ORDER BY id ASC LIMIT 1");
    $main_agency_id = (int)($stmtA->fetchColumn() ?: 1);

    // ربط أي طالب ليس لديه agency_id بالوكالة الرئيسية
    $stmt = $pdo->prepare("UPDATE users SET agency_id = ? WHERE role = 'student' AND (agency_id IS NULL OR agency_id = 0)");
    $stmt->execute([$main_agency_id]);
    $count = $stmt->rowCount();

    echo "<div style='font-family:sans-serif;padding:30px;direction:rtl;background:#f0fdf4;'>";
    echo "<h2 style='color:#166534;'>✅ تم ربط الطلاب المسجلين بالوكالة بنجاح!</h2>";
    echo "<p style='color:#15803d;'>تم تحديث <strong>{$count}</strong> طالب ليظهروا الآن فوراً في لوحة الإدارة تحت <strong>إدارة الطلاب</strong>.</p>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div style='color:red;padding:20px;'>خطأ: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>
