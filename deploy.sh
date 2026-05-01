#!/bin/bash
set -e

# Asegurar que la app vuelva a subir incluso si el script falla
trap 'php artisan up' ERR

echo "🚀 Iniciando despliegue..."

# Entrar en modo mantenimiento
php artisan down || true

# Actualizar código (solo si es un repositorio Git)
if [ -d .git ]; then
    echo "📦 Actualizando código desde Git..."
    git pull origin main
else
    echo "⚠️  Aviso: No se detectó un repositorio Git, saltando git pull."
fi

# Instalar dependencias de PHP
composer install --no-dev --optimize-autoloader

# Ejecutar migraciones
php artisan migrate --force

# Limpiar y regenerar caché
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Instalar dependencias de JS y compilar
npm install
npm run build

# Salir del modo mantenimiento
php artisan up

echo "✅ ¡Despliegue completado con éxito!"
