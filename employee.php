<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db_config.php';

// Check if table exists
$table_check = "SHOW TABLES LIKE 'employees'";
$result = $conn->query($table_check);
if ($result->num_rows == 0) {
    // Table doesn't exist, show helpful message
    $no_table = true;
} else {
    $no_table = false;
    // Fetch employees
    $sql = "SELECT * FROM employees";
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Information</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #f1f5f9;
            min-height: 100vh;
            padding: 20px;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
            animation: slideDown 0.6s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header h1 {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .btn-add {
            background: #10b981;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-add:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .table-container {
            background: rgba(15, 23, 42, 0.5);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(148, 163, 184, 0.1);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.1) 0%, rgba(96, 165, 250, 0.05) 100%);
            border-bottom: 2px solid rgba(96, 165, 250, 0.2);
        }

        th {
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            color: #60a5fa;
            font-size: 14px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        tbody tr {
            border-bottom: 1px solid rgba(148, 163, 184, 0.1);
            transition: all 0.3s ease;
            color: #fff;
            /* Ensure text is visible */
        }

        tbody tr:hover {
            background: rgba(96, 165, 250, 0.08);
            transform: scale(1.01);
        }

        td {
            padding: 16px 20px;
            font-size: 14px;
            color: #e2e8f0;
        }

        td:first-child {
            font-weight: 600;
            color: #60a5fa;
        }

        .controls {
            display: flex;
            gap: 12px;
            padding: 20px;
            background: rgba(15, 23, 42, 0.5);
            border-top: 1px solid rgba(148, 163, 184, 0.1);
        }

        button.back-btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .delete-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .delete-btn:hover {
            background: #dc2626;
        }

        .logo img {
            width: 50px;
            height: 50px;
        }

        .no-data {
            padding: 40px;
            text-align: center;
            color: #94a3b8;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Orion Hospital - Employees</h1>
        <div class="header-actions">
            <a href="add_employee.html" class="btn-add">+ Add Employee</a>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Job</th>
                    <th>Salary</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Aadhar</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($no_table): ?>
                    <tr>
                        <td colspan="9" class="no-data">Table 'employees' does not exist. Please create it in phpMyAdmin.
                        </td>
                    </tr>
                <?php elseif ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['age']); ?></td>
                            <td><?php echo htmlspecialchars($row['gender']); ?></td>
                            <td><?php echo htmlspecialchars($row['job']); ?></td>
                            <td><?php echo htmlspecialchars($row['salary']); ?></td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['aadhar']); ?></td>
                            <td>
                                <form action="delete_employee.php" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this employee?');"
                                    style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="no-data">No employees found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="controls">
            <button class="back-btn" onclick="window.location.href='index.html'">← Back to Dashboard</button>
        </div>
    </div>
</body>

</html>
<?php if (isset($conn))
    $conn->close(); ?>