<?php
// This is a one-time setup script to create your database table.
require_once 'config.php';

$conn = getConnection();
if (!$conn) {
    die("Connection failed: " . pg_last_error());
}

$sql = "CREATE TABLE IF NOT EXISTS staff_profiles (
    id SERIAL PRIMARY KEY,
    staff_id VARCHAR(50) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    dob DATE NOT NULL,
    designation VARCHAR(100) NOT NULL,
    appointment_date DATE NOT NULL,
    qualification TEXT NOT NULL,
    passport_photo TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

$result = pg_query($conn, $sql);

if ($result) {
    echo "Table 'staff_profiles' created successfully! 🎉";
} else {
    echo "Error creating table: " . pg_last_error($conn);
}

pg_close($conn);
?>