<?php
require_once 'config.php';

$data = getInputData();

$required = ['staffId', 'fullName', 'phone', 'dob', 'designation', 'appointmentDate', 'qualification', 'passportDataURL'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        sendResponse(['error' => "Missing field: $field"], 400);
    }
}

$conn = getConnection();

// Check if staff_id already exists
$check = pg_prepare($conn, "check_staff", "SELECT id FROM staff_profiles WHERE staff_id = $1");
$checkResult = pg_execute($conn, "check_staff", [$data['staffId']]);
if (pg_num_rows($checkResult) > 0) {
    sendResponse(['error' => 'Staff ID already exists'], 409);
}

// Insert new profile
$insert = pg_prepare($conn, "insert_profile", 
    "INSERT INTO staff_profiles (staff_id, full_name, phone, dob, designation, appointment_date, qualification, passport_photo) 
     VALUES ($1, $2, $3, $4, $5, $6, $7, $8) RETURNING id");
$result = pg_execute($conn, "insert_profile", [
    $data['staffId'], $data['fullName'], $data['phone'], $data['dob'],
    $data['designation'], $data['appointmentDate'], $data['qualification'], $data['passportDataURL']
]);

if ($result) {
    $newId = pg_fetch_result($result, 0, 'id');
    $data['id'] = (int)$newId;
    sendResponse(['success' => true, 'profile' => $data, 'message' => 'Profile created']);
} else {
    sendResponse(['error' => 'Database error: ' . pg_last_error($conn)], 500);
}

pg_close($conn);
?>