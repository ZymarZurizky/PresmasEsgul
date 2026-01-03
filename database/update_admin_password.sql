-- Update password untuk akun administrator
-- Password: admin123

UPDATE users 
SET password = '$2y$10$zbS3tDbR/rs/x5K9NbDxaOkZKgn4lvu9yrXNNghdxiv7SmJsP1l.S'
WHERE nim = 'ADM001';

-- Verifikasi update
SELECT nim, nama, email, role, is_active 
FROM users 
WHERE nim = 'ADM001';
