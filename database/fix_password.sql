-- ============================================
-- Fix Admin Login - Update Password Hash
-- Jalankan query ini di phpMyAdmin jika sudah ada database
-- ============================================

USE presmas_esgul;

-- Update password untuk semua user ke 'admin123' dengan hash yang benar
UPDATE users SET password = '$2y$10$PqF6xrHag2NVXJkxDR1D1O1VX3OyDeojXBUvwTE58MJmP0W4SMcZW' WHERE nim IN ('ADM001', '20211001', '20211002', '20221003');

-- Verifikasi update
SELECT nim, nama, role, 
       CASE 
           WHEN password = '$2y$10$PqF6xrHag2NVXJkxDR1D1O1VX3OyDeojXBUvwTE58MJmP0W4SMcZW' 
           THEN '✅ Password Correct' 
           ELSE '❌ Password Wrong' 
       END as password_status
FROM users 
WHERE nim IN ('ADM001', '20211001', '20211002', '20221003');
