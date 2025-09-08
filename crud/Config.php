<?phpg
// ✅ Make sure this matches your database name
define('DB_HOST', 'localhost');
define('DB_NAME', 'employees'); // ← must match your database exactly
define('DB_USER', 'root');
define('DB_PASS', '');

// Timezone and error display
date_default_timezone_set('Asia/Manila');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
