<?php
// CONFIG BASED ON YOUR NAS (ADJUST ONLY IF NEEDED)
$DB_HOST = "192.168.1.37";
$DB_PORT = "3306";
$DB_NAME = "cse_enrol"; 
$DB_USER = "root"; 
$DB_PASS = "Elomac571!";  // Mets ton mot de passe MariaDB si tu en as un

try {
    $pdo = new PDO(
    "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=utf8mb4",
    $DB_USER,
    $DB_PASS,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
} catch (PDOException $e) {
    die("Erreur connexion MySQL : " . $e->getMessage());
}
?>
