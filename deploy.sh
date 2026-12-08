#!/bin/bash

set -e

PROJECT_DIR="/var/www/html"

echo "================================="
echo " INICIANDO DESPLIEGUE"
echo "================================="

cd $PROJECT_DIR

echo "[1/8] Verificando repositorio..."
git fetch origin
git reset --hard origin/main

echo "[2/8] Actualizando código..."
git pull origin main

echo "[3/8] Resguardando .env..."
cp .env .env.backup.$(date +%Y%m%d_%H%M%S)

echo "[4/8] Instalando dependencias PHP..."
composer install --no-dev --optimize-autoloader

echo "[5/8] Instalando dependencias Node..."
npm install

echo "[6/8] Compilando assets..."
npm run build

echo "[7/8] Ejecutando migraciones..."
php artisan migrate --force

echo "[8/8] Limpiando cachés..."
php artisan optimize:clear
php artisan optimize

echo "Asignando permisos..."
chown -R apache:apache storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

echo "Reiniciando Apache..."
systemctl restart httpd

echo "================================="
echo " DESPLIEGUE FINALIZADO"
echo "================================="