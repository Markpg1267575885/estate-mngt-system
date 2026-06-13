<?php
require_once __DIR__ . '/../backend/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Staff</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; }
        .form-container {
            max-width: 700px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #333; }
        input, select { 
            width: 100%; 
            padding: 10px; 
            margin: 8px 0; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
        }
        button {
            background: #007bff;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            width: 100%;
            cursor: pointer;
        }
        .success { background: #d4edda; color: #155724; padding: 12px; border-radius: 5px; }
        .error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>👷 Add New Staff Member</h2>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $stmt = $pdo->prepare("INSERT INTO staff 
                (payroll_no, first_name, last_name, phone, department, house_id) 
                VALUES (?, ?, ?, ?, ?, ?)");

            $stmt->execute([
                $_POST['payroll_no'],
                $_POST['first_name'],
                $_POST['last_name'],
                $_POST['phone'],
                $_POST['department'],
                $_POST['house_id'] ?: NULL
            ]);

            echo "<p class='success'>✅ Staff member added successfully!</p>";
        } catch (PDOException $e) {
            echo "<p class='error'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
    ?>

    <form method="POST">
        <label>Payroll Number:</label>
        <input type="text" name="payroll_no" required placeholder="P001">

        <label>First Name:</label>
        <input type="text" name="first_name" required>

        <label>Last Name:</label>
        <input type="text" name="last_name" required>

        <label>Phone Number:</label>
        <input type="text" name="phone" required placeholder="0712345678">

        <label>Department:</label>
        <select name="department" required>
            <option value="Security">Security</option>
            <option value="Cleaning">Cleaning</option>
            <option value="Maintenance">Maintenance</option>
            <option value="Administration">Administration</option>
            <option value="Management">Management</option>
        </select>

        <label>Assigned House ID (optional):</label>
        <input type="text" name="house_id" placeholder="H001">

        <button type="submit">Add Staff</button>
    </form>
</div>

</body>
</html>