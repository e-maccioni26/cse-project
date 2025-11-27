<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../config/config.php";

$code = trim($_POST['code'] ?? '');

if ($code === '') {
    echo json_encode(["success" => false, "message" => "Code vide"]);
    exit;
}

$stmt = $pdo->prepare("
    SELECT company_name, logo_path
    FROM entreprises
    WHERE unique_code = ?
    LIMIT 1
");
$stmt->execute([$code]);

$company = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$company) {
    echo json_encode(["success" => false, "message" => "Code incorrect"]);
    exit;
}

echo json_encode([
    "success" => true,
    "company_name" => $company['company_name'],
    "logo" => $company['logo_path']
]);
exit;
