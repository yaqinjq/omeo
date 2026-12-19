#!/bin/bash
# Deploy script untuk server produksi (aaPanel).
# Jalankan dari terminal aaPanel: bash deploy.sh
#
# Kalau ada error "local changes would be overwritten by merge", itu artinya
# ada file yang di-edit manual langsung di server tanpa lewat git. STOP,
# jangan dipaksa - cek dulu file mana yang dimaksud sebelum lanjut.

set -e

cd "$(dirname "$0")"
PHP="/www/server/php/84/bin/php"

echo "=== Cek status git (harus bersih sebelum pull) ==="
git status --short

echo ""
echo "=== Pull dari GitHub ==="
git pull origin main

echo ""
echo "=== Regenerate autoloader (composer.json pakai optimize-autoloader, jadi class PHP baru tidak otomatis kedetect tanpa ini) ==="
# PHP sistem default di server ini masih 8.1 (project butuh >=8.4), jadi
# composer HARUS dijalankan lewat binary PHP 8.4 secara eksplisit, bukan
# `composer` polos. JANGAN pakai --no-dev - project ini butuh dev deps
# (mis. laravel/breeze) tetap ter-autoload walau di production, kalau
# di-exclude semua command artisan langsung error "class not found".
COMPOSER_ALLOW_SUPERUSER=1 "$PHP" "$(command -v composer)" dump-autoload --optimize

echo ""
echo "=== Jalankan migration ==="
"$PHP" artisan migrate --force

echo ""
echo "=== Build asset frontend (Tailwind/Vite) ==="
# Class Tailwind baru di Blade hanya masuk CSS setelah vite build.
# Kalau npm tidak ada di server, deploy tetap lanjut dengan peringatan
# (tampilan lama tetap jalan, class baru mungkin belum ter-style).
if command -v npm >/dev/null 2>&1 && [ -f package.json ]; then
    if [ ! -d node_modules ]; then
        npm install --no-audit --no-fund
    fi
    if npm run build; then
        echo "Asset ter-build."
    else
        echo "PERINGATAN: npm run build gagal — deploy lanjut, cek tampilan setelahnya."
    fi
else
    echo "PERINGATAN: npm tidak ditemukan — build asset dilewati."
fi

echo ""
echo "=== Bersihkan cache ==="
"$PHP" artisan route:clear
"$PHP" artisan view:clear
"$PHP" artisan config:clear

echo ""
echo "=== Compile ulang semua view sekaligus ==="
# Kalau cuma view:clear tanpa ini, view baru akan di-compile on-demand oleh
# request pertama yang masuk setelah deploy - kalau ada beberapa request
# masuk bersamaan, mereka bisa rebutan menulis file compile yang sama dan
# menghasilkan file corrupt/terpotong (root cause error "unexpected end of
# file" di halaman Settings > Notifikasi, 12 Agustus 2026). Dengan
# view:cache, semua view di-compile sekali oleh proses ini sebelum ada
# trafik nyata, jadi tidak ada race.
"$PHP" artisan view:cache

echo ""
echo "=== Selesai! Deploy sukses. ==="
