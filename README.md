# Laporan Pengembangan Sistem Informasi Prestasi Mahasiswa (PresmasEsgul)

## BAB 1: PENDAHULUAN

### 1.1 Latar Belakang
Universitas Esa Unggul memiliki banyak mahasiswa berprestasi baik di bidang akademik maupun non-akademik. Namun, pendataan dan pengelolaan data prestasi tersebut seringkali masih dilakukan secara manual atau terpisah-pisah, sehingga menyulitkan dalam hal rekapitulasi, pelaporan, dan pemantauan.

Di era digital saat ini, kebutuhan akan sistem informasi yang terintegrasi sangatlah penting. Oleh karena itu, dikembangkanlah aplikasi **PresmasEsgul** (Prestasi Mahasiswa Esa Unggul), sebuah sistem berbasis web yang bertujuan untuk mempermudah pengelolaan data prestasi, publikasi, dan kegiatan mahasiswa. Sistem ini dirancang dengan antarmuka yang modern, responsif, dan mudah digunakan oleh berbagai kalangan pengguna, mulai dari Administrator, Dosen, hingga Mahasiswa.

### 1.2 Rumusan Masalah
Berdasarkan latar belakang di atas, rumusan masalah yang diangkat adalah:
1.  Bagaimana merancang sistem informasi pencatatan prestasi mahasiswa yang terpusat?
2.  Bagaimana mengimplementasikan fitur manajemen pengguna dengan hak akses yang berbeda (Role-based)?
3.  Bagaimana membuat antarmuka pengguna yang responsif dan mendukung kenyamanan pengguna (seperti fitur Dark Mode)?

### 1.3 Tujuan
Tujuan dari pengembangan sistem ini adalah:
1.  Membangun sistem informasi berbasis web untuk pengelolaan data prestasi mahasiswa.
2.  Menyediakan fitur manajemen pengguna (User Management) yang aman dan terstruktur.
3.  Mengimplementasikan teknologi web modern (Tailwind CSS, REST API) untuk performa dan pengalaman pengguna yang baik.

### 1.4 Manfaat
1.  **Bagi Universitas:** Mempermudah pendataan dan pelaporan prestasi mahasiswa untuk keperluan akreditasi dan pemeringkatan.
2.  **Bagi Mahasiswa:** Memudahkan mahasiswa dalam melaporkan dan mendokumentasikan prestasi yang telah diraih.
3.  **Bagi Pengembang:** Menambah wawasan dan pengalaman dalam pengembangan aplikasi web full-stack.

---

## BAB 2: LANDASAN TEORI

### 2.1 Pengembangan Web (Web Development)
Sistem ini dibangun menggunakan teknologi web standar yang terdiri dari HTML (HyperText Markup Language) untuk struktur halaman, CSS (Cascading Style Sheets) untuk tampilan, dan JavaScript untuk interaktivitas sisi klien.

### 2.2 Tailwind CSS
Untuk mempercepat proses styling dan menjamin konsistensi desain, sistem ini menggunakan **Tailwind CSS**. Framework ini memungkinkan pembuatan antarmuka yang kustom dengan pendekatan *utility-first*, serta memiliki dukungan bawaan untuk desain responsif dan mode gelap (*Dark Mode*).

### 2.3 PHP dan MySQL
Sisi server (Backend) dikembangkan menggunakan bahasa pemrograman **PHP** secara native untuk menangani logika bisnis dan komunikasi data. Penyimpanan data menggunakan **MySQL/MariaDB**, sebuah sistem manajemen basis data relasional (RDBMS) yang handal dan populer.

### 2.4 REST API
Komunikasi antara Frontend dan Backend menggunakan arsitektur **REST API** (Representational State Transfer Application Programming Interface). Data dikirim dan diterima dalam format JSON, memungkinkan pemisahan yang jelas antara logika tampilan dan logika data.

---

## BAB 3: PERANCANGAN SISTEM

