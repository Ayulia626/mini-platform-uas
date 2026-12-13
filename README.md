# Mini Platform Catatan (UAS)

Aplikasi web PHP dengan database PostgreSQL yang dijalankan menggunakan container Docker dan terhubung ke database PostgreSQL di **Neon**.

## Akses Publik & Database
- **Link Tunnel Sementara:** `https://seminar-interesting-overcome-excessive.trycloudflare.com` (aktif selama container Docker dan proses `cloudflared` berjalan)
- **Database:** PostgreSQL di Neon (`neondb`), inisialisasi tabel dan data awal menggunakan file `scripts/init-db.sql

## Fitur Utama
- Halaman utama aplikasi catatan (`index.html`)
- Halaman tampilan data catatan yang terhubung ke database PostgreSQL (`tampilan.php`)
- Konfigurasi fleksibel melalui environment variables saat menjalankan container

## Cara Menjalankan (Docker + Neon)

1. **Build image Docker** di folder proyek:
   ~~~powershell
   docker build -t mini-platform-uas:latest .
   ~~~

2. **Jalankan container** dengan environment variables Neon (ganti `PASSWORD_NEON_KAMU` dengan password database Neon):
   ~~~powershell
   docker rm -f mini-platform-app 2>$null; docker run -d --name mini-platform-app -p 8080:80 -e PORT="80" -e DB_HOST="ep-rough-shadow-bi9o7a0e-pooler.c-5.ap-southeast-1.aws.neon.tech" -e DB_PORT="5432" -e DB_NAME="neondb" -e DB_USER="neondb_owner" -e DB_PASSWORD="PASSWORD_NEON_KAMU" -e DB_SSLMODE="require" mini-platform-uas:latest
   ~~~

3. **Cek status & buka di browser:**
   - Cek status container: `docker ps`
   - Halaman utama: `http://localhost:8080`
   - Halaman data database: `http://localhost:8080/tampilan.php`

## Ekspos Publik Sementara (Cloudflare Tunnel)
Jika ingin membuka aplikasi dari perangkat lain saat container lokal menyala:
~~~powershell
.\cloudflared.exe tunnel --url http://localhost:8080
~~~
Salin URL `https://....trycloudflare.com` yang muncul di terminal, lalu perbarui kolom **Website** pada bagian **About** di repositori GitHub jika link-nya berubah.
