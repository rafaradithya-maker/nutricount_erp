<?php
include 'config.php';
header('Content-Type: application/json');

$ocr_query = $conn->query("SELECT COUNT(*) as total FROM ocr_logs");
$row_ocr = $ocr_query->fetch_assoc();

$fifo_query = $conn->query("SELECT COUNT(*) as total FROM fifo_stock");
$row_fifo = $fifo_query->fetch_assoc();

echo json_encode([
    'total_nota' => $row_ocr['total'] ?? 0,
    'total_fifo' => $row_fifo['total'] ?? 0
]);
exit();
?>