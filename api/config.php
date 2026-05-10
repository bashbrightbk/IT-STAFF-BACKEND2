<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ========== RENDER POSTGRESQL CONFIGURATION ==========
// Copy your Internal Connection String from Render PostgreSQL dashboard
// It looks like: postgresql://username:password@host:port/database
define('DATABASE_URL', 'postgresql://staff_user:NLnItZ76O1VApXINPyNrsJW73b7SRZX6@dpg-d809tt7aqgkc739uvas0-a/staff_management_le44'); // 👈 REPLACE THIS

function getConnection() {
    $url = parse_url(DATABASE_URL);
    $host = $url['host'];
    $port = $url['port'];
    $dbname = ltrim($url['path'], '/');
    $user = $url['user'];
    $password = $url['pass'];

    $conn_str = "host=$host port=$port dbname=$dbname user=$user password=$password";
    
    $conn = pg_connect($conn_str);
    if (!$conn) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        exit();
    }
    return $conn;
}

function sendResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data);
    exit();
}

function getInputData() {
    $json = file_get_contents('php://input');
    return json_decode($json, true);
}
?>