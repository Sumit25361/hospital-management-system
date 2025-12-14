<?php
include 'db_config.php';

if (isset($_POST['customerId'])) {
    $patient_id = $_POST['customerId'];

    // connection $conn is created in db_config.php

    $sql = "DELETE FROM patients WHERE id = $patient_id";

    if ($conn->query($sql) === TRUE) {
        echo "Patient discharged successfully!";
        header("Location: patient.php");
    } else {
        echo "Error: " . $conn->error;
    }
    $conn->close();
} else {
    echo "No patient ID provided.";
}
?>