<?php
// frontend/dashboard.php
session_start();

// FIX: Standardized to lowercase "login.php" to avoid case-sensitivity 404 errors on Linux servers
if (!isset($_SESSION['username']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// If we get here, user is securely logged in
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estate Management Dashboard</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(to right, #f4f6f9, #e9ecef); 
            margin: 0; 
            padding: 20px; 
        }
        .dashboard {
            max-width: 1100px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        h1 { color: #333; margin: 0; }
        .welcome {
            color: #666;
            font-size: 18px;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .logout-btn:hover { background: #c82333; }
        
        .btn-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .btn {
            padding: 25px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
        }
        .btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,123,255,0.4);
        }
        .btn-staff { background: #28a745; }
        .btn-staff:hover { background: #218838; }
        .btn-houses { background: #17a2b8; }
        .btn-houses:hover { background: #138496; }
    </style>
</head>
<body>

<div class="dashboard">
    <div class="header">
        <div>
            <h1>🏠 Estate Management System</h1>
            <p class="welcome">Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>!</p>
        </div>
        <a href="logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="btn-grid">
        <a href="add_staff.php" class="btn btn-staff">
            👷 Add New Staff Member
        </a>
        
        <a href="view_staff.php" class="btn btn-staff">
            📋 View All Staff & House Assignments
        </a>

        <a href="add_house.php" class="btn btn-houses">
            🏡 Add New House / Property
        </a>
        
        <a href="view_houses.php" class="btn btn-houses">
            🏠 View All Houses
        </a>
    </div>
</div>

</body>
</html>
