<?php
require_once __DIR__ . '/../backend/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Assignment</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #333; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:hover { background-color: #f8f9fa; }
        .no-house { color: orange; font-style: italic; }
    </style>
</head>
<body>

<div class="container">
    <h2>👷 Staff House Assignment & Rent</h2>

    <?php
    try {
        $stmt = $pdo->query("
            SELECT 
                s.payroll_no,
                CONCAT(s.first_name, ' ', s.last_name) AS full_name,
                s.phone,
                s.department,
                s.house_id,
                h.category,
                h.bedroom_count,
                h.base_rent,
                h.service_fee,
                (h.base_rent + h.service_fee) AS total_rent,
                h.status AS house_status
            FROM staff s
            LEFT JOIN houses h ON s.house_id = h.house_id
            ORDER BY s.payroll_no
        ");
        $staff = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($staff) > 0) {
            echo "<table>";
            echo "<tr>
                    <th>Payroll No</th>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>Department</th>
                    <th>House ID</th>
                    <th>Category</th>
                    <th>Bedrooms</th>
                    <th>Base Rent</th>
                    <th>Service Fee</th>
                    <th>Total Rent</th>
                    <th>House Status</th>
                  </tr>";

            foreach ($staff as $row) {
                echo "<tr>";
                echo "<td><strong>" . htmlspecialchars($row['payroll_no']) . "</strong></td>";
                echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                echo "<td>" . htmlspecialchars($row['department']) . "</td>";
                echo "<td>" . htmlspecialchars($row['house_id'] ?: '—') . "</td>";
                echo "<td>" . htmlspecialchars($row['category'] ?: '<span class="no-house">Not Assigned</span>') . "</td>";
                echo "<td>" . htmlspecialchars($row['bedroom_count'] ?: '—') . "</td>";
                echo "<td>" . ($row['base_rent'] ? number_format($row['base_rent'], 2) : '—') . "</td>";
                echo "<td>" . ($row['service_fee'] ? number_format($row['service_fee'], 2) : '—') . "</td>";
                echo "<td><strong>" . ($row['total_rent'] ? number_format($row['total_rent'], 2) : '—') . "</strong></td>";
                echo "<td>" . htmlspecialchars($row['house_status'] ?: '—') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='text-align:center; color:#666;'>No staff records found.</p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color:red; text-align:center;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    ?>
</div>

</body>
</html>