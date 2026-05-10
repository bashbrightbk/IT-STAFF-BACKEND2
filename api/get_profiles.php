<?php
require_once 'config.php';

$conn = getConnection();
$result = pg_query($conn, "SELECT * FROM staff_profiles ORDER BY created_at DESC");

$profiles = [];
while ($row = pg_fetch_assoc($result)) {
    $profiles[] = [
        'id' => (int)$row['id'],
        'staffId' => $row['staff_id'],
        'fullName' => $row['full_name'],
        'phone' => $row['phone'],
        'dob' => $row['dob'],
        'designation' => $row['designation'],
        'appointmentDate' => $row['appointment_date'],
        'qualification' => $row['qualification'],
        'passportDataURL' => $row['passport_photo'],
        'createdAt' => $row['created_at']
    ];
}

sendResponse($profiles);
pg_close($conn);
?>