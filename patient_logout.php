<?php
session_start();
include "db.php";

if (isset($_SESSION['patient_id'])) {
    $patient_id = $_SESSION['patient_id'];
$stmt = $conn->prepare("UPDATE patients SET remember_token = NULL WHERE id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$stmt->close();
}

if (isset($_COOKIE['remember_patient'])) {
    unset($_COOKIE['remember_patient']);
    setcookie('remember_patient', '', time() - 3600, '/'); // empty value and old timestamp
}

unset($_SESSION['patient_id']);
unset($_SESSION['patient_email']);
session_destroy();

header("Location: PatientLoginRegistration.php");
exit;
?>
