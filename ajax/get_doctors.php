<?php
include '../includes/db.php';

header('Content-Type: application/json');

$specialization = $_GET['specialization'] ?? '';

if ($specialization) {
    $stmt = $conn->prepare("
        SELECT u.name 
        FROM users u
        JOIN doctor_profiles d ON u.id = d.doctor_id
        WHERE u.role = 'doctor' AND d.specialization = ?
    ");
    $stmt->bind_param("s", $specialization);
    $stmt->execute();
    $result = $stmt->get_result();

    $doctors = [];
    while ($row = $result->fetch_assoc()) {
        $doctors[] = ['name' => $row['name']];
    }

    echo json_encode($doctors);
} else {
    echo json_encode([]);
}
