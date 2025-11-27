<?php
require_once __DIR__ . "/../../config/config.php";

header("Content-Type: application/json; charset=UTF-8");

// supprime les warnings / notices pour ne pas casser le JSON
ini_set('display_errors', 0);
error_reporting(0);

$code = isset($_GET['code']) ? trim($_GET['code']) : '';

if ($code === '') {
    echo json_encode(['success' => false, 'message' => 'Code manquant']);
    exit;
}

$stmt = $pdo->prepare("
    SELECT company_name, logo_filename 
    FROM entreprises 
    WHERE unique_code = ? 
    LIMIT 1
");
$stmt->execute([$code]);
$company = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$company) {
    echo json_encode(['success' => false, 'message' => 'Code inconnu']);
    exit;
}

// URL accessible publiquement → c'est ce que la LP doit charger
$company['logo_url'] = "/cse-enrol/uploads/logos/" . $company['logo_filename'];

echo json_encode([
    'success' => true,
    'company' => $company
]);
exit;
