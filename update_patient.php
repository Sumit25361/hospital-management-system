<?php
include 'db_config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM patients WHERE id = $id";
    $result = $conn->query($sql);
    $patient = $result->fetch_assoc();
} else {
    die("Invalid patient ID.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $number = htmlspecialchars($_POST['number']);
    $name = htmlspecialchars($_POST['name']);
    $gender = htmlspecialchars($_POST['gender']);
    $disease = htmlspecialchars($_POST['disease']);
    $room = htmlspecialchars($_POST['room']);
    $time = htmlspecialchars($_POST['time']);
    $deposit = htmlspecialchars($_POST['deposit']);
    $update_sql = "UPDATE patients SET 
                    number='$number', 
                    name='$name', 
                    gender='$gender', 
                    disease='$disease', 
                    room='$room', 
                    time='$time', 
                    deposit='$deposit' 
                    WHERE id = $id";

    if ($conn->query($update_sql) === TRUE) {
        $success_message = "Patient updated successfully!";
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Patient</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 600px;
        }

        .form-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            padding: 40px;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .form-header h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #666;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="text"],
        input[type="number"],
        input[type="datetime-local"],
        textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="datetime-local"]:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .radio-group {
            display: flex;
            gap: 24px;
            padding: 12px 0;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        input[type="radio"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #667eea;
        }

        .radio-option label {
            margin-bottom: 0;
            text-transform: none;
            letter-spacing: normal;
            font-weight: 500;
            cursor: pointer;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 640px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .form-card {
                padding: 24px;
            }
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        button[type="submit"],
        .btn-back {
            flex: 1;
            padding: 14px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }

        button[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-back {
            background: #f0f0f0;
            color: #333;
        }

        .btn-back:hover {
            background: #e0e0e0;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #f5c6cb;
        }

        .success-message {
            text-align: center;
            padding: 40px 20px;
        }

        .success-icon {
            font-size: 48px;
            margin-bottom: 16px;
        }

        .success-message h2 {
            color: #28a745;
            margin-bottom: 16px;
        }

        .success-message a {
            display: inline-block;
            padding: 12px 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 16px;
            transition: all 0.3s ease;
        }

        .success-message a:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>

<body>
    <div class="container">
        <?php if (isset($success_message)): ?>
            <div class="form-card success-message">
                <div class="success-icon">✓</div>
                <h2><?php echo $success_message; ?></h2>
                <p>The patient information has been successfully updated in the system.</p>
                <a href="patient.php">Go Back to Patients</a>
            </div>
        <?php else: ?>
            <div class="form-card">
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-error"><?php echo $error_message; ?></div>
                <?php endif; ?>

                <div class="form-header">
                    <h1>Update Patient Information</h1>
                    <p>Modify patient details and medical information</p>
                </div>

                <form action="update_patient.php?id=<?php echo htmlspecialchars($id); ?>" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="number">Patient Number</label>
                            <input type="text" id="number" name="number"
                                value="<?php echo htmlspecialchars($patient['number']); ?>" required />
                        </div>

                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name"
                                value="<?php echo htmlspecialchars($patient['name']); ?>" required />
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Gender</label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" id="male" name="gender" value="Male" <?php echo ($patient['gender'] == 'Male') ? 'checked' : ''; ?> required />
                                <label for="male">Male</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="female" name="gender" value="Female" <?php echo ($patient['gender'] == 'Female') ? 'checked' : ''; ?> required />
                                <label for="female">Female</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="disease">Disease and Symptoms</label>
                        <textarea id="disease" name="disease"
                            required><?php echo htmlspecialchars($patient['disease']); ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="room">Room Number</label>
                            <input type="number" id="room" name="room"
                                value="<?php echo htmlspecialchars($patient['room']); ?>" required />
                        </div>

                        <div class="form-group">
                            <label for="deposit">Deposit Amount</label>
                            <input type="number" id="deposit" name="deposit" step="0.01"
                                value="<?php echo htmlspecialchars($patient['deposit']); ?>" required />
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="time">Admission Date & Time</label>
                        <input type="datetime-local" id="time" name="time"
                            value="<?php echo htmlspecialchars($patient['time']); ?>" required />
                    </div>

                    <div class="button-group">
                        <button type="submit">Update Patient</button>
                        <a href="patient.php" class="btn-back">Cancel</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>