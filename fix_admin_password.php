<?php
// Fix admin password directly

require_once 'config/database.php';

$db = Database::getInstance()->getConnection();

// Generate new password hash
$password = 'admin123';
$hash = password_hash($password, PASSWORD_BCRYPT);

echo "Generated hash: $hash\n\n";

// Update directly
$stmt = $db->prepare("UPDATE users SET password = ? WHERE nim = 'ADM001'");
$result = $stmt->execute([$hash]);

if ($result) {
    echo "✓ Password berhasil diupdate!\n\n";
    
    // Verify
    $stmt = $db->prepare("SELECT nim, nama, password FROM users WHERE nim = 'ADM001'");
    $stmt->execute();
    $user = $stmt->fetch();
    
    echo "Verifikasi:\n";
    echo "NIM: " . $user['nim'] . "\n";
    echo "Hash: " . $user['password'] . "\n";
    
    $verify = password_verify($password, $user['password']);
    echo "Test password '$password': " . ($verify ? "✓ COCOK!" : "✗ GAGAL!") . "\n";
} else {
    echo "✗ Gagal update password\n";
}
?>
