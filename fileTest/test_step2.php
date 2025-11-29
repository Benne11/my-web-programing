
<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

echo "<h2>Test 1: allQuestions() - Chỉ lấy approved</h2>";
$questions = allQuestions($pdo);
echo "Số lượng: " . count($questions) . "<br>";
foreach($questions as $q){
    echo "ID: {$q['id']} - Status: {$q['status']} - {$q['questiontext']}<br>";
}

echo "<hr><h2>Test 2: pendingQuestions() - Lấy pending</h2>";
$pending = pendingQuestions($pdo);
echo "Số lượng pending: " . count($pending) . "<br>";
foreach($pending as $q){
    echo "ID: {$q['id']} - Status: {$q['status']} - {$q['questiontext']}<br>";
}

echo "<hr><h2>Test 3: Thêm question mới (sẽ là pending)</h2>";
insertQuestion($pdo, 'Test question pending', date('Y-m-d'), 1, 1, 1);
echo "✅ Đã thêm question mới!<br>";

echo "<hr><h2>Test 4: Kiểm tra lại pending</h2>";
$pending = pendingQuestions($pdo);
echo "Số lượng pending: " . count($pending) . "<br>";
foreach($pending as $q){
    echo "ID: {$q['id']} - Status: {$q['status']} - {$q['questiontext']}<br>";
}
?>