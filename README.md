# Sistema de Gestión de Torneos

Aplicación web en Laravel 11 con autenticación (Breeze) y base de datos MySQL para gestionar torneos deportivos y equipos inscritos (relación 1:N).

## Video Demostración
* **Enlace al video:** [Ver video demostración aquí](https://drive.google.com/file/d/1QIhWSORhvU9v7hF4Q-6JRJj84FonxzG_/view?usp=sharing)

## Documentación
* **Informe de evidencias:** [Ver informe-evidencias.pdf](./sistema-torneos.pdf)

## Credenciales de Acceso (Seeders)
* **Correo:** `admin@torneos.com`
* **Contraseña:** `12345678`

## Instalación Rápida
1. Clonar el repositorio e instalar dependencias: `composer install`
2. Configurar `.env` con la base de datos MySQL `sistema-torneos`
3. Ejecutar migraciones y seeders: `php artisan migrate --seed`
