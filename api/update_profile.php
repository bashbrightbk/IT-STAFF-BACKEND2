<?php
require_once 'config.php';

$data = getInputData();

if (empty($data['id'])) {
    sendResponse(['error' => 'Profile ID required'], 400);
}

$conn = getConnection();

// Check staff ID conflict
$check = pg_prepare($conn, "check_staff_update", "SELECT id FROM staff_profiles WHERE staff_id = $1 AND id != $2");
$checkResult = pg_execute($conn, "check_staff_update", [$data['staffId'], $data['id']]);
if (pg_num_rows($checkResult) > 0) {
    sendResponse(['error' => 'Staff ID already used by another profile'], 409);
}

$update = pg_prepare($conn, "update_profile",
    "UPDATE staff_profiles SET 
        staff_id = $1, full_name = $2, phone = $3, dob = $4,
        designation = $5, appointment_date = $6, qualification = $7, passport_photo = $8
     WHERE id = $9");
$result = pg_execute($conn, "update_profile", [
    $data['staffId'], $data['fullName'], $data['phone'], $data['dob'],
    $data['designation'], $data['appointmentDate'], $data['qualification'], $data['passportDataURL'],
    $data['id']
]);

if ($result) {
    sendResponse(['success' => true, 'message' => 'Profile updated']);
} else {
    sendResponse(['error' => 'Update failed: ' . pg_last_error($conn)], 500);
}

pg_close($conn);
?>