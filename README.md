# Registro de Retrospectivas Ágiles

Proyecto fullstack dividido en:
- `backend/` Slim Framework 4 + PHP 8 + MySQL + MVC.
- `frontend/` HTML5 + CSS3 + JS moderno + Bootstrap 5 + SweetAlert2.

## Puesta en marcha rápida
### Base de datos
Importar:
- `backend/database/schema.sql`
- `backend/database/seed.sql` (opcional)

### Backend
```bash
cd backend
composer install
cp .env.example .env
composer start
```

### Frontend
Servir la carpeta `frontend/` desde XAMPP/Laragon o Live Server y abrir `index.html`.
