<?php
// ========================================
// CONFIGURATION GENERALE DU PROJET CSE
// ========================================

// ------------------------------
// BASE DE DONNEES
// ------------------------------
require_once __DIR__ . '/db.php';  // importe $pdo

// ------------------------------
// EMAILS — paramétrage
// ------------------------------

// Adresse de l’expéditeur (utilisée pour les envois automatiques)
define('MAIL_FROM', 'no-reply@ca-paris.fr');  

// Nom affiché pour l'expéditeur
define('MAIL_FROM_NAME', 'Crédit Agricole IDF - CSE');

// Adresse qui recevra une copie de chaque inscription J
define('MAIL_NOTIFICATION_CSE', 'elonemacc@gmail.com');

// Adresse pour les mails J+7
define('MAIL_CONTACT_J7', 'elonemacc@gmail.com');

// ------------------------------
// UPLOAD DES LOGOS
// ------------------------------

// Emplacement du dossier pour stocker les logos
define('UPLOAD_LOGO_DIR', '/volume1/web/cse-enrol/uploads/logos/');
define("BASE_URL", "http://192.168.1.37/cse-enrol");
define("UPLOADS_URL", BASE_URL . "/uploads/logos/");
define("UPLOADS_DIR", __DIR__ . "/../uploads/logos/");


// Taille max (en octets) : 300 Ko
define('LOGO_MAX_SIZE', 300 * 1024);

// Extensions autorisées
$ALLOWED_LOGO_EXTENSIONS = ['png', 'jpg', 'jpeg'];

// Taille recommandée
define('LOGO_WIDTH', 120);
define('LOGO_HEIGHT', 67);

// ------------------------------
// CODE UNIQUE ENTREPRISE
// ------------------------------

// Longueur du code généré
define('CODE_LENGTH', 8);

// Alphabet utilisé => évite les caractères ambigus (0, O, I, 1…)
define('CODE_ALPHABET', 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789');

// ------------------------------
// URLS 
// ------------------------------

// L'URL finale utilisée dans le J+7 (page CSE + code unique)
define('CSE_PAGE_URL', 'https://ca-paris.credit-agricole.fr/CSE/');

// ------------------------------
// PDF "bagage" CSE
// ------------------------------
define('BAGAGE_PDF_PATH', __DIR__ . '/../assets/bagage.pdf');

// ------------------------------
// LOGS (si besoin pour debug)
// ------------------------------
define('ENABLE_DEBUG_LOG', true);
define('DEBUG_LOG_FILE', __DIR__ . '/../debug.log');

?>
