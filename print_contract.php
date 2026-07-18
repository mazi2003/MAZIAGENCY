<?php
session_start();
require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'subagent'])) {
    die("غير مصرح لك بالدخول.");
}

$user_id = $_SESSION['user_id'];
$stmtUser = $pdo->prepare("SELECT agency_id FROM users WHERE id = ?");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);
$agency_id = $user['agency_id'];

$student_id = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;

// Fetch Agency
$stmt = $pdo->prepare("SELECT * FROM agencies WHERE id = ?");
$stmt->execute([$agency_id]);
$agency = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$agency) {
    die("لم يتم العثور على الوكالة.");
}

// Fetch Student
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND agency_id = ? AND role = 'student'");
$stmt->execute([$student_id, $agency_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("لم يتم العثور على بيانات الطالب.");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عقد تقديم خدمات - <?php echo htmlspecialchars($student['name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: #e2e8f0;
            color: #0f172a;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        .a4-page {
            background: #ffffff;
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            position: relative;
            box-sizing: border-box;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo img {
            max-width: 150px;
            max-height: 80px;
            object-fit: contain;
        }
        .logo h2 {
            margin: 0;
            color: #4f46e5;
        }
        .agency-info {
            text-align: left;
            font-size: 15px;
            color: #475569;
        }
        .title {
            text-align: center;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 40px;
            color: #1e293b;
            text-decoration: underline;
        }
        .contract-body {
            line-height: 2.2;
            font-size: 16px;
            color: #334155;
            text-align: justify;
        }
        .contract-body h3 {
            color: #0f172a;
            font-size: 18px;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        .contract-body ol {
            padding-right: 20px;
            margin-bottom: 30px;
        }
        .contract-body li {
            margin-bottom: 10px;
        }
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 80px;
            padding-top: 20px;
        }
        .sign-box {
            text-align: center;
            width: 40%;
        }
        .sign-box h4 {
            margin: 0 0 10px 0;
            color: #0f172a;
        }
        .print-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            background: #4f46e5;
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .print-btn:hover {
            background: #4338ca;
            transform: translateY(-2px);
        }
        @media print {
            body { background: #fff; padding: 0; display: block; }
            .a4-page { box-shadow: none; width: auto; min-height: auto; padding: 0; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

    <button class="print-btn" onclick="window.print()">🖨️ طباعة العقد</button>

    <div class="a4-page">
        <div class="header">
            <div class="logo">
                <?php if(!empty($agency['logo_url'])): ?>
                    <img src="<?php echo htmlspecialchars($agency['logo_url']); ?>" alt="Logo">
                <?php else: ?>
                    <h2><?php echo htmlspecialchars($agency['name']); ?></h2>
                <?php endif; ?>
            </div>
            <div class="agency-info">
                <strong>وكالة:</strong> <?php echo htmlspecialchars($agency['name']); ?><br>
                <strong>التاريخ:</strong> <?php echo date('Y/m/d'); ?>
            </div>
        </div>

        <div class="title">عقد اتفاق تقديم استشارات وخدمات تعليمية</div>

        <div class="contract-body">
            <p>إنه في يوم الموافق <strong><?php echo date('Y/m/d'); ?></strong>، تم الاتفاق بين كل من:</p>
            
            <p><strong>الطرف الأول (الوكالة التعليمية):</strong> <?php echo htmlspecialchars($agency['name']); ?>.</p>
            <p><strong>الطرف الثاني (الطالب):</strong> <?php echo htmlspecialchars($student['name']); ?>، المسجل بالبريد الإلكتروني: <?php echo htmlspecialchars($student['email']); ?>.</p>

            <h3>تمهيد:</h3>
            <p>حيث أن الطرف الأول يمتلك الخبرة في مجال الاستشارات التعليمية وتوفير القبولات الجامعية في الجامعات الدولية، وحيث أن الطرف الثاني يرغب في الاستفادة من هذه الخدمات للحصول على قبول جامعي، فقد اتفق الطرفان على ما يلي:</p>

            <h3>البنود والشروط:</h3>
            <?php 
            // استخدام البنود المخصصة للوكالة إن وجدت
            if (!empty($agency['contract_terms'])) {
                $terms = explode("\n", $agency['contract_terms']);
                echo "<ol>";
                foreach ($terms as $term) {
                    if (trim($term) !== '') {
                        // تلوين أول جملة (العنوان) لتمييزه
                        $parts = explode(':', trim($term), 2);
                        if (count($parts) > 1) {
                            echo "<li><strong>" . htmlspecialchars(trim($parts[0])) . ":</strong>" . nl2br(htmlspecialchars($parts[1])) . "</li>";
                        } else {
                            echo "<li>" . nl2br(htmlspecialchars(trim($term))) . "</li>";
                        }
                    }
                }
                echo "</ol>";
            } else {
                echo "<p style='color: #94a3b8; font-style: italic;'>لم يتم تحديد بنود العقد الخاصة بهذه الوكالة في الإعدادات.</p>";
            }
            ?>

            <p style="margin-top: 40px;">حرر هذا العقد من نسختين، بيد كل طرف نسخة للعمل بموجبها متى لزم الأمر، والله ولي التوفيق.</p>
        </div>

        <div class="signatures">
            <div class="sign-box">
                <h4>توقيع الطرف الأول (الوكالة)</h4>
                <p style="margin-top: 50px; color: #cbd5e1;">___________________</p>
                <p style="font-weight: bold;"><?php echo htmlspecialchars($agency['name']); ?></p>
            </div>
            <div class="sign-box">
                <h4>توقيع الطرف الثاني (الطالب / ولي الأمر)</h4>
                <p style="margin-top: 50px; color: #cbd5e1;">___________________</p>
                <p style="font-weight: bold;"><?php echo htmlspecialchars($student['name']); ?></p>
            </div>
        </div>
    </div>

</body>
</html>
