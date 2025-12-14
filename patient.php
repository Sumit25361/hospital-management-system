<?php
include 'db_config.php';

// Fetch patient records
$sql = "SELECT * FROM patients";
$result = $conn->query($sql);

// Close connection after fetching the data
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Information</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 40px 20px;
            color: #2c3e50;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
        }

        .header h1 {
            font-size: 2.8rem;
            font-weight: 700;
            color: #1a3a52;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .header p {
            font-size: 1rem;
            color: #546e7a;
            font-weight: 400;
        }

        .table-wrapper {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        thead th {
            padding: 18px 16px;
            text-align: left;
            font-weight: 600;
            color: white;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
        }

        tbody tr {
            border-bottom: 1px solid #ecf0f1;
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background-color: #f8f9fb;
            transform: translateX(4px);
            box-shadow: inset 4px 0 0 #667eea;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody td {
            padding: 16px;
            font-size: 0.95rem;
            color: #2c3e50;
        }

        tbody td:first-child {
            font-weight: 600;
            color: #667eea;
        }

        .disease-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .action-cell a {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .action-cell a:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
        }

        .no-data p {
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .btn-back {
            display: inline-block;
            background: white;
            color: #667eea;
            padding: 12px 28px;
            border: 2px solid #667eea;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 1rem;
            margin-top: 30px;
        }

        .btn-back:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-container {
            text-align: center;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }

            thead th {
                padding: 12px 8px;
                font-size: 0.85rem;
            }

            tbody td {
                padding: 12px 8px;
                font-size: 0.85rem;
            }

            .action-cell a {
                padding: 6px 12px;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 20px 10px;
            }

            .header h1 {
                font-size: 1.5rem;
            }

            table {
                font-size: 0.8rem;
            }

            thead th {
                padding: 10px 6px;
            }

            tbody td {
                padding: 10px 6px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Patient Information</h1>
            <p>Healthcare Management System - Patient Registry</p>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Number</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Disease</th>
                        <th>Room</th>
                        <th>Admission Time</th>
                        <th>Deposit</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['number']); ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['gender']); ?></td>
                                <td><span class="disease-badge"><?php echo htmlspecialchars($row['disease']); ?></span></td>
                                <td><?php echo htmlspecialchars($row['room']); ?></td>
                                <td><?php echo htmlspecialchars($row['time']); ?></td>
                                <td>$<?php echo htmlspecialchars($row['deposit']); ?></td>
                                <td class="action-cell">
                                    <a href="update_patient.php?id=<?php echo htmlspecialchars($row['id']); ?>">Update</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9">
                                <div class="no-data">
                                    <p>No patients found in the system</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="btn-container">
            <button type="button" onclick="window.location.href='index.html'" class="btn-back">Back to Home</button>
        </div>
    </div>
</body>

</html>