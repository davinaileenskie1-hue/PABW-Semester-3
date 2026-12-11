#!/usr/bin/env bash
# Mengosongkan data uji SiPustaka agar collection Postman bisa dijalankan ulang dari awal.
# Pemakaian: bash postman/reset-db.sh   (XAMPP MySQL harus berjalan, database sipustaka_nest sudah ada)
set -euo pipefail
MYSQL="${MYSQL:-/d/xampp/mysql/bin/mysql.exe}"
"$MYSQL" -uroot sipustaka_nest -e "DELETE FROM loans; DELETE FROM books; DELETE FROM users;"
echo "Tabel users, books, dan loans di sipustaka_nest sudah dikosongkan."
