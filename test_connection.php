<?php
/**
 * Database Connection Test
 * Access: http://localhost/Magang/test_connection.php
 */

require_once 'config/database.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success {
            color: #10b981;
            font-size: 24px;
            margin: 20px 0;
        }
        .error {
            color: #ef4444;
            font-size: 18px;
            margin: 20px 0;
        }
        .info {
            background: #e0f2fe;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        h1 {
            color: #1e40af;
        }
        pre {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>🔌 Database Connection Test</h1>
        
        <?php
        try {
            $db = Database::getInstance()->getConnection();
            echo '<div class="success">✅ Database connection successful!</div>';
            
            echo '<div class="info">';
            echo '<strong>Database Info:</strong><br>';
            echo 'Host: ' . DB_HOST . '<br>';
            echo 'Database: ' . DB_NAME . '<br>';
            echo 'Connection: Active<br>';
            echo '</div>';
            
            // Test query
            $stmt = $db->query("SELECT COUNT(*) as total FROM users");
            $result = $stmt->fetch();
            echo '<div class="info">';
            echo '<strong>Test Query Result:</strong><br>';
            echo 'Total users in database: ' . $result['total'];
            echo '</div>';
            
            // List tables
            $stmt = $db->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            echo '<div class="info">';
            echo '<strong>Available Tables:</strong><br>';
            echo '<pre>' . implode("\n", $tables) . '</pre>';
            echo '</div>';
            
        } catch (Exception $e) {
            echo '<div class="error">❌ Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            echo '<div class="info">';
            echo '<strong>Troubleshooting:</strong><br>';
            echo '1. Pastikan MySQL di XAMPP sudah running<br>';
            echo '2. Pastikan database "presmas_esgul" sudah dibuat<br>';
            echo '3. Import file database/schema.sql<br>';
            echo '4. Cek kredensial di config/config.php<br>';
            echo '</div>';
        }
        ?>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #e5e7eb;">
            <strong>Next Steps:</strong><br>
            <ol>
                <li>Test login API: <code>api/auth/login.php</code></li>
                <li>Test frontend: <a href="login.html">login.html</a></li>
                <li>View homepage: <a href="index.html">index.html</a></li>
            </ol>
        </div>
    </div>
</body>
</html>
