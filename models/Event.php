<?php
/**
 * Event Model
 */

require_once __DIR__ . '/../config/database.php';

class Event {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($filters = [], $page = 1, $perPage = 12) {
        try {
            $where = ["1=1"];
            $params = [];
            
            if (!empty($filters['status'])) {
                $where[] = "status = ?";
                $params[] = $filters['status'];
            }
            
            if (!empty($filters['search'])) {
                $where[] = "(nama_event LIKE ? OR deskripsi LIKE ? OR lokasi LIKE ?)";
                $searchTerm = '%' . $filters['search'] . '%';
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }
            
            $whereClause = implode(' AND ', $where);
            
            $countStmt = $this->db->prepare("SELECT COUNT(*) as total FROM events WHERE $whereClause");
            $countStmt->execute($params);
            $total = $countStmt->fetch()['total'];
            
            $offset = ($page - 1) * $perPage;
            $stmt = $this->db->prepare("
                SELECT * FROM events 
                WHERE $whereClause 
                ORDER BY tanggal_mulai DESC 
                LIMIT ? OFFSET ?
            ");
            
            $params[] = $perPage;
            $params[] = $offset;
            $stmt->execute($params);
            
            $data = $stmt->fetchAll();
            
            return [
                'success' => true,
                'data' => $data,
                'pagination' => [
                    'page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'total_pages' => ceil($total / $perPage)
                ]
            ];
        } catch (PDOException $e) {
            error_log("Get Events Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Gagal mengambil data event'];
        }
    }
    
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM events WHERE id = ?");
            $stmt->execute([$id]);
            $data = $stmt->fetch();
            
            if ($data) {
                return ['success' => true, 'data' => $data];
            } else {
                return ['success' => false, 'message' => 'Event tidak ditemukan'];
            }
        } catch (PDOException $e) {
            error_log("Get Event Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Gagal mengambil data event'];
        }
    }
    
    public function create($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO events (nama_event, deskripsi, tanggal_mulai, tanggal_selesai, lokasi, kuota, thumbnail, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'upcoming')
            ");
            
            $stmt->execute([
                $data['nama_event'],
                $data['deskripsi'],
                $data['tanggal_mulai'],
                $data['tanggal_selesai'],
                $data['lokasi'],
                $data['kuota'],
                $data['thumbnail'] ?? null
            ]);
            
            return ['success' => true, 'message' => 'Event berhasil ditambahkan', 'id' => $this->db->lastInsertId()];
        } catch (PDOException $e) {
            error_log("Create Event Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Gagal menambahkan event'];
        }
    }
    
    public function update($id, $data) {
        try {
            $stmt = $this->db->prepare("
                UPDATE events 
                SET nama_event = ?, deskripsi = ?, tanggal_mulai = ?, tanggal_selesai = ?, 
                    lokasi = ?, kuota = ?, thumbnail = ?, status = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $data['nama_event'],
                $data['deskripsi'],
                $data['tanggal_mulai'],
                $data['tanggal_selesai'],
                $data['lokasi'],
                $data['kuota'],
                $data['thumbnail'] ?? null,
                $data['status'] ?? 'upcoming',
                $id
            ]);
            
            return ['success' => true, 'message' => 'Event berhasil diupdate'];
        } catch (PDOException $e) {
            error_log("Update Event Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Gagal mengupdate event'];
        }
    }
    
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM events WHERE id = ?");
            $stmt->execute([$id]);
            
            return ['success' => true, 'message' => 'Event berhasil dihapus'];
        } catch (PDOException $e) {
            error_log("Delete Event Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Gagal menghapus event'];
        }
    }
}
?>
