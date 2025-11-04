
# 🧪 Sistema de Reservas - Prueba Técnica

## 🚀 Setup

```bash
# 1. Instalar dependencias
composer install
npm install

# 2. Configurar entorno
cp .env.example .env
php artisan key:generate

# 3. Configurar .env
DB_DATABASE=coworking_reservas

# 4. Crear BD
CREATE DATABASE coworking_reservas;

# 5. Migrar
php artisan migrate

# 6. Iniciar servidor
php artisan serve
npm run dev