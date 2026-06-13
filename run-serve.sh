#!/bin/bash
echo "🌸 Memulai server development RuangKita2 (MySQL)..."
mkdir -p .php.d
echo "extension=pdo_mysql" > .php.d/pdo_mysql.ini
export PHP_INI_SCAN_DIR=":/home/ale/College/PEMWEB2/ruangkita2/.php.d"
php artisan serve --port=8000
