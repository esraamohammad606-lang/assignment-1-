<?php
// مصفوفة الطلاب
$students = [
    ["name" => "أحمد", "grade" => 92, "age" => 20],
    ["name" => "سارة", "grade" => 85, "age" => 21],
    ["name" => "خالد", "grade" => 78, "age" => 19],
    ["name" => "نورة", "grade" => 62, "age" => 22],
    ["name" => "ياسر", "grade" => 45, "age" => 20]
];

// دالة حساب الحالة
function calculateStatus($grade) {
    if ($grade >= 90) {
        return "ممتاز";
    } elseif ($grade >= 80) {
        return "جيد جدا";
    } elseif ($grade >= 70) {
        return "جيد";
    } elseif ($grade >= 60) {
        return "مقبول";
    } else {
        return "راسب";
    }
}

// حساب الإحصائيات
$totalGrades = 0;
$passingCount = 0;
$allGrades = [];

foreach ($students as $s) {
    $totalGrades += $s['grade'];
    $allGrades[] = $s['grade'];

    if ($s['grade'] >= 60) {
        $passingCount++;
    }
}

$average = $totalGrades / count($students);
$maxGrade = max($allGrades);
$minGrade = min($allGrades);
?>
