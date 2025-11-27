<?php
require_once __DIR__ . "/config/config.php";
require_once __DIR__ . "/helpers/functions.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// ===============================
// 1️⃣ RÉCUP & NORMALISATION DONNÉES
// ===============================
$data = [
    'company_name'               => trim($_POST['company_name'] ?? ''),
    'sector'                     => trim($_POST['sector'] ?? ''),
    'siret'                      => trim($_POST['siret'] ?? ''),
    'company_location'           => trim($_POST['company_location'] ?? ''),
    'company_address'            => trim($_POST['company_address'] ?? ''),
    'company_postal_code'        => trim($_POST['company_postal_code'] ?? ''),
    'company_city'               => trim($_POST['company_city'] ?? ''),
    'employees_count'            => trim($_POST['employees_count'] ?? ''),

    'contact_lastname'           => trim($_POST['contact_lastname'] ?? ''),
    'contact_firstname'          => trim($_POST['contact_firstname'] ?? ''),
    'contact_role'               => trim($_POST['contact_role'] ?? ''),
    'contact_email'              => trim($_POST['contact_email'] ?? ''),
    'contact_phone'              => trim($_POST['contact_phone'] ?? ''),

    'wants_additional_services'  => (int)($_POST['wants_additional_services'] ?? 0),
    'additional_services_details'=> trim($_POST['additional_services_details'] ?? ''),
];


