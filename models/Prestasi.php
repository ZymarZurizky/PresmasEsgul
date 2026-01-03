<?php
/**
 * Prestasi (Achievement) Model
 */

require_once __DIR__ . '/../config/database.php';

class Prestasi {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all prestasi with filters and pagination
     */
    public function getAll($filters = [], $page = 1, $perPage = 12) {
        try {
            $where = [];
            $params = [];
            
            if (!empty($filters['kategori'])) {
                $where[] = "kategori = ?";
                $params[] = $filters['kategori'];
            }
            
            if (!empty($filters['tingkat'])) {
                $where[] = "tingkat = ?";
                $params[] = $filters['tingkat'];
            }
            
            if (!empty($filters['search'])) {
                $where[] = "(judul LIKE ? OR deskripsi LIKE ? OR nama_lomba LIKE ?)";
                $searchTerm = '%' . $filters['search'] . '%';
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }
            
            if (!empty($filters['user_id'])) {
                $where[] = "user_id = ?";
                $params[] = $filters['user_id'];
            }
            
            $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
            
            // Count total records
            $countStmt = $this->db->prepare("SELECT COUNT(*) as total FROM prestasi $whereClause");
            $countStmt->execute($params);
            $total = $countStmt->fetch()['total'];
            
            // Calculate pagination
            $offset = ($page - 1) * $perPage;
            $totalPages = ceil($total / $perPage);
            
            // Get records
            $stmt = $this->db->prepare("
                SELECT p.*, u.nama as nama_mahasiswa, u.fakultas, u.jurusan, u.foto_profil
                FROM prestasi p
                JOIN users u ON p.user_id = u.id
                $whereClause
                ORDER BY p.tanggal_lomba DESC, p.created_at DESC
                LIMIT ? OFFSET ?
            ");
            
            $params[] = $perPage;
            $params[] = $offset;
            $stmt->execute($params);
            $prestasi = $stmt->fetchAll();
            
            return [
                'success' => true,
                'data' => $prestasi,
                'pagination' => [
                    'page' => $page,
                    'per_page' => $perPage,
                    'total_records' => $total,
                    'total_pages' => $totalPages
                ]
            ];
            
        } catch (PDOException $e) {
            error_log("Get Prestasi Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Get prestasi by ID
     */
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT p.*, u.nama as nama_mahasiswa, u.fakultas, u.jurusan, u.angkatan, u.foto_profil
                FROM prestasi p
                JOIN users u ON p.user_id = u.id
                WHERE p.id = ?
            ");
            $stmt->execute([$id]);
            $prestasi = $stmt->fetch();
            
            if (!$prestasi) {
                return ['success' => false, 'message' => 'Prestasi tidak ditemukan'];
            }
            
            // Increment views
            $this->incrementViews($id);
            
            return ['success' => true, 'data' => $prestasi];
            
        } catch (PDOException $e) {
            error_log("Get Prestasi By ID Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Create new prestasi
     */
    public function create($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO prestasi (
                    user_id, judul, deskripsi, kategori, tingkat, peringkat,
                    nama_lomba, penyelenggara, tanggal_lomba, lokasi,
                    thumbnail, sertifikat, dosen_pembimbing, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $data['user_id'],
                $data['judul'],
                $data['deskripsi'],
                $data['kategori'],
                $data['tingkat'],
                $data['peringkat'] ?? null,
                $data['nama_lomba'],
                $data['penyelenggara'] ?? null,
                $data['tanggal_lomba'],
                $data['lokasi'] ?? null,
                $data['thumbnail'] ?? null,
                $data['sertifikat'] ?? null,
                $data['dosen_pembimbing'] ?? null,
                $data['status'] ?? 'pending'
            ]);
            
            return [
                'success' => true,
                'message' => 'Prestasi berhasil ditambahkan',
                'id' => $this->db->lastInsertId()
            ];
            
        } catch (PDOException $e) {
            error_log("Create Prestasi Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Update prestasi
     */
    public function update($id, $data) {
        try {
            $fields = [];
            $values = [];
            
            $allowedFields = [
                'judul', 'deskripsi', 'kategori', 'tingkat', 'peringkat',
                'nama_lomba', 'penyelenggara', 'tanggal_lomba', 'lokasi',
                'thumbnail', 'sertifikat', 'dosen_pembimbing', 'status'
            ];
            
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $fields[] = "$field = ?";
                    $values[] = $data[$field];
                }
            }
            
            if (empty($fields)) {
                return ['success' => false, 'message' => 'Tidak ada data untuk diupdate'];
            }
            
            $values[] = $id;
            $sql = "UPDATE prestasi SET " . implode(", ", $fields) . " WHERE id = ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($values);
            
            return ['success' => true, 'message' => 'Prestasi berhasil diupdate'];
            
        } catch (PDOException $e) {
            error_log("Update Prestasi Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Delete prestasi
     */
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM prestasi WHERE id = ?");
            $stmt->execute([$id]);
            
            return ['success' => true, 'message' => 'Prestasi berhasil dihapus'];
            
        } catch (PDOException $e) {
            error_log("Delete Prestasi Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Increment views counter
     */
    private function incrementViews($id) {
        try {
            $stmt = $this->db->prepare("UPDATE prestasi SET views = views + 1 WHERE id = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Increment Views Error: " . $e->getMessage());
        }
    }
    
    /**
     * Get prestasi statistics
     */
    public function getStatistics($userId = null) {
        try {
            $where = $userId ? "WHERE user_id = ? AND status = 'approved'" : "WHERE status = 'approved'";
            $params = $userId ? [$userId] : [];
            
            $stmt = $this->db->prepare("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN kategori = 'akademik' THEN 1 ELSE 0 END) as akademik,
                    SUM(CASE WHEN kategori = 'non-akademik' THEN 1 ELSE 0 END) as non_akademik,
                    SUM(CASE WHEN tingkat = 'internasional' THEN 1 ELSE 0 END) as internasional,
                    SUM(CASE WHEN tingkat = 'nasional' THEN 1 ELSE 0 END) as nasional,
                    SUM(CASE WHEN tingkat = 'regional' THEN 1 ELSE 0 END) as regional
                FROM prestasi
                $where
            ");
            $stmt->execute($params);
            $stats = $stmt->fetch();
            
            return ['success' => true, 'data' => $stats];
            
        } catch (PDOException $e) {
            error_log("Get Statistics Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
}

?>
