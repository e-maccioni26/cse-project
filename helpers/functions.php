<?php
require_once __DIR__ . '/../config/config.php';

// =====================================================
//  🔐 FONCTION : générer un code unique entreprise
// =====================================================
function generateUniqueCode($length = CODE_LENGTH)
{
    $alphabet = CODE_ALPHABET;
    $maxIndex = strlen($alphabet) - 1;
    $code = '';

    for ($i = 0; $i < $length; $i++) {
        $code .= $alphabet[random_int(0, $maxIndex)];
    }

    return $code;
}

// =====================================================
//  🧪 Vérifier l'unicité du code dans la base
// =====================================================
function isCodeUnique(PDO $pdo, string $code): bool
{
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM entreprises WHERE unique_code = ?");
    $stmt->execute([$code]);

    return $stmt->fetchColumn() == 0;
}

// =====================================================
//  🔁 Générer un code unique garanti
// =====================================================
function generateGuaranteedUniqueCode(PDO $pdo): string
{
    do {
        $code = generateUniqueCode();
    } while (!isCodeUnique($pdo, $code));

    return $code;
}

// =====================================================
//  🖼 Validation du logo uploadé
// =====================================================
function validateLogo(array $file)
{
    global $ALLOWED_LOGO_EXTENSIONS;

    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return "Erreur lors de l'upload du logo.";
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $ALLOWED_LOGO_EXTENSIONS)) {
        return "Format de logo non autorisé. Formats acceptés : JPG, JPEG, PNG.";
    }

    return true;
}

// =====================================================
//  💾 Sauvegarde du logo dans /uploads/logos/
// =====================================================
function saveLogo($file, $code) {

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = $code . "." . strtolower($ext);

    $target = UPLOADS_DIR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return false;
    }

    return [
        "filename" => $filename,
        "path" => UPLOADS_URL . $filename
    ];
}


// =====================================================
//  ✉ Envoi d'un email via mail() natif (compatible PHC)
// =====================================================
function sendMailSimple(string $to, string $subject, string $htmlContent): bool
{
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . MAIL_FROM_NAME . " <" . MAIL_FROM . ">\r\n";

    return mail($to, $subject, $htmlContent, $headers);
}

// =====================================================
//  📝 Fonction de debug
// =====================================================
function debug_log(string $message): void
{
    if (!ENABLE_DEBUG_LOG) return;

    $date = date('Y-m-d H:i:s');
    @file_put_contents(DEBUG_LOG_FILE, "[$date] $message\n", FILE_APPEND);
}

// =====================================================
//  🔎 Récupérer une entreprise par code unique
// =====================================================
function findCompanyByCode(PDO $pdo, string $code)
{
    $stmt = $pdo->prepare("
        SELECT id, company_name, contact_email, unique_code, logo_filename
        FROM entreprises
        WHERE unique_code = ?
        LIMIT 1
    ");
    $stmt->execute([$code]);

    return $stmt->fetch();
}