// ===============================
// 2️⃣ VALIDATION ANTI-DOUBLON (APPEL AVANT INSERT)
// ===============================
$check = $pdo->prepare("
    SELECT id FROM entreprises
    WHERE company_name = ? AND contact_email = ?
    LIMIT 1
");
$check->execute([$data['company_name'], $data['contact_email']]);

if ($check->fetch()) {
    header("Location: index.php?error=already");
    exit;
}


// ===============================
// 3️⃣ VALIDATIONS SERVEUR (solides)
// ===============================
$errors = [];

// Champs obligatoires
if ($data['company_name'] === '')            $errors[] = "Nom entreprise obligatoire.";
if ($data['company_postal_code'] === '')     $errors[] = "Code postal obligatoire.";
if ($data['company_city'] === '')            $errors[] = "Ville obligatoire.";
if ($data['contact_lastname'] === '')        $errors[] = "Nom du contact obligatoire.";
if ($data['contact_firstname'] === '')       $errors[] = "Prénom du contact obligatoire.";
if ($data['contact_phone'] === '')           $errors[] = "Téléphone obligatoire.";
if (!filter_var($data['contact_email'], FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide.";

// REGEX PRO
if (!preg_match("/^[A-Za-z0-9À-ÖØ-öø-ÿ .'\-]{2,80}$/", $data['company_name'])) {
    $errors[] = "Nom d'entreprise invalide.";
}

if (!preg_match("/^[A-Za-zÀ-ÖØ-öø-ÿ'\- ]{2,50}$/", $data['contact_lastname'])) {
    $errors[] = "Nom du contact invalide.";
}

if (!preg_match("/^[A-Za-zÀ-ÖØ-öø-ÿ'\- ]{2,50}$/", $data['contact_firstname'])) {
    $errors[] = "Prénom du contact invalide.";
}

if (!preg_match("/^(0|\+33)[1-9](\d{2}){4}$/", $data['contact_phone'])) {
    $errors[] = "Téléphone invalide.";
}

if (!preg_match("/^\d{5}$/", $data['company_postal_code'])) {
    $errors[] = "Code postal invalide.";
}

if (!preg_match("/^[A-Za-zÀ-ÖØ-öø-ÿ' \-]{2,60}$/", $data['company_city'])) {
    $errors[] = "Ville invalide.";
}

// SIRET si renseigné
if ($data['siret'] !== '' && !preg_match("/^\d{14}$/", $data['siret'])) {
    $errors[] = "SIRET invalide (14 chiffres).";
}

// Logo obligatoire
if (!isset($_FILES['logo']) || $_FILES['logo']['error'] !== 0) {
    $errors[] = "Logo obligatoire.";
}

// Erreurs → retour formulaire
if (!empty($errors)) {
    debug_log("❌ Erreurs formulaire : " . implode(' | ', $errors));
    header("Location: index.php?error=form");
    exit;
}


// ===============================
// 4️⃣ VALIDATION DU LOGO
// ===============================
$logo_validation = validateLogo($_FILES['logo']);
if ($logo_validation !== true) {
    debug_log("❌ Logo invalide : $logo_validation");
    header("Location: index.php?error=logo");
    exit;
}


// ===============================
// 5️⃣ GÉNÉRATION DU CODE UNIQUE
// ===============================
$unique_code = generateGuaranteedUniqueCode($pdo);
debug_log("✔ Code généré : $unique_code");


// ===============================
// 6️⃣ SAUVEGARDE DU LOGO
// ===============================
$logo_saved = saveLogo($_FILES['logo'], $unique_code);

if ($logo_saved === false) {
    debug_log("❌ Erreur sauvegarde logo.");
    header("Location: index.php?error=upload");
    exit;
}

$logo_filename = $logo_saved['filename'];
$logo_path     = $logo_saved['path'];

debug_log("✔ Logo sauvegardé : $logo_filename");


// ===============================
// 7️⃣ INSERTION EN BDD
// ===============================
$contact_fullname = $data['contact_firstname'] . " " . $data['contact_lastname'];

$stmt = $pdo->prepare("
    INSERT INTO entreprises
    (
        company_name,
        sector,
        siret,
        company_location,
        company_address,
        company_postal_code,
        company_city,
        employees_count,

        contact_lastname,
        contact_firstname,
        contact_role,
        contact_name,
        contact_email,
        contact_phone,

        logo_filename,
        logo_path,
        unique_code,

        wants_additional_services,
        additional_services_details,

        send_jplus1,
        send_jplus7,
        created_at
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 0, NOW())
");

$success = $stmt->execute([
    $data['company_name'],
    $data['sector'],
    $data['siret'],
    $data['company_location'],
    $data['company_address'],
    $data['company_postal_code'],
    $data['company_city'],
    $data['employees_count'],

    $data['contact_lastname'],
    $data['contact_firstname'],
    $data['contact_role'],
    $contact_fullname,
    $data['contact_email'],
    $data['contact_phone'],

    $logo_filename,
    $logo_path,
    $unique_code,

    $data['wants_additional_services'],
    $data['additional_services_details'],
]);

if (!$success) {
    debug_log("❌ Erreur insertion base.");
    header("Location: index.php?error=db");
    exit;
}

debug_log("✔ Données enregistrées en BDD");


// ===============================
// 8️⃣ MAIL J — CONFIRMATION CLIENT
// ===============================
$companyName       = $data['company_name'];
$contactFirstname  = $data['contact_firstname'];
$contactLastname   = $data['contact_lastname'];

ob_start();
require __DIR__ . "/templates/email_j.php";
$email_j_html = ob_get_clean();

sendMailSimple($data['contact_email'], "Votre entreprise est enrôlée", $email_j_html);
debug_log("✔ Mail J envoyé");


// ===============================
// 9️⃣ MAIL ALERTE DISPOSITIFS
// ===============================
if ($data['wants_additional_services'] === 1) {

    $company_name      = $data['company_name'];
    $contact_lastname  = $data['contact_lastname'];
    $contact_firstname = $data['contact_firstname'];
    $contact_email     = $data['contact_email'];

    ob_start();
    require __DIR__ . "/templates/email_alert_dispositifs.php";
    $email_alert_html = ob_get_clean();

    sendMailSimple(MAIL_NOTIFICATION_CSE, "Nouvelle demande dispositifs complémentaires", $email_alert_html);

    debug_log("✔ Mail alerte dispositifs envoyé");
}

// ===============================
// 🔟 FIN
// ===============================
header("Location: index.php?success=1");
exit;
