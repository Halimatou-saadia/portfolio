<?php
/**
 * Configuration Globale du Portfolio
 * 
 * Ce fichier centralise tous les paramètres importants
 */

// ====== CONFIGURATION BASE DE DONNÉES ======
define('DB_HOST', 'localhost');
define('DB_NAME', 'portfolio_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ====== CONFIGURATION GÉNÉRAL ======
define('SITE_URL', 'http://localhost/portfolio/');
define('ADMIN_URL', 'http://localhost/portfolio/admin/');
define('PUBLIC_URL', 'http://localhost/portfolio/public/');

// ====== INFORMATIONS DU PORTFOLIO ======
define('SITE_TITLE', 'Mon Portfolio');
define('SITE_DESCRIPTION', 'Portfolio professionnel présentant mes compétences en développement web');
define('OWNER_NAME', 'Votre Nom');
define('OWNER_EMAIL', 'votre_email@example.com');

// ====== CONFIGURATION EMAIL ======
define('SEND_EMAIL', false); // Passer à true pour activer l'envoi d'emails
define('EMAIL_TO', 'votre_email@example.com');
define('EMAIL_FROM', 'contact@portfolio.local');
define('EMAIL_SUBJECT_PREFIX', '[Portfolio] ');

// ====== CONFIGURATION SESSION ======
define('SESSION_TIMEOUT', 3600); // 1 heure en secondes
define('SESSION_NAME', 'portfolio_admin');

// ====== FICHIERS UPLOAD ======
define('MAX_FILE_SIZE', 5242880); // 5 MB en bytes
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('UPLOAD_DIR', __DIR__ . '/../assets/images/');

// ====== CONFIGURATION SÉCURITÉ ======
define('PASSWORD_MIN_LENGTH', 8);
define('BCRYPT_COST', 10); // Complexité du hachage bcrypt

// ====== MODES DEBUG ======
define('DEBUG_MODE', false); // À passer à true en développement
define('LOG_ERRORS', true);

// ====== PAGINATION ======
define('ITEMS_PER_PAGE', 10);

// ====== STYLES & ASSETS ======
define('CSS_VERSION', '1.0.0');
define('JS_VERSION', '1.0.0');

// ====== MESSAGE FLASH ======
if (!isset($_SESSION['flash'])) {
    $_SESSION['flash'] = [];
}

/**
 * Ajoute un message flash
 * @param string $type - 'success', 'error', 'warning', 'info'
 * @param string $message - Le message à afficher
 */
function addFlash($type, $message) {
    $_SESSION['flash'][] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Récupère et efface les messages flash
 * @return array Les messages flash
 */
function getFlashes() {
    $flashes = $_SESSION['flash'] ?? [];
    $_SESSION['flash'] = [];
    return $flashes;
}

/**
 * Logs une erreur
 * @param string $message - Le message d'erreur
 * @param string $level - Le niveau (error, warning, info)
 */
function logError($message, $level = 'error') {
    if (LOG_ERRORS) {
        $logFile = __DIR__ . '/../logs/error.log';
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[$timestamp] [$level] $message\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
}

// Créer le dossier logs s'il n'existe pas
if (LOG_ERRORS && !is_dir(__DIR__ . '/../logs')) {
    mkdir(__DIR__ . '/../logs', 0755, true);
}

// Créer le dossier upload s'il n'existe pas
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
