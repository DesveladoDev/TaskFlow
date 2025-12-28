# TaskFlow - API RESTful de Gestión de Tareas

TaskFlow es una API RESTful en PHP para la gestión de tareas colaborativas, siguiendo buenas prácticas (SOLID, MVC, testing, Docker, seguridad y Swagger).

---

## 🧰 Requisitos

- PHP 8.5+
- Composer
- Docker & Docker Compose
- MySQL 8.0

---

## 📦 Estructura del proyecto
TaskFlow/
├── public/
│ └── index.php
├── src/
│ ├── Controllers/
│ ├── Models/
│ ├── Services/
│ ├── Router.php
│ ├── Database.php
│ ├── Migrations/
│ └── Seeders/
├── tests/
├── vendor/
├── .env
├── composer.json
├── docker-compose.yml
└── README.md


---

## ⚙️ Variables de entorno (.env)

```dotenv
DB_HOST=db
DB_NAME=taskflow
DB_USER=root
DB_PASSWORD=rootpassword
DB_PORT=3306

APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost:8000

🐳 Docker
1️⃣ Levantar contenedores
docker compose up --build -d


app → PHP + Apache

db → MySQL

2️⃣ Detener contenedores
docker compose down

💾 Migraciones y Seeders
Ejecutar migraciones
docker compose exec app php src/Migrations/20251228_init.php


🔧 Tests con PHPUnit

Dentro del contenedor app:

docker compose exec app ./vendor/bin/phpunit


Asegúrate de tener phpunit.xml en la raíz del proyecto.

Verifica que todos los tests pasen correctamente.

📜 Swagger UI

Coloca Swagger UI en public/swagger-ui/.

Abrir en el navegador desde tu Mac:

http://localhost:8000/swagger-ui/index.html


Aquí puedes ver y probar todos los endpoints de TaskFlow con token.

🚀 Endpoints principales
Auth

Registro: POST /register

{
  "name": "Alberto",
  "email": "alberto@test.com",
  "password": "123456"
}


Login: POST /login

{
  "email": "alberto@test.com",
  "password": "123456"
}


Logout: POST /logout (requiere token en header Authorization: Bearer <token>)

Tasks (requieren token)

Listar tareas: GET /tasks

Ver tarea específica: GET /tasks/{id}

Crear tarea: POST /tasks

{
  "title": "Aprender PHP",
  "description": "OOP y PHPUnit",
  "status": "pending",
  "due_date": "2025-12-31T23:59:59"
}


Actualizar tarea: PUT /tasks/{id}

Eliminar tarea: DELETE /tasks/{id}

🔑 Notas importantes

Todos los endpoints de Tasks requieren Authorization token.

Base de datos y credenciales configurables desde .env.

Migraciones y seeders permiten inicializar y popular la base de datos.

Swagger UI facilita probar la API sin herramientas externas.

👨‍💻 Comandos rápidos dentro del contenedor app
# Migraciones
php src/Migrations/20251228_init.php

# Tests
./vendor/bin/phpunit

# Levantar servidor PHP manualmente (opcional)
php -S 0.0.0.0:80 -t public


Con esto tu proyecto TaskFlow queda listo para desarrollo, pruebas y entrega con Docker, Swagger, migraciones y PHPUnit.


---

### 2️⃣ Guardar y salir

En `nano`:

1. Presiona `Ctrl + O` → Enter  
2. Presiona `Ctrl + X` para salir  

---

Ahora tendrás tu **README.md** listo para subir a GitHub o entregar.  

Si quieres, puedo hacer una **versión más bonita y visual**, con emojis, tips para el examen y