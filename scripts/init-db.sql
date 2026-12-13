-- ==========================================
-- Inisialisasi Tabel Database
-- Dijalankan OTOMATIS saat pertama kali DB dibuat
-- ==========================================
CREATE TABLE IF NOT EXISTS catatan (
    id SERIAL PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    isi TEXT,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Contoh data awal
INSERT INTO catatan (judul, isi) VALUES
('Selamat Datang!', 'Selamat menggunakan Mini Platform Catatan. Semoga proyek ini bermanfaat!'),
('Siap Dipindahkan ke Cloud', 'Struktur proyek sudah siap untuk di-deploy ke server cloud kapan pun dibutuhkan.');