### 3.1 Analisis Kebutuhan
Sistem membutuhkan fitur-fitur sebagai berikut:
*   **Otentikasi:** Login aman dengan token (Bearer Token) dan hashing password.
*   **Manajemen Pengguna:** CRUD (Create, Read, Update, Delete) data pengguna dengan role Administrator, Dosen, dan Mahasiswa.
*   **Manajemen Konten:** Pengelolaan data Prestasi, Publikasi, dan Event.
*   **Personalisasi:** Fitur ganti tema (Light/Dark Mode) dan profil pengguna.

### 3.2 Perancangan Database
Database dirancang dengan tabel utama:
*   `users` / `pengguna`: Menyimpan data akun (ID, Username, Password, Nama, Role).
*   Tabel pendukung lainnya untuk data prestasi, publikasi, dan event (disesuaikan dengan pengembangan modul terkait).

### 3.3 Perancangan Antarmuka (UI/UX)
Antarmuka dirancang dengan prinsip *Clean Design* dan *Mobile-First*.
*   **Dashboard:** Tampilan ringkasan data.
*   **Sidebar:** Navigasi utama yang konsisten di setiap halaman.
*   **Responsivitas:** Tampilan menyesuaikan ukuran layar (Desktop vs Mobile).

---

## BAB 4: IMPLEMENTASI DAN PEMBAHASAN

### 4.1 Implementasi Backend
Backend diimplementasikan menggunakan PHP Native dengan struktur folder `api/`.
*   **Koneksi Database:** Menggunakan PDO (PHP Data Objects) untuk keamanan dan fleksibilitas.
*   **Endpoint API:**
    *   `api/auth/login.php`: Menangani proses login dan pembuatan token.
    *   `api/user/getAll.php`: Mengambil daftar semua pengguna.
    *   `api/user/create.php`: Menambah pengguna baru dengan validasi.
    *   `api/user/update.php`: Memperbarui data pengguna.
    *   `api/user/delete.php`: Menghapus pengguna.
*   **Keamanan:** Password di-hash menggunakan `bcrypt`. Setiap request ke API dilindungi dengan pengecekan Header `Authorization: Bearer <token>`.

### 4.2 Implementasi Frontend
Frontend dibangun dengan HTML dan JavaScript Vanilla yang terintegrasi dengan Tailwind CSS.
*   **Manajemen State:** Token otentikasi dan preferensi tema disimpan di `localStorage`.
*   **Fitur Dark Mode:** Implementasi toggle switch yang mengubah class `dark` pada elemen root HTML, mengubah skema warna secara global.
*   **Interaksi API:** Menggunakan `fetch` API untuk melakukan request asinkron (AJAX) ke backend tanpa reload halaman.

### 4.3 Pembahasan Fitur Utama: User Management
Halaman `DashboardUserManagement.html` merupakan salah satu fitur krusial yang telah berhasil diimplementasikan.
*   **Fungsi:** Menampilkan daftar pengguna dalam tabel yang responsif.
*   **Fitur CRUD:** Modal pop-up digunakan untuk form Tambah dan Edit user agar pengalaman pengguna lebih mulus.
*   **Perbaikan Bug:** Telah dilakukan perbaikan pada alur otentikasi untuk mencegah *redirect loop* dan memastikan token dikirim dengan benar pada setiap request.

---

## BAB 5: PENUTUP

### 5.1 Kesimpulan
Berdasarkan hasil pengembangan dan pengujian, dapat disimpulkan bahwa:
1.  Sistem Informasi **PresmasEsgul** berhasil dibangun dengan fitur utama manajemen prestasi dan manajemen pengguna.
2.  Implementasi **REST API** dan **Token-based Authentication** memberikan keamanan dan performa yang baik pada sistem.
3.  Antarmuka pengguna yang dibangun dengan **Tailwind CSS** berhasil menyajikan tampilan yang modern, responsif, dan mendukung fitur **Dark Mode** yang berfungsi dengan baik.

### 5.2 Saran
Untuk pengembangan selanjutnya, disarankan untuk:
1.  Menambahkan fitur pelaporan (export data ke PDF/Excel).
2.  Mengembangkan fitur notifikasi real-time.
3.  Melengkapi modul Prestasi dan Publikasi dengan fitur upload bukti dokumen/sertifikat.
