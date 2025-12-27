<?php
require 'db.php';
include 'header.php';
?>

<h2>Database Connection Test</h2>

<?php
try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if ($tables) {
        echo "<p style='color:green;'>✅ Connected successfully to <b>moonstruck_db</b></p>";
        echo "<p>Available tables:</p><ul>";
        foreach ($tables as $t) echo "<li>$t</li>";
        echo "</ul>";
    } else {
        echo "<p>No tables found in the database.</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<?php include 'footer.php'; ?>
