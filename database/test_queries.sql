-- ============================================
-- Quick Test Queries
-- Run these in phpMyAdmin to test the database
-- ============================================

-- 1. Check all tables exist
SHOW TABLES;
-- Expected: 7 tables (users, prestasi, publikasi, events, event_registrations, support_tickets, sessions)

-- 2. Count total users
SELECT COUNT(*) as total_users FROM users;
-- Expected: 4 users (1 admin + 3 students)

-- 3. List all users with their roles
SELECT nim, nama, email, role, fakultas FROM users;

-- 4. Check prestasi data
SELECT 
    p.id,
    p.judul,
    p.kategori,
    p.tingkat,
    p.peringkat,
    u.nama as mahasiswa,
    p.status
FROM prestasi p
JOIN users u ON p.user_id = u.id;
-- Expected: 3 achievements

-- 5. Check publikasi data
SELECT 
    pub.id,
    pub.judul,
    pub.jenis,
    pub.tahun_terbit,
    u.nama as penulis,
    pub.status
FROM publikasi pub
JOIN users u ON pub.user_id = u.id;
-- Expected: 2 publications

-- 6. Check upcoming events
SELECT id, judul, tanggal, waktu_mulai, lokasi, status
FROM events
WHERE status = 'upcoming'
ORDER BY tanggal ASC;
-- Expected: 3 events

-- 7. Test login query (simulate login)
SELECT id, nim, nama, email, role, fakultas, jurusan
FROM users
WHERE nim = '20211001' AND status = 'active';
-- Expected: 1 row (Sarah Amalia)

-- 8. Get prestasi with user info (API simulation)
SELECT 
    p.*,
    u.nama as nama_mahasiswa,
    u.fakultas,
    u.jurusan,
    u.foto_profil
FROM prestasi p
JOIN users u ON p.user_id = u.id
WHERE p.status = 'approved'
ORDER BY p.tanggal_lomba DESC
LIMIT 10;

-- 9. Get statistics
SELECT 
    COUNT(*) as total_prestasi,
    SUM(CASE WHEN kategori = 'akademik' THEN 1 ELSE 0 END) as akademik,
    SUM(CASE WHEN kategori = 'non-akademik' THEN 1 ELSE 0 END) as non_akademik,
    SUM(CASE WHEN tingkat = 'internasional' THEN 1 ELSE 0 END) as internasional,
    SUM(CASE WHEN tingkat = 'nasional' THEN 1 ELSE 0 END) as nasional
FROM prestasi
WHERE status = 'approved';

-- 10. Check session table structure
DESCRIBE sessions;
-- Should show: id, user_id, token, ip_address, user_agent, expires_at, created_at

-- ============================================
-- Cleanup Queries (if needed)
-- ============================================

-- Delete all sessions
-- DELETE FROM sessions;

-- Reset user password to 'admin123'
-- UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE nim = '20211001';

-- Approve all pending prestasi
-- UPDATE prestasi SET status = 'approved' WHERE status = 'pending';
