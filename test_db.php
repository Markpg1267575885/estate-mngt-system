<?php
// Enable error reporting to catch any hidden problems
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. Include your database connection configurations
 require_once 'backend/db.php';  //  Fixed!


try {
    // 2. Try to run a simple test query
    $stmt = $pdo->query("SELECT DATABASE()");
    $current_db = $stmt->fetchColumn();
    
    // 3. Try to count how many rows are in your new houses table
    $table_check = $pdo->query("SELECT COUNT(*) FROM houses")->fetchColumn();

    // SUCCESS MESSAGE
    echo "<div style='padding: 20px; background: #d4edda; color: #155724; border-radius: 5px; font-family: sans-serif;'>";
    echo "<h2>🚀 Success! Database Connection Established.</h2>";
    echo "<p><strong>Connected to Database:</strong> " . htmlspecialchars($current_db) . "</p>";
    echo "<p><strong>Current Active Houses in Table:</strong> " . $table_check . "</p>";
    echo "</div>";

} catch (\PDOException $e) {
    // FAILURE MESSAGE WITH ERROR DETAILS
    echo "<div style='padding: 20px; background: #f8d7da; color: #721c24; border-radius: 5px; font-family: sans-serif;'>";
    echo "<h2>❌ Connection Failed!</h2>";
    echo "<p><strong>Error Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Check list:</strong></p>";
    echo "<ul>
            <li>Is your spelling of 'accommodation_db' matching inside db.php?</li>
            <li>Is MariaDB running in Termux?</li>
            <li>Did you run the CREATE TABLE script inside the MariaDB monitor?</li>
          </ul>";
    echo "</div>";
}
?>
