#!/bin/bash
set -e

echo "Setting up Library API..."

# Create .env
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Start containers
docker-compose down -v 2>/dev/null || true
docker-compose up -d --build

# Wait for MySQL
echo "Waiting for MySQL..."
sleep 15

# Setup Laravel
docker-compose exec -T app composer install
docker-compose exec -T app php artisan key:generate --force
docker-compose exec -T app php artisan migrate:fresh --seed --force
docker-compose exec -T app php artisan l5-swagger:generate

echo ""
echo "Done! API: http://localhost:8000/api/v1"
echo "Swagger: http://localhost:8000/api/documentation"
echo ""
