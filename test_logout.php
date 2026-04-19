<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Simulate a POST request to logout
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['action'] = 'logout';

ob_start();
require_once 'includes/auth.php';
$output = ob_get_clean();

header('Content-Type: application/json');
echo json_encode([
    'raw_output' => $output,
    'output_length' => strlen($output),
    'is_valid_json' => (json_decode($output) !== null),
    'json_error' => json_last_error_msg()
]);
?>
