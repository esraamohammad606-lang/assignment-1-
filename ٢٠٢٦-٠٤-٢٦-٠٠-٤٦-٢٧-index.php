<?php include "students.php"; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>جدول عرض البيانات</title>
    <style>
        table, th, td { border: 1px solid black; border-collapse: collapse; padding: 8px; }
        table { width: 50%; margin-bottom: 20px; }
    </style>
</head>
<body>

    <h2>بيانات الطلاب</h2>
    <table>
        <tr>
            <th>الاسم</th>
            <th>العمر</th>
            <th>الدرجة</th>
            <th>الحالة</th>
        </tr>

        <?php foreach ($students as $s): ?>
        <tr>
            <td><?php echo $s['name']; ?></td>
            <td><?php echo $s['age']; ?></td>
            <td><?php echo $s['grade']; ?></td>
            <td><?php echo calculateStatus($s['grade']); ?></td>
        </tr>
        <?php endforeach; ?>

    </table>

    <h3>إحصائيات:</h3>
    <p>أعلى درجة: <?php echo $maxGrade; ?></p>
    <p>أقل درجة: <?php echo $minGrade; ?></p>
    <p>المعدل: <?php echo $average; ?></p>
    <p>عدد الناجحين: <?php echo $passingCount; ?></p>

</body>
</html>
