<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db_config.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Search Logic
$search = "";
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM patients WHERE name LIKE '%$search%' OR number LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM patients";
}

$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Information System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0066cc;
            --primary-dark: #0052a3;
            --accent: #00d9ff;
            --bg-light: #f5f7fa;
            --bg-white: #ffffff;
            --text-dark: #1a1f36;
            --text-gray: #6b7280;
            --border-color: #e5e7eb;
            --success: #10b981;
            --warning: #f59e0b;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
            min-height: 100vh;
            padding: 30px 20px;
            color: var(--text-dark);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Redesigned header with modern styling */
        .header {
            margin-bottom: 50px;
            animation: fadeInDown 0.6s ease-out;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-content h1 {
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
            letter-spacing: -1px;
        }

        .header-content p {
            font-size: 1rem;
            color: var(--text-gray);
            font-weight: 400;
        }

        .header-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent);
            color: var(--primary-dark);
            padding: 10px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .header-badge::before {
            content: '✓';
            font-size: 1.2rem;
        }

        /* Modern table wrapper with better shadow and spacing */
        .table-wrapper {
            background: var(--bg-white);
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08), 0 2px 8px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
            border: 1px solid var(--border-color);
        }

        .table-inner {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Enhanced thead with modern gradient and better contrast */
        thead {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        }

        th {
            padding: 20px 16px;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Improved row styling with better hover effects */
        tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        tbody tr:hover {
            background-color: var(--bg-light);
            box-shadow: inset 0 0 30px rgba(0, 102, 204, 0.05);
            transform: translateY(-2px);
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        td {
            padding: 18px 16px;
            color: var(--text-dark);
            font-size: 0.95rem;
            font-weight: 500;
        }

        td:first-child {
            font-weight: 600;
            color: var(--primary);
        }

        /* Status badges for disease column */
        tbody tr td:nth-child(5) {
            position: relative;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            background: var(--bg-light);
            color: var(--text-dark);
        }

        .status-badge.critical {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
        }

        .status-badge.warning {
            background: rgba(245, 158, 11, 0.1);
            color: #d97706;
        }

        .status-badge.stable {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
        }

        .empty-message {
            text-align: center;
            padding: 60px 40px;
            color: var(--text-gray);
            font-size: 1.05rem;
        }

        .empty-icon {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        /* Back Button */
        .btn-container {
            text-align: center;
            margin-top: 30px;
            padding-bottom: 30px;
        }

        .btn-back {
            display: inline-block;
            background: white;
            color: var(--primary);
            padding: 12px 28px;
            border: 2px solid var(--primary);
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-back:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 102, 204, 0.2);
        }

        /* Added animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive design improvements */
        @media (max-width: 1024px) {
            .header-top {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }

            .header-content h1 {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 20px 16px;
            }

            .header {
                margin-bottom: 30px;
            }

            .header-content h1 {
                font-size: 1.8rem;
            }

            .header-content p {
                font-size: 0.95rem;
            }

            th,
            td {
                padding: 14px 10px;
                font-size: 0.85rem;
            }

            th {
                font-size: 0.8rem;
            }

            .table-wrapper {
                border-radius: 12px;
            }

            .empty-message {
                padding: 40px 20px;
                font-size: 0.95rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .header-content h1 {
                font-size: 1.5rem;
            }

            th,
            td {
                padding: 12px 8px;
                font-size: 0.8rem;
            }

            th {
                font-size: 0.75rem;
            }

            .header-badge {
                font-size: 0.8rem;
                padding: 8px 12px;
            }
        }

        /* Search Bar Styles */
        .search-container {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            max-width: 600px;
        }

        .search-container input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-container input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
        }

        .search-container button {
            padding: 12px 24px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .search-container button:hover {
            background: var(--primary-dark);
        }

        .clear-btn {
            padding: 12px 20px;
            background: #cbd5e1;
            color: #475569;
            text-decoration: none;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .clear-btn:hover {
            background: #94a3b8;
            color: white;
        }

        @media (max-width: 480px) {
            .search-container {
                flex-direction: column;
            }
        }

        /* Action Buttons */
        .action-btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            transition: all 0.2s ease;
        }

        .edit-btn {
            background-color: #e0f2fe;
            color: #0284c7;
        }

        .edit-btn:hover {
            background-color: #0284c7;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="header-top">
                <div class="header-content">
                    <h1>Patient Management</h1>
                    <p>Real-time patient records and medical information</p>
                </div>
                <div class="header-badge">Active System</div>
            </div>

            <!-- Search Bar -->
            <form method="GET" action="patient.php" class="search-container">
                <input type="text" name="search" placeholder="Search by name or number..."
                    value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="patient.php" class="clear-btn">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Improved table wrapper -->
        <div class="table-wrapper">
            <div class="table-inner">
                <table>
                    <thead>
                        <tr>
                            <th>Patient ID</th>
                            <th>Number</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Condition</th>
                            <th>Room</th>
                            <th>Admission</th>
                            <th>Deposit</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['number']); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['gender']); ?></td>
                                    <td><span class="status-badge"><?php echo htmlspecialchars($row['disease']); ?></span></td>
                                    <td><?php echo htmlspecialchars($row['room']); ?></td>
                                    <td><?php echo htmlspecialchars($row['time']); ?></td>
                                    <td>$<?php echo htmlspecialchars($row['deposit']); ?></td>
                                    <td>
                                        <a href="update_patient.php?id=<?php echo $row['id']; ?>"
                                            class="action-btn edit-btn">Edit</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8">
                                    <div class="empty-message">
                                        <div class="empty-icon">📋</div>
                                        <p>No patient records found. Check back soon.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="btn-container">
            <button type="button" onclick="window.location.href='index.html'" class="btn-back">Back to Home</button>
        </div>
    </div>
</body>

</html>
<?php
// Close connection at the extremely end
if (isset($conn))
    $conn->close();
?>