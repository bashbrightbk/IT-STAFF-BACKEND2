<?php
require_once 'config.php';

$data = getInputData();

if (empty($data['id'])) {
    sendResponse(['error' => 'Profile ID required'], 400);
}

$conn = getConnection();
$delete = pg_prepare($conn, "delete_profile", "DELETE FROM staff_profiles WHERE id = $1");
$result = pg_execute($conn, "delete_profile", [$data['id']]);

if ($result) {
    sendResponse(['success' => true, 'message' => 'Profile deleted']);
} else {
    sendResponse(['error' => 'Delete failed'], 500);
}

pg_close($conn);
?>