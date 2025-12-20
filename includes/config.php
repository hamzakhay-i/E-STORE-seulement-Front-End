<?php
// Configuration de la base de données
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'ecommerce_store');

// Paramètres du site
define('SITE_NAME', 'E-commerce Store');
define('SITE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/Projet%20Front%20end');
define('ADMIN_EMAIL', 'admin@example.com');

// Configuration de sécurité
define('HASH_COST', 12); // Coût du hachage des mots de passe
define('TOKEN_EXPIRY', 86400); // 24 heures en secondes

// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connexion à la base de données MySQL
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Vérifier la connexion
if($conn === false) {
    die("ERREUR : Impossible de se connecter à la base de données. " . mysqli_connect_error());
}

// Définir l'encodage des caractères
mysqli_set_charset($conn, "utf8mb4");

// Fonction de sécurisation des entrées
function clean_input($data) {
    global $conn;
    if (is_array($data)) {
        return array_map('clean_input', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Fonction de redirection
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Fonction pour vérifier si l'utilisateur est connecté
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Fonction pour vérifier si l'utilisateur est administrateur
function is_admin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}
?>
