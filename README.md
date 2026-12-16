# Proyecto CodeIgniter 4 (`proyecto-1915598`)

* **Alumno:** Alejandro (NRE: `1915598`)
* **Módulo y curso:** DWES · 2026-2027

## Requisitos
* PHP 8.4 con extensiones `intl`, `mbstring`, `mysqli`, `dom` y `libxml`
* Composer 2 y servidor web local (Herd / Lerd)

## Instalación desde cero
1. Clonar el repositorio:
   `git clone https://github.com/MrNegAura220/proyecto-1915598.git`
2. Entrar en la carpeta del proyecto e instalar dependencias:
   `cd proyecto-1915598`
   `composer install`
3. Copiar la plantilla de configuración de entorno:
   `Copy-Item env .env` (Windows) o `cp env .env` (macOS / Linux)
4. Editar `.env` y configurar `CI_ENVIRONMENT = development`, `app.baseURL`, `app.defaultLocale = es`, `proyecto.curso = '2026-2027'` y los datos de conexión a MySQL.
5. Servir el proyecto desde `public/` con Herd/Lerd o ejecutar `php spark serve`.