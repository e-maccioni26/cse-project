<?php
require_once __DIR__ . "/config/config.php";
require_once __DIR__ . "/helpers/functions.php";

// Log simple
function log_msg($msg) {
    file_put_contents(__DIR__ . "/cron.log", "[" . date("Y-m-d H:i:s") . "] $msg\n", FILE_APPEND);
}

log_msg("=== Début CRON J+7 ===");

// 1. Sélectionner toutes les entreprises éligibles (inscrites il y a 7 jours)
$query = $pdo->query("
    SELECT *
    FROM entreprises
    WHERE send_jplus7 = 0
    AND DATE(created_at) <= DATE_SUB(CURRENT_DATE(), INTERVAL 7 DAY)
");

$rows = $query->fetchAll(PDO::FETCH_ASSOC);

if (empty($rows)) {
    log_msg("Aucun email J+7 à envoyer.");
    exit;
}

log_msg(count($rows) . " email(s) J+7 à envoyer.");

// 2. Boucle sur chaque entreprise
foreach ($rows as $r) {

    $contact_email  = $r['contact_email'];
    $contact_firstname = $r['contact_firstname'];
    $unique_code    = $r['unique_code'];

    // Construction email J+7
    ob_start();
    include __DIR__ . "/templates/email_j7.php";
    $email_html = ob_get_clean();

    // Envoi
    $sent = sendMailSimple($contact_email, "Accès à vos avantages CSE", $email_html);

    if ($sent) {
        log_msg("✔ Mail J+7 envoyé à $contact_email");

        // Marquer comme envoyé
        $update = $pdo->prepare("
            UPDATE entreprises
            SET send_jplus7 = 1
            WHERE id = ?
        ");
        $update->execute([$r['id']]);
    } else {
        log_msg("❌ Erreur envoi mail J+7 -> $contact_email");
    }
}

log_msg("=== Fin CRON J+7 ===");
