<?php
require_once __DIR__ . '/../backend/db.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New House</title>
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
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            background: #28a745;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
        }
        button:hover { background: #218838; }
        .success { color: green; background: #d4edda; padding: 12px; border-radius: 5px; }
        .error { color: red; background: #f8d7da; padding: 12px; border-radius: 5px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>🏠 Add New House</h2>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $stmt = $pdo->prepare("INSERT INTO houses 
                (house_id, category, bedroom_count, base_rent, service_fee, status) 
                VALUES (?, ?, ?, ?, ?, ?)");

            $stmt->execute([
                $_POST['house_id'],
                $_POST['category'],
                $_POST['bedroom_count'],
                $_POST['base_rent'],
                $_POST['service_fee'],
                $_POST['status']
            ]);

            echo "<p class='success'>✅ House added successfully!</p>";
        } catch (PDOException $e) {
            echo "<p class='error'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
    ?>

    <form method="POST">
        <label>House ID (e.g. H001, A102):</label>
        <input type="text" name="house_id" required placeholder="H001">

        <label>Category (e.g. Apartment, Bungalow, Maisonette):</label>
        <input type="text" name="category" required placeholder="Apartment">

        <label>Bedroom Count:</label>
        <select name="bedroom_count" required>
            <option value="One Bedroom">One Bedroom</option>
            <option value="Two Bedroom">Two Bedroom</option>
            <option value="Three Bedroom">Three Bedroom</option>
        </select>

        <label>Base Rent (KSh):</label>
        <input type="number" name="base_rent" step="0.01" required placeholder="2000.00">

        <label>Service Fee (KSh):</label>
        <input type="number" name="service_fee" step="0.01" required placeholder="3000.00">

        <label>Status:</label>
        <select name="status" required>
            <option value="Available">Available</option>
            <option value="Occupied">Occupied</option>
            <option value="Maintenance">Maintenance</option>
        </select>

        <button type="submit">Add House to Database</button>
    </form>
</div>

</body>
</html>
