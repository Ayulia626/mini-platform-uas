#!/bin/sh
BACKUP_DIR="/archive"
DATE=$(date +"%Y%m%d_%H%M%S")
FILE_NAME="backup_$DATE.sql"
echo ">>> $(date) — Memulai pencadangan..."
# Baca kata sandi dari file rahasia
PGPASSWORD=$(cat /run/secrets/db_password)
export PGPASSWORD
# Jalankan cadangan
pg_dump -h db -U app_user app_db > "$BACKUP_DIR/$FILE_NAME"
if [ $? -eq 0 ]; then
    gzip "$BACKUP_DIR/$FILE_NAME"
    echo "✅ Berhasil: $FILE_NAME.gz"
    find "$BACKUP_DIR" -name "backup_*.sql.gz" -mtime +7 -delete
    echo "🧹 Membersihkan cadangan lama selesai"
else
    echo "❌ Gagal membuat cadangan!"
    exit 1
fi
echo ">>> Selesai"
# Tambahkan tugas jadwal cron
echo '0 2 * * * sh /backup.sh >> /archive/backup.log 2>&1' > /var/spool/cron/crontabs/root
crond -f -l 2