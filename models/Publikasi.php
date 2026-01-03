<?php
/**
 * Publikasi (Publication) Model
 */

require_once __DIR__ . '/../config/database.php';

class Publikasi {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all publikasi with filters and pagination
     */
    public function getAll($filters = [], $page = 1, $perPage = 12) {
        try {
            $where = ["status = 'approved'"];
            $params = [];
            
            if (!empty($filters['jenis'])) {
                $where[] = "jenis = ?";
                $params[] = $filters['jenis'];
            }
            
            if (!empty($filters['tahun'])) {
                $where[] = "tahun_terbit = ?";
                $params[] = $filters['tahun'];
            }
            
            if (!empty($filters['kategori'])) {
                $where[] = "kategori = ?";
                $params[] = $filters['kategori'];
            }
            
            if (!empty($filters['search'])) {
                $where[] = "(judul LIKE ? OR abstrak LIKE ? OR penulis LIKE ?)";
                $searchTerm = '%' . $filters['search'] . '%';
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }
            
            if (!empty($filters['user_id'])) {
                $where[] = "user_id = ?";
                $params[] = $filters['user_id'];
            }
            
            $whereClause = implode(' AND ', $where);
            
            // Count total records
            $countStmt = $this->db->prepare("SELECT COUNT(*) as total FROM publikasi WHERE $whereClause");
            $countStmt->execute($params);
            $total = $countStmt->fetch()['total'];
            
            // Calculate pagination
            $offset = ($page - 1) * $perPage;
            $totalPages = ceil($total / $perPage);
            
            // Get records
            $stmt = $this->db->prepare("
                SELECT p.*, u.nama as nama_penulis, u.fakultas, u.jurusan
                FROM publikasi p
                JOIN users u ON p.user_id = u.id
                WHERE $whereClause
                ORDER BY p.tahun_terbit DESC, p.created_at DESC
                LIMIT ? OFFSET ?
            ");
            
            $params[] = $perPage;
            $params[] = $offset;
            $stmt->execute($params);
            $publikasi = $stmt->fetchAll();
            
            return [
                'success' => true,
                'data' => $publikasi,
                'pagination' => [
                    'page' => $page,
                    'per_page' => $perPage,
                    'total_records' => $total,
                    'total_pages' => $totalPages
                ]
            ];
            
        } catch (PDOException $e) {
            error_log("Get Publikasi Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Get publikasi by ID
     */
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT p.*, u.nama as nama_penulis, u.fakultas, u.jurusan, u.angkatan
                FROM publikasi p
                JOIN users u ON p.user_id = u.id
                WHERE p.id = ?
            ");
            $stmt->execute([$id]);
            $publikasi = $stmt->fetch();
            
            if (!$publikasi) {
                return ['success' => false, 'message' => 'Publikasi tidak ditemukan'];
            }
            
            // Increment views
            $this->incrementViews($id);
            
            return ['success' => true, 'data' => $publikasi];
            
        } catch (PDOException $e) {
            error_log("Get Publikasi By ID Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Create new publikasi
     */
    public function create($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO publikasi (
                    user_id, judul, abstrak, penulis, jenis, penerbit,
                    tahun_terbit, isbn_issn, url_file, cover, kategori, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $data['user_id'],
                $data['judul'],
                $data['abstrak'] ?? null,
                $data['penulis'],
                $data['jenis'],
                $data['penerbit'] ?? null,
                $data['tahun_terbit'],
                $data['isbn_issn'] ?? null,
                $data['url_file'] ?? null,
                $data['cover'] ?? null,
                $data['kategori'] ?? null,
                $data['status'] ?? 'pending'
            ]);
            
            return [
                'success' => true,
                'message' => 'Publikasi berhasil ditambahkan',
                'id' => $this->db->lastInsertId()
            ];
            
        } catch (PDOException $e) {
            error_log("Create Publikasi Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Update publikasi
     */
    public function update($id, $data) {
        try {
            $fields = [];
            $values = [];
            
            $allowedFields = [
                'judul', 'abstrak', 'penulis', 'jenis', 'penerbit',
                'tahun_terbit', 'isbn_issn', 'url_file', 'cover', 'kategori', 'status'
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
            $sql = "UPDATE publikasi SET " . implode(", ", $fields) . " WHERE id = ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($values);
            
            return ['success' => true, 'message' => 'Publikasi berhasil diupdate'];
            
        } catch (PDOException $e) {
            error_log("Update Publikasi Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Delete publikasi
     */
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM publikasi WHERE id = ?");
            $stmt->execute([$id]);
            
            return ['success' => true, 'message' => 'Publikasi berhasil dihapus'];
            
        } catch (PDOException $e) {
            error_log("Delete Publikasi Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    /**
     * Increment views counter
     */
    private function incrementViews($id) {
        try {
            $stmt = $this->db->prepare("UPDATE publikasi SET views = views + 1 WHERE id = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Increment Views Error: " . $e->getMessage());
        }
    }
    
    /**
     * Increment downloads counter
     */
    public function incrementDownloads($id) {
        try {
            $stmt = $this->db->prepare("UPDATE publikasi SET downloads = downloads + 1 WHERE id = ?");
            $stmt->execute([$id]);
            return ['success' => true];
        } catch (PDOException $e) {
            error_log("Increment Downloads Error: " . $e->getMessage());
            return ['success' => false];
        }
    }
    
    /**
     * Get publikasi statistics
     */
    public function getStatistics($userId = null) {
        try {
            $where = $userId ? "WHERE user_id = ? AND status = 'approved'" : "WHERE status = 'approved'";
            $params = $userId ? [$userId] : [];
            
            $stmt = $this->db->prepare("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN jenis = 'jurnal' THEN 1 ELSE 0 END) as jurnal,
                    SUM(CASE WHEN jenis = 'skripsi' THEN 1 ELSE 0 END) as skripsi,
                    SUM(CASE WHEN jenis = 'tesis' THEN 1 ELSE 0 END) as tesis,
                    SUM(CASE WHEN jenis = 'buku' THEN 1 ELSE 0 END) as buku,
                    SUM(downloads) as total_downloads,
                    SUM(views) as total_views
                FROM publikasi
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
