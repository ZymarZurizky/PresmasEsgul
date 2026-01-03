<?php
// Test login password verification

require_once 'config/database.php';

$db = Database::getInstance()->getConnection();

// Get user data
$stmt = $db->prepare("SELECT nim, nama, password FROM users WHERE nim = 'ADM001'");
$stmt->execute();
$user = $stmt->fetch();

echo "=== TEST LOGIN ADM001 ===\n\n";
echo "NIM: " . $user['nim'] . "\n";
echo "Nama: " . $user['nama'] . "\n";
echo "Password Hash: " . $user['password'] . "\n\n";

// Test password
$test_password = 'admin123';
echo "Testing password: " . $test_password . "\n";
$result = password_verify($test_password, $user['password']);

if ($result) {
    echo "✓ PASSWORD COCOK!\n";
} else {
    echo "✗ PASSWORD TIDAK COCOK!\n\n";
    
    // Generate new hash
    $new_hash = password_hash($test_password, PASSWORD_BCRYPT);
    echo "Hash baru yang harus digunakan:\n";
    echo $new_hash . "\n\n";
    
    echo "Jalankan query ini:\n";
    echo "UPDATE users SET password = '$new_hash' WHERE nim = 'ADM001';\n";
}
?>
