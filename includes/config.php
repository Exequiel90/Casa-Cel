<?php
// includes/config.php
session_start();

// Configuración de la base de datos
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'casa_cel_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuración de rutas base
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$scriptName = $_SERVER['SCRIPT_NAME'];
$baseDir = str_replace('\\', '/', dirname($scriptName));

if (strpos($baseDir, '/includes') !== false) {
    $baseDir = dirname($baseDir);
}
if (strpos($baseDir, '/modules') !== false) {
    $baseDir = dirname(dirname($baseDir));
}

define('BASE_URL', $protocol . '://' . $host . $baseDir);
define('BASE_PATH', rtrim($_SERVER['DOCUMENT_ROOT'] . $baseDir, '/'));

date_default_timezone_set('America/Argentina/Buenos_Aires');

define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    if (DEBUG_MODE) {
        die("Error de conexión: " . $e->getMessage());
    } else {
        die("Error al conectar con la base de datos.");
    }
}

// ============================================================================
// SISTEMA DE AUTENTICACIÓN (NUEVO)
// ============================================================================

// Incluir clases de autenticación
require_once 'auth/Auth.php';
require_once 'auth/UserManager.php';
require_once 'auth/middleware.php';

// Inicializar sistema de autenticación
$auth = new Auth($pdo);
$userManager = new UserManager($pdo);

// Configuración de la aplicación
define('SITE_NAME', 'Casa Cel');

// ============================================================================
// FUNCIONES HELPER (EXISTENTES)
// ============================================================================

function redirect($url)
{
    header("Location: " . BASE_URL . $url);
    exit;
}

function sanitize_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function json_response($success, $message = '', $data = null)
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
