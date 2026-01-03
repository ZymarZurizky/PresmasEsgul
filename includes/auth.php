<?php
/**
 * Authentication Helper Functions
 */

require_once __DIR__ . '/../config/database.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Login user with NIM and password
     */
    public function login($nim, $password) {
        try {
            $stmt = $this->db->prepare("
                SELECT id, nim, nama, email, password, role, fakultas, jurusan, angkatan, foto_profil, status 
                FROM users 
                WHERE nim = ? AND status = 'active'
            ");
            $stmt->execute([$nim]);
            $user = $stmt->fetch();
            
            if (!$user) {
                return ['success' => false, 'message' => 'NIM tidak ditemukan atau akun tidak aktif'];
            }
            
            if (!password_verify($password, $user['password'])) {
                return ['success' => false, 'message' => 'Password salah'];
            }
            
            // Create session token
            $token = $this->createSession($user['id']);
            
            // Remove password from response
            unset($user['password']);
            
            return [
                'success' => true,
                'message' => 'Login berhasil',
                'token' => $token,
                'user' => $user
            ];
            
        } catch (PDOException $e) {
            error_log("Login Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Register new user
     */
    public function register($data) {
        try {
            // Check if NIM already exists
            $stmt = $this->db->prepare("SELECT id FROM users WHERE nim = ?");
            $stmt->execute([$data['nim']]);
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'NIM sudah terdaftar'];
            }
            
            // Check if email already exists
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$data['email']]);
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'Email sudah terdaftar'];
            }
            
            // Hash password
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
            
            // Insert user
            $stmt = $this->db->prepare("
                INSERT INTO users (nim, nama, email, password, fakultas, jurusan, angkatan, role) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'mahasiswa')
            ");
            
            $stmt->execute([
                $data['nim'],
                $data['nama'],
                $data['email'],
                $hashedPassword,
                $data['fakultas'] ?? null,
                $data['jurusan'] ?? null,
                $data['angkatan'] ?? null
            ]);
            
            return [
                'success' => true,
                'message' => 'Registrasi berhasil',
                'user_id' => $this->db->lastInsertId()
            ];
            
        } catch (PDOException $e) {
            error_log("Registration Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Create session token
     */
    private function createSession($userId) {
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', time() + SESSION_LIFETIME);
        
        $stmt = $this->db->prepare("
            INSERT INTO sessions (user_id, token, ip_address, user_agent, expires_at) 
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $userId,
            $token,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null,
            $expiresAt
        ]);
        
        return $token;
    }
    
    /**
     * Verify session token
     */
    public function verifyToken($token) {
        try {
            $stmt = $this->db->prepare("
                SELECT s.user_id, u.id, u.nim, u.nama, u.email, u.role, u.fakultas, u.jurusan, u.foto_profil
                FROM sessions s
                JOIN users u ON s.user_id = u.id
                WHERE s.token = ? AND s.expires_at > NOW() AND u.status = 'active'
            ");
            $stmt->execute([$token]);
            $result = $stmt->fetch();
            
            if (!$result) {
                return ['success' => false, 'message' => 'Token tidak valid atau sudah kadaluarsa'];
            }
            
            return ['success' => true, 'user' => $result];
            
        } catch (PDOException $e) {
            error_log("Token Verification Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Logout user
     */
    public function logout($token) {
        try {
            $stmt = $this->db->prepare("DELETE FROM sessions WHERE token = ?");
            $stmt->execute([$token]);
            
            return ['success' => true, 'message' => 'Logout berhasil'];
        } catch (PDOException $e) {
            error_log("Logout Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Get user by ID
     */
    public function getUserById($userId) {
        try {
            $stmt = $this->db->prepare("
                SELECT id, nim, nama, email, role, fakultas, jurusan, angkatan, foto_profil, status, created_at
                FROM users 
                WHERE id = ?
            ");
            $stmt->execute([$userId]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Get User Error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Update user profile
     */
    public function updateProfile($userId, $data) {
        try {
            $fields = [];
            $values = [];
            
            if (isset($data['nama'])) {
                $fields[] = "nama = ?";
                $values[] = $data['nama'];
            }
            if (isset($data['email'])) {
                $fields[] = "email = ?";
                $values[] = $data['email'];
            }
            if (isset($data['fakultas'])) {
                $fields[] = "fakultas = ?";
                $values[] = $data['fakultas'];
            }
            if (isset($data['jurusan'])) {
                $fields[] = "jurusan = ?";
                $values[] = $data['jurusan'];
            }
            if (isset($data['foto_profil'])) {
                $fields[] = "foto_profil = ?";
                $values[] = $data['foto_profil'];
            }
            
            if (empty($fields)) {
                return ['success' => false, 'message' => 'Tidak ada data untuk diupdate'];
            }
            
            $values[] = $userId;
            $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE id = ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($values);
            
            return ['success' => true, 'message' => 'Profil berhasil diupdate'];
            
        } catch (PDOException $e) {
            error_log("Update Profile Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Change password
     */
    public function changePassword($userId, $oldPassword, $newPassword) {
        try {
            // Verify old password
            $stmt = $this->db->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            if (!$user || !password_verify($oldPassword, $user['password'])) {
                return ['success' => false, 'message' => 'Password lama salah'];
            }
            
            // Update password
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashedPassword, $userId]);
            
            return ['success' => true, 'message' => 'Password berhasil diubah'];
            
        } catch (PDOException $e) {
            error_log("Change Password Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
}

?>
