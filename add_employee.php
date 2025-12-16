<?php
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $job = $_POST['job'];
    $salary = $_POST['salary'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $aadhar = $_POST['aadhar'];

    $sql = "INSERT INTO employees (name, age, gender, job, salary, phone, email, aadhar)
            VALUES ('$name', '$age', '$gender', '$job', '$salary', '$phone', '$email', '$aadhar')";

    if ($conn->query($sql) === TRUE) {
        header("Location: employee.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>