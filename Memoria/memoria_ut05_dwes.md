# Memoria de Prácticas · UT5 · Desarrollo Web en Entorno Servidor (DWES)

| Campo | Valor |
| :--- | :--- |
| **Alumno** | Alejandro Rodríguez Bernal |
| **NRE** | `1915598` |
| **Grupo / Curso** | 2DAW · Año académico 2026-2027 |
| **Módulo** | Desarrollo Web en Entorno Servidor (DWES) |
| **Unidad de Trabajo** | UT5 · Patrón MVC y Frameworks Servidor |
| **Fecha de recopilación** | 17 de diciembre de 2026 |
| **Proyecto local** | `proyecto-1915598` (`https://proyecto-1915598.test`) |
| **Entorno comprobado** | Windows (PowerShell) + Herd · Nginx + PHP-FPM · PHP `8.4.25` · Composer `2.10.2` · CodeIgniter `4.7.7` · `13.1.2-MariaDB` (`127.0.0.1:3306`) |
| **Base de datos** | `proyecto_1915598` |
| **Repositorio GitHub** | <https://github.com/MrNegAura220/Proyecto-1915598> |
| **Commit Paso 8 (phpMyAdmin)** | <https://github.com/MrNegAura220/Proyecto-1915598/commit/dd539ae1329c3cfe81bd4c77f3302b097355e326> |

---

## Índice

- [Práctica 1 · UT5 · P01 · Tu proyecto CodeIgniter 4: instalación, configuración y rutas](#práctica-1--ut5--p01--tu-proyecto-codeigniter-4-instalación-configuración-y-rutas)
  - [Parte 1 · Frameworks del servidor (Apartado 6)](#parte-1--frameworks-del-servidor-apartado-6)
  - [Parte 2 · Instalación (Apartado 7)](#parte-2--instalación-apartado-7)
  - [Parte 3 · Estructura del proyecto (Apartado 8)](#parte-3--estructura-del-proyecto-apartado-8)
  - [Parte 4 · Configuración (Apartado 9)](#parte-4--configuración-apartado-9)
  - [Parte 5 · Spark, Git y depuración (Apartado 10)](#parte-5--spark-git-y-depuración-apartado-10)
  - [Parte 6 · Rutas HTTP (Apartado 11)](#parte-6--rutas-http-apartado-11)
- [Práctica 2 · UT5 · Guía · Instalar phpMyAdmin en tu equipo](#práctica-2--ut5--guía--instalar-phpmyadmin-en-tu-equipo)
  - [Objetivos y requisitos](#objetivos-y-requisitos)
  - [Pasos 1–4 · Preparación, instalación y `config.inc.php`](#pasos-14--preparación-instalación-y-configincphp)
  - [Paso 5 · Primer acceso como `root` y recorrido de la petición](#paso-5--primer-acceso-como-root-y-recorrido-de-la-petición)
  - [Paso 6 · Cómo te autentica phpMyAdmin](#paso-6--cómo-te-autentica-phpmyadmin)
  - [Paso 7 · Un usuario propio con privilegios mínimos (`dwes`)](#paso-7--un-usuario-propio-con-privilegios-mínimos-dwes)
  - [Paso 8 · Tu `proyecto-1915598` con el usuario `dwes`](#paso-8--tu-proyecto-1915598-con-el-usuario-dwes)
  - [Paso 9 · Otras herramientas](#paso-9--otras-herramientas)
  - [Solución rápida de fallos comunes](#solución-rápida-de-fallos-comunes)
  - [Entregables, rúbrica y pendientes antes de cerrar](#entregables-rúbrica-y-pendientes-antes-de-cerrar)
- [Anexo · Inventario de capturas incluidas en `Capturas/`](#anexo--inventario-de-capturas-incluidas-en-capturas)

> **Nota sobre rutas de imágenes:** Todos los enlaces de este documento usan rutas relativas a `./Capturas/...` para que las imágenes se visualicen directamente al abrir `memoria_ut05_dwes.md` dentro de la carpeta `Memoria/` (VS Code, Obsidian, GitHub, Typora, etc.).

---

# Práctica 1 · UT5 · P01 · Tu proyecto CodeIgniter 4: instalación, configuración y rutas

**Resumen:** Instalación con Composer, estructura MVC, configuración por entornos (`.env` e idioma), depuración con Spark y Debug Toolbar, y enrutamiento HTTP completo.  
**Capturas incluidas:** `C01` – `C20` (23 imágenes en `./Capturas/P01_Capturas_Ordenadas/`).

## Parte 1 · Frameworks del servidor (Apartado 6)

### 1.1. Inversión de control (IoC) en `https://proyecto-1915598.test/info`

En programación tradicional sin framework, nuestro propio script PHP controla el flujo y llama manualmente a funciones o librerías externas. Con la inversión de control ocurre al revés: cuando el navegador solicita `https://proyecto-1915598.test/info`, el servidor web entrega la petición a `public/index.php` y es el núcleo de CodeIgniter 4 quien toma el mando, lee las rutas definidas en `app/Config/Routes.php` y llama automáticamente a nuestro método `Info::index()` para devolver la respuesta.

### 1.2. Framework equivalente en otro lenguaje distinto de PHP

En el ecosistema de Python, el framework equivalente a CodeIgniter 4 en el lado del servidor es **Django** (siguiendo el patrón arquitectónico MTV/MVC). Su sistema de plantillas integrado (Django Template Language o Jinja2) cumple la misma función que el motor de vistas y layouts (`view()`) de CodeIgniter 4 para separar la lógica de negocio de la presentación HTML.

### 1.3. Ventaja e inconveniente que notaré en `proyecto-1915598`

- **Ventaja:** La estructura organizada por carpetas (MVC), el enrutado limpio y las herramientas integradas (Spark, validación y barra de depuración) evitan repetir código y protegen los ficheros internos frente al acceso directo desde el navegador.
- **Inconveniente:** Exige respetar una curva de aprendizaje inicial y seguir las convenciones del framework (espacios de nombres, clases de configuración y gestión de dependencias con Composer), lo que añade más complejidad inicial que un fichero PHP suelto.

---

## Parte 2 · Instalación (Apartado 7)

### Paso 2.1 · Comprobar los requisitos

**Captura C01 · Comprobación de PHP 8.4.25, Composer 2.10.2 y extensiones requeridas**

![C01 · Comprobación de requisitos](./Capturas/P01_Capturas_Ordenadas/C01_requisitos.png)

**Justificación.** He comprobado en PowerShell que disponemos de PHP `8.4.25`, Composer `2.10.2` y las extensiones requeridas (`dom`, `intl`, `libxml`, `mbstring` y `mysqlnd`). CodeIgniter necesita `intl` para internacionalización y formateo de fechas o monedas según el idioma, `mbstring` para manipular cadenas de texto UTF-8 multibyte sin corromper tildes ni caracteres especiales, y `mysqlnd` como controlador nativo de PHP para comunicarse eficientemente con MariaDB/MySQL.

### Paso 2.2 · Crear el proyecto

**Captura C02 · Creación del proyecto con `composer create-project codeigniter4/appstarter`**

![C02 · Crear proyecto con Composer](./Capturas/P01_Capturas_Ordenadas/C02_crear_proyecto.png)

**Justificación.** El App Starter es la plantilla oficial mínima de CodeIgniter 4 que crea la estructura base de carpetas lista para desarrollar. El código del núcleo del framework queda descargado dentro de `vendor/codeigniter4/framework`; no conviene bajarlo en un `.zip` manual porque Composer gestiona las dependencias, genera el autoloader PSR-4 y permite actualizar versiones de forma segura.

### Paso 2.3 · Servir el proyecto

**Captura C03 · Pantalla de bienvenida de CodeIgniter 4.7.7 en `https://proyecto-1915598.test`**

![C03 · Pantalla de bienvenida](./Capturas/P01_Capturas_Ordenadas/C03_servir_proyecto.png)

**Justificación.** Al ubicar la carpeta `proyecto-1915598` dentro del directorio de sitios de Herd, el servidor web local (Nginx + PHP-FPM) crea automáticamente el dominio virtual `https://proyecto-1915598.test` apuntando directamente a la subcarpeta `public/`, mostrando la pantalla de bienvenida de CodeIgniter `4.7.7`.

### Paso 2.4 · La raíz web es `public/`

**Captura C04 · Error 404 al intentar acceder directamente a `composer.json`**

![C04 · Error 404 en composer.json](./Capturas/P01_Capturas_Ordenadas/C04_raiz_public.png)

**Justificación.** No se muestra el contenido de `composer.json` porque la raíz pública del servidor apunta a `public/`, de modo que Nginx pasa la petición al controlador frontal de CodeIgniter y este devuelve un `404` al no existir ninguna ruta definida para esa URL. Si la raíz web fuera la carpeta principal del proyecto, cualquier visitante podría descargar directamente el `.env` con nuestras contraseñas de base de datos o leer el código fuente.

### Paso 2.5 · Primer commit

**Captura C05 · Inicialización del repositorio Git y comprobación con `git status`**

![C05 · Primer commit y git status](./Capturas/P01_Capturas_Ordenadas/C05_primer_commit.png)

**Justificación.** En la salida de `git status` comprobamos que la carpeta `vendor/` no aparece para ser rastreada gracias a la regla `/vendor/` incluida en el fichero `.gitignore`. No se sube al repositorio porque ocupa decenas de megabytes con código de terceros que cualquier desarrollador puede reconstruir exactamente igual ejecutando `composer install` a partir de `composer.json` y `composer.lock`.

---

## Parte 3 · Estructura del proyecto (Apartado 8)

### Paso 3.1 · El proyecto en el editor

**Captura C06 · Estructura raíz de `proyecto-1915598` abierta en Visual Studio Code**

![C06 · Estructura en VS Code](./Capturas/P01_Capturas_Ordenadas/C06_estructura_vscode.png)

**Justificación.** Abrimos en Visual Studio Code la carpeta raíz `proyecto-1915598` (y no solo `app/` o `public/`) para tener acceso completo tanto al código de la aplicación como a los ficheros de entorno (`.env`), configuración de Composer, scripts de consola (`spark`) y control de versiones Git.

### Paso 3.2 · ¿Lo toco o no lo toco?

| Elemento | Qué contiene | ¿Lo editas? | ¿Va a Git? |
| :--- | :--- | :---: | :---: |
| `app/Controllers/` | Clases controladoras que reciben las peticiones HTTP y devuelven respuestas. | Sí | Sí |
| `app/Config/` | Clases de configuración de la aplicación (rutas, filtros, app, base de datos). | Sí | Sí |
| `public/index.php` | Controlador frontal único que arranca el framework en cada petición web. | No | Sí |
| `writable/logs/` | Ficheros diarios de registro de errores y eventos generados en ejecución. | No | No |
| `vendor/` | Código del núcleo de CodeIgniter 4 y paquetes instalados por Composer. | No | No |
| `spark` | Script ejecutable de consola (CLI) para tareas de desarrollo y generación. | No | Sí |

**Justificación (`public/index.php` y `writable/logs/`).** `public/index.php` es el punto de entrada estándar del framework que inicializa las rutas de sistema y lanza CodeIgniter; no debe editarse salvo cambios avanzados de infraestructura, pero sí va a Git porque forma parte del proyecto. En cambio, `writable/logs/` almacena registros dinámicos generados automáticamente durante la ejecución en cada máquina, por lo que nunca se edita a mano ni se sube al repositorio.

---

## Parte 4 · Configuración (Apartado 9)

### Paso 4.1 · El fichero `.env`

**Captura C07 · Configuración del fichero `.env` y estado limpio en Git**

![C07 · Fichero .env](./Capturas/P01_Capturas_Ordenadas/C07_fichero_env.png)

**Justificación.** Los parámetros como `app.baseURL`, el entorno o las credenciales de MariaDB se definen en `.env` y no directamente en `app/Config/App.php` porque dependen de cada máquina y contienen datos sensibles que nunca deben viajar a GitHub (como confirma `git status` limpio). CodeIgniter sigue la regla `clase_en_minúsculas.propiedad = valor`, de forma que `app.baseURL` sobrescribe automáticamente la propiedad `$baseURL` de `Config\App`.

### Paso 4.2 · Entornos (`production` vs `development`)

**Captura C08a · Comportamiento ante un error en entorno `production` («Whoops!»)**

![C08a · Error en production](./Capturas/P01_Capturas_Ordenadas/C08a_entorno_production.png)

**Justificación.** Con `CI_ENVIRONMENT = production`, CodeIgniter oculta cualquier detalle técnico del fallo y muestra una pantalla genérica («Whoops!»).

**Captura C08b · Comportamiento ante el mismo error en entorno `development`**

![C08b · Error en development](./Capturas/P01_Capturas_Ordenadas/C08b_entorno_development.png)

**Justificación.** Al cambiar a `CI_ENVIRONMENT = development` y recargar, el framework muestra el tipo de excepción, el archivo y la línea exacta del error junto con la traza.

**Captura C08c · Registro del error en `writable/logs/log-2026-12-14.log`**

![C08c · Log de error](./Capturas/P01_Capturas_Ordenadas/C08c_log_error.png)

**Justificación.** En producción no se muestra el error en pantalla para evitar que un atacante descubra rutas internas, estructura de carpetas o código fuente; por seguridad, `production` es el valor por defecto si falta el fichero `.env`. Si un usuario reporta un fallo en el servidor real, revisaría los ficheros diarios de registro guardados en `writable/logs/`.

### Paso 4.5 · Comprobar la configuración propia e idioma español

**Captura C09 · Salida de `/info` con `Config\Proyecto` e idioma español activo**

![C09 · Página /info](./Capturas/P01_Capturas_Ordenadas/C09_pagina_info.png)

**Justificación.** El nombre, NRE y módulo proceden de nuestra clase `app/Config/Proyecto.php`, mientras que el entorno y la zona horaria vienen del `.env`. El curso aparece como `2026-2027` (y no `2026-27`) porque la línea `proyecto.curso` en `.env` sobrescribe el valor por defecto de la clase. Al quitar temporalmente `app.defaultLocale = es` del `.env`, CodeIgniter vuelve al inglés por defecto y el mensaje de validación cambia a `«The nombre field is required.»`.

---

## Parte 5 · Spark, Git y depuración (Apartado 10)

### Paso 5.1 · La consola Spark

**Captura C10 · Listado de comandos disponibles en `php spark list`**

![C10 · php spark list](./Capturas/P01_Capturas_Ordenadas/C10_spark_list.png)

**Justificación.** Spark debe ejecutarse siempre desde la carpeta raíz del proyecto (`proyecto-1915598`) porque es donde reside el ejecutable `spark` desde el cual localiza `app/` y `vendor/`. Al consultar `php spark help make:controller` comprobamos que la opción `--restful` (o `-r`) genera un controlador preparado con los métodos estándar para un servicio REST.

### Paso 5.3 · Prueba de clonado

**Captura C11 · Arranque del repositorio clonado en `http://localhost:8081/info`**

![C11 · Prueba de clonado](./Capturas/P01_Capturas_Ordenadas/C11_prueba_clonado.png)

**Justificación.** Nada más clonar el repositorio en otra carpeta faltaban el directorio `vendor/` (con el núcleo del framework y las traducciones) y el fichero `.env`, ya que ambos están excluidos en `.gitignore`. Se soluciona siguiendo el `README.md`: ejecutando `composer install` para descargar las dependencias y copiando `env` a `.env`.

### Paso 5.4 · La barra de depuración

**Captura C12 · Barra de depuración (Debug Toolbar) mostrando la pestaña `Routes`**

![C12 · Debug Toolbar](./Capturas/P01_Capturas_Ordenadas/C12_debug_toolbar_routes.png)

**Justificación.** En la pestaña `Routes` observamos que la petición ha sido atendida por la ruta `info` mediante el controlador `\App\Controllers\Info::index`. La pestaña `Vars` resulta mucho más práctica que `var_dump($_SESSION)` porque muestra variables de sesión, `GET`, `POST` y cabeceras de forma estructurada sin romper ni ensuciar el HTML. En producción la barra no aparece porque `CI_ENVIRONMENT = production` la desactiva para no exponer información interna.

### Paso 5.5 · Volcados y registro

**Captura C13 · Volcado interactivo de `Config\Proyecto` mediante `d()`**

![C13 · Volcado con d()](./Capturas/P01_Capturas_Ordenadas/C13_volcado_d.png)

**Justificación.** La función `d(config('Proyecto'))` imprime un volcado interactivo en la parte superior y permite que la página continúe ejecutándose, mientras que `dd()` (*dump and die*) detiene el script inmediatamente tras mostrar los datos.

**Captura C14 · Fichero de registro `writable/logs/log-2026-12-16.log` abierto en VS Code**

![C14 · log-2026-12-16.log](./Capturas/P01_Capturas_Ordenadas/C14_log_2026-12-16.jpg)

**Justificación.** Usaría `log_message()` en lugar de `d()` o `dd()` siempre que necesite dejar constancia persistente de eventos o errores en disco sin interrumpir la ejecución ni mostrar información técnica en pantalla al usuario, especialmente en entornos de producción. En la parte superior de `log-2026-12-16.log` se observan las entradas `WARNING ([DEPRECATED])` registradas automáticamente al pasar los métodos HTTP `"get"` y `"post"` en minúsculas en `match()` dentro de `app/Config/Routes.php` (línea 19). Para registrar y visualizar mensajes de nivel `info` generados con `log_message('info', ...)`, debe asegurarse que el umbral (`$threshold`) configurado en `app/Config/Logger.php` incluya dicho nivel.

---

## Parte 6 · Rutas HTTP (Apartado 11)

### Paso 6.2 · El fichero `Routes.php`

**Captura C15 · Tabla completa de rutas registradas mediante `php spark routes`**

![C15 · php spark routes](./Capturas/P01_Capturas_Ordenadas/C15_spark_routes.png)

**Justificación.** La salida de `php spark routes` confirma que CodeIgniter ha registrado correctamente todas las rutas de `Laboratorio` por método HTTP, comodines (`:num`, `:segment`, `:alpha`, `:any`), nombres de ruta (`lab.index`, `lab.nuevo`, `lab.ficha`), el grupo `admin`, la redirección `pruebas` y el controlador `404` personalizado.

### Paso 6.3 · Batería de pruebas

| # | Petición | Resultado esperado | Resultado obtenido |
| :-: | :--- | :--- | :--- |
| 1 | `GET /laboratorio` | Ejecuta `Laboratorio::index()` | `Laboratorio::index()` |
| 2 | `GET /laboratorio/nuevo` | Ejecuta `Laboratorio::nuevo()` | `Laboratorio::nuevo()` |
| 3 | `GET /laboratorio/15` | Ejecuta `Laboratorio::ficha(15)` | `Laboratorio::ficha(15)` |
| 4 | `GET /laboratorio/quince` | Error 404 personalizado | `404 · Página no encontrada (Alejandro Rodriguez Bernal)` |
| 5 | `GET /laboratorio/autor/perez-galdos` | Ejecuta `Laboratorio::autor(perez-galdos)` | `Laboratorio::autor(perez-galdos)` |
| 6 | `GET /laboratorio/autor/galdos/obra/3` | Ejecuta `Laboratorio::obra(galdos, 3)` | `Laboratorio::obra(galdos, 3)` |
| 7 | `GET /laboratorio/idioma/es` | Ejecuta `Laboratorio::idioma(es)` | `Laboratorio::idioma(es)` |
| 8 | `GET /laboratorio/idioma/es2` | Error 404 personalizado | `404 · Página no encontrada (Alejandro Rodriguez Bernal)` |
| 9 | `GET /laboratorio/docs/ut05/rutas/comodines` | Ejecuta `Laboratorio::documento(...)` | `Laboratorio::documento(ut05/rutas/comodines)` |
| 10 | `GET /admin/usuarios` | Ejecuta `Admin\Usuarios::index()` | `Admin\Usuarios::index()` |
| 11 | `GET /pruebas` | Redirección 302 a `/laboratorio` | Redirige (`302`) a `/laboratorio` → `Laboratorio::index()` |
| 12 | `POST /laboratorio` (`titulo=Marianela`) | `200 OK` y muestra `Marianela` | `HTTP/1.1 200 OK · Laboratorio::guardar() · titulo = Marianela` |
| 13 | `POST /laboratorio/contacto` | `200 OK` y método `POST` | `HTTP/1.1 200 OK · Laboratorio::contacto() · Método: POST` |
| 14 | `POST /laboratorio/15` | Error 404 / método no permitido | `HTTP/1.1 404 Not Found` (página 404 personalizada) |

**Captura C16 · Página 404 personalizada al solicitar `/laboratorio/quince`**

![C16 · Página 404 personalizada](./Capturas/P01_Capturas_Ordenadas/C16_pagina_404.png)

**Justificación.** Al pedir `/laboratorio/quince` (prueba 4) o `/laboratorio/idioma/es2` (prueba 8), la URL no encaja con los comodines `(:num)` ni `(:alpha)`, por lo que CodeIgniter ejecuta nuestro cierre `set404Override` con el nombre leído de `Config\Proyecto`.

**Captura C17a · Comprobación por consola con `curl.exe` (Prueba 12 · `POST /laboratorio`)**

![C17a · curl POST guardar](./Capturas/P01_Capturas_Ordenadas/C17a_curl_post_guardar.png)

**Captura C17b · Comprobación por consola con `curl.exe` (Prueba 14 · `POST /laboratorio/15`)**

![C17b · curl POST 404](./Capturas/P01_Capturas_Ordenadas/C17b_curl_post_404.png)

**Justificación.**
- **Fallos en pruebas 4, 8 y 14:** La prueba 4 falla porque «quince» no es numérico (`:num`); la 8 porque «es2» contiene un dígito y no cumple (`:alpha`); y la 14 porque la ruta `laboratorio/(:num)` solo admite peticiones `GET` y rechaza `POST`.
- **Redirección en prueba 11:** Devuelve el código `302` (*Found* / redirección temporal). Mientras que `301` indica un traslado permanente que los navegadores cachean, `302` es temporal y resulta más adecuado para un alias de pruebas como `/pruebas`.
- **Uso de POST en prueba 12:** Las acciones que crean o modifican datos deben ir por `POST` porque `GET` está diseñado para consultas seguras e idempotentes y nunca debe alterar el estado del servidor al abrir un enlace.

### Paso 6.4 · El orden importa

**Captura C18 · Efecto de colocar `laboratorio/(:segment)` antes que `laboratorio/nuevo`**

![C18 · Orden de rutas](./Capturas/P01_Capturas_Ordenadas/C18_orden_rutas.png)

**Justificación.** Al cambiar el comodín a `(:segment)` y colocar esa ruta encima de `laboratorio/nuevo`, CodeIgniter evalúa las reglas de arriba abajo y captura la palabra «nuevo» como si fuera el identificador de una ficha (ejecutando `Laboratorio::ficha(nuevo)`). Existen dos soluciones: definir siempre las rutas literales fijas antes que las rutas dinámicas con comodines, o restringir el comodín a `(:num)`.

### Paso 6.5 · Rutas con nombre

**Captura C19 · Actualización automática de URLs generadas mediante `url_to()`**

![C19 · Rutas con nombre](./Capturas/P01_Capturas_Ordenadas/C19_rutas_con_nombre.png)

**Justificación.** Al cambiar la URL de la ficha a `laboratorio/ficha/(:num)` en `Routes.php` sin modificar el controlador, el enlace generado con `url_to('lab.ficha', 7)` se actualiza automáticamente a `/laboratorio/ficha/7`. Las rutas con nombre desacoplan las URLs públicas del código interno; si los enlaces se hubieran escrito a mano, habría que buscarlos y corregirlos uno por uno en todo el proyecto.

### Paso 6.6 · Enrutado automático y cierre en Git

**Justificación sobre `$autoRoute` en `app/Config/Routing.php`.** La propiedad `$autoRoute` viene establecida a `false` por defecto. Si se activara a `true`, cualquier usuario podría invocar directamente desde la barra de direcciones métodos públicos del controlador `Laboratorio` (por ejemplo `/laboratorio/guardar` mediante `GET`) saltándose las restricciones de método HTTP y las reglas definidas en `Routes.php`.

**Captura C20 · Historial completo de commits sincronizado en GitHub (`git log --oneline`)**

![C20 · Historial git log](./Capturas/P01_Capturas_Ordenadas/C20_git_log.png)

**Justificación.** El historial obtenido con `git log --oneline` demuestra la evolución incremental del proyecto en la rama `main` sincronizada con GitHub (`MrNegAura220/Proyecto-1915598`), registrando un commit descriptivo tras cada bloque completado de la práctica sin incluir ficheros sensibles ni dependencias.

---

# Práctica 2 · UT5 · Guía · Instalar phpMyAdmin en tu equipo

**Enlace oficial de la guía:** <https://joaquinalbares.github.io/DWES/ut05-mvc-frameworks/practicas/ut05-guia-phpmyadmin/>  
**RA/CE:** RA1 – CE c), g) · RA4 – CE d), f) · RA5 – CE e) · RA6 – CE a), b), c)  
**Apartados de los apuntes:** 9.1 (configuración con `.env`) y 14.1 (conectar con la base de datos)  
**Instrumento de evaluación:** ejercicios de clase (y libreta en las tareas 📓)  
**Capturas incluidas:** `./Capturas/Guia_phpMyAdmin/` (2 imágenes).

## Objetivos y requisitos

- Instalar **phpMyAdmin** como un sitio más del servidor local (`http://phpmyadmin.test`) y entender que es una aplicación PHP que se conecta a MySQL/MariaDB.
- Configurar una aplicación de terceros mediante `config.inc.php`.
- Distinguir la conexión por **socket de Unix** frente a **TCP** y elegir el `host` adecuado según el entorno (`127.0.0.1` en Herd; `lerd-mysql` en Lerd).
- Analizar la autenticación de phpMyAdmin (cookies cifradas) y relacionarla con la UT4.
- Crear un usuario de MySQL/MariaDB con **privilegios mínimos** (`dwes`) y utilizarlo en `proyecto-1915598` en lugar de `root`.
- Comparar phpMyAdmin con otras herramientas de administración de bases de datos.
- **Recordatorio clave:** phpMyAdmin **no sustituye a las migraciones** (que se guardan en Git); sirve para consultar datos, probar consultas y administrar usuarios.

---

## Pasos 1–4 · Preparación, instalación y `config.inc.php`

1. **Comprobar que MySQL/MariaDB escucha en el puerto `3306`:**
   ```powershell
   # Windows (PowerShell)
   Test-NetConnection 127.0.0.1 -Port 3306
   ```
   Debe devolver `TcpTestSucceeded : True`.

2. **Comprobar las extensiones PHP necesarias** (`mysqli`, `mbstring`, `openssl` o `sodium`, `zip`):
   ```powershell
   php -m | Select-String -Pattern 'mysqli|mbstring|openssl|sodium|zip'
   ```

3. **Descargar y servir phpMyAdmin:**
   - Descarga de la versión estable `5.2.x` (`...-all-languages.zip`) desde `phpmyadmin.net/downloads`.
   - Descomprimida dentro de la carpeta de sitios de Herd (`C:\Users\tu_usuario\Herd\phpmyadmin`) en minúsculas.
   - Herd lo sirve automáticamente en `http://phpmyadmin.test` igual que cualquier proyecto PHP (Nginx pasa las peticiones a PHP-FPM).

4. **Configurar `config.inc.php`** (copiado desde `config.sample.inc.php`):
   ```php
   <?php
   declare(strict_types=1);

   $cfg['blowfish_secret'] = 'PEGA_AQUÍ_TU_CLAVE_DE_32_CARACTERES';

   $i = 0;
   $i++;
   $cfg['Servers'][$i]['auth_type'] = 'cookie';
   $cfg['Servers'][$i]['host'] = '127.0.0.1';      // Herd: 127.0.0.1 · Lerd: lerd-mysql
   $cfg['Servers'][$i]['port'] = '3306';
   $cfg['Servers'][$i]['compress'] = false;
   $cfg['Servers'][$i]['AllowNoPassword'] = false; // Solo true temporalmente si root no tiene clave

   $cfg['TempDir'] = __DIR__ . '/tmp';
   $cfg['DefaultLang'] = 'es';
   ```
   - **Clave secreta de 32 caracteres:** generada con `php -r "echo bin2hex(random_bytes(16)), PHP_EOL;"`.
   - **Por qué no usar `localhost`:** con `localhost`, la extensión `mysqli` intenta conectarse mediante un **socket de Unix** (fichero del sistema) en lugar de por red TCP (`3306`), produciendo `No such file or directory`. Con `127.0.0.1` (en Herd) o `lerd-mysql` (en Lerd, donde PHP-FPM corre dentro de un contenedor separado) se conecta por **TCP/IP**.
   - **Limpieza y seguridad:** crear `tmp/` (`New-Item -ItemType Directory tmp`) y **borrar `setup/`** (`Remove-Item -Recurse -Force setup`). phpMyAdmin solo debe usarse en local; en producción se protege con HTTPS/IP o no se instala.

---

## Paso 5 · Primer acceso como `root` y recorrido de la petición

> 📓 **Tarea de libreta** (se copia en la libreta física; no se sube a Moodle).

### Datos de la página principal de phpMyAdmin

*(Los campos entre corchetes deben comprobarse literalmente en la portada de `http://phpmyadmin.test`, en los paneles «Servidor de base de datos» y «Servidor web».)*

| Dato pedido | Valor en este entorno (Herd / Windows) |
| :--- | :--- |
| **Servidor (y cómo se conecta)** | `127.0.0.1:3306` *(comprobar texto literal: ej. `127.0.0.1 via TCP/IP`)* |
| **Tipo y versión del SGBD** | `13.1.2-MariaDB` *(comprobado en `/info/bd`; anotar cadena literal del panel)* |
| **Servidor web** | Nginx *(anotar versión literal mostrada en el panel)* |
| **Versión del cliente de base de datos** | `[copiar del panel de phpMyAdmin, ej. libmysql - mysqlnd ...]` |
| **Extensión de PHP** | `mysqli` *(anotar lista literal del panel)* |
| **Versión de PHP** | `8.4.25` |

### Diagrama del recorrido de una petición a `http://phpmyadmin.test`

*(En Herd todo el servidor se ejecuta directamente en el equipo Windows, sin contenedores; las cajas de contenedores solo aplican a Lerd.)*

```text
[ CLIENTE ]                          [ SERVIDOR (equipo local Windows · Herd) ]
┌───────────┐   HTTP GET /           ┌─────────┐         ┌─────────┐         ┌───────────────────┐
│ Navegador │ ─────────────────────► │  Nginx  │ ──────► │ PHP-FPM │ ──────► │ Código phpMyAdmin │
│           │ ◄───────────────────── │         │ ◄────── │         │ ◄────── │ (config.inc.php)  │
└───────────┘      HTML final        └─────────┘         └─────────┘         └─────────┬─────────┘
                                                                                       │ ▲
                                                                             SQL / TCP │ │ Filas /
                                                                         (127.0.0.1)   ▼ │ metadatos
                                                                             ┌───────────────────┐
                                                                             │ Extensión mysqli  │
                                                                             └─────────┬─────────┘
                                                                                       │ ▲
                                                                           puerto 3306 ▼ │
                                                                             ┌───────────────────┐
                                                                             │ Servidor MariaDB  │
                                                                             │ (13.1.2-MariaDB)  │
                                                                             └───────────────────┘
```

---

## Paso 6 · Cómo te autentica phpMyAdmin

> 📓 **Tarea de libreta** (se responde con tus palabras tras inspeccionar `F12` → Aplicación/Almacenamiento → Cookies antes y después de pulsar *Cerrar sesión*).

1. **¿Cuál de las tres cookies es el identificador de sesión de PHP? ¿Qué contienen las otras dos y por qué no puedes leer su contenido?**  
   La cookie `phpMyAdmin` es el **identificador de sesión de PHP** (renombrado en lugar del `PHPSESSID` por defecto). Las otras dos (`pmaUser-1` y `pmaAuth-1`) almacenan, para el servidor 1, el usuario y las credenciales de autenticación necesarias para conectar con MySQL/MariaDB en cada petición; no se pueden leer porque están **cifradas** para impedir que nadie inspeccione o manipule la contraseña desde el navegador. *(Añadir en la libreta una línea observando qué cambia o desaparece exactamente al pulsar «Cerrar sesión».)*

2. **¿Para qué sirve `blowfish_secret`? ¿Qué pasaría si dos alumnos usaran la misma clave y alguien copiara sus cookies?**  
   `blowfish_secret` es la clave secreta de 32 caracteres aleatorios (generada con `bin2hex(random_bytes(16))`) que usa phpMyAdmin para **cifrar y descifrar** esas cookies de autenticación en modo `cookie`. Si dos alumnos compartieran la misma clave y alguien copiara sus cookies, podrían ser válidas/descifrables entre ambas instalaciones o permitirían falsificar una cookie si se conoce la clave, comprometiendo la sesión.

3. **¿Por qué el modo `auth_type = 'config'` es peligroso aunque sea cómodo? (Relación con UT4)**  
   El modo `config` guarda el usuario y la contraseña en texto plano dentro de `config.inc.php` y permite entrar directamente sin pedir formulario de inicio de sesión. Igual que se vio en la UT4 sobre autenticación y sesiones, se elimina la verificación de identidad (no hay login/logout real) y se exponen credenciales en disco: cualquiera que acceda a la URL hereda todos los privilegios del usuario configurado.

---

## Paso 7 · Un usuario propio con privilegios mínimos (`dwes`)

> 📓 **Tareas de libreta** + **Captura obligatoria para Moodle**.

### Predicción previa (antes de ejecutar las sentencias SQL)

Con los permisos `GRANT ALL PRIVILEGES ON proyecto\_%.*` y `GRANT ALL PRIVILEGES ON ut0%.*`:

| Base de datos | Predicción | Justificación |
| :--- | :---: | :--- |
| `proyecto_1234567` | **SÍ** | Empieza exactamente por `proyecto_` y `%` admite cualquier sufijo. |
| `ut06_tienda` | **SÍ** | Empieza por `ut0` y `%` admite `6_tienda`. |
| `tienda` | **NO** | No coincide con ninguno de los dos patrones; dará error `#1044 - Access denied`. |
| `proyectoX` | **NO** | Tiene `X` en vez de guion bajo literal (`_`), y `\_` evita que `_` actúe como comodín. |

### Sentencias SQL ejecutadas como `root`

```sql
CREATE USER 'dwes'@'%' IDENTIFIED BY 'TU_CONTRASEÑA';

GRANT ALL PRIVILEGES ON `proyecto\_%`.* TO 'dwes'@'%';
GRANT ALL PRIVILEGES ON `ut0%`.*        TO 'dwes'@'%';

SHOW GRANTS FOR 'dwes'@'%';
```

Tras crear el usuario, se debe devolver `$cfg['Servers'][$i]['AllowNoPassword'] = false;` en `config.inc.php`.

### Captura del error `#1044` al intentar crear `tienda`

![Error 1044 en phpMyAdmin al intentar crear tienda](./Capturas/Guia_phpMyAdmin/error_1044_dwes_phpmyadmin.png)

> ⚠️ **Aviso importante para revisar antes de entregar:** En la captura actual `error_1044_dwes_phpmyadmin.png` aparece **`'dwes'@'localhost'`** en lugar de **`'dwes'@'%'`**. Conviene aplicar la corrección indicada en el Paso 8 (eliminar `'dwes'@'localhost'` y dejar únicamente `'dwes'@'%'`) y volver a hacer esta captura si quieres que muestre `'dwes'@'%'` en coherencia con el requisito del Paso 8.

### Respuestas de libreta (Paso 7)

1. **En `proyecto\_%`, ¿para qué sirve la barra invertida? ¿Qué permitiría si la quitaras?**  
   En SQL, el guion bajo `_` es un comodín que representa *cualquier carácter único*. La barra invertida `\` lo **escapa** para obligar a que sea un guion bajo literal. Si la quitáramos (`proyecto_%`), el patrón permitiría bases de datos como `proyectoX`, `proyecto1` o `proyectoAtest`, no solo las que empiezan por `proyecto_`.

2. **¿Por qué el usuario se crea con `@'%'` y no con `@'localhost'`? ¿Qué pondrías en producción?**  
   En MySQL/MariaDB, `'localhost'` suele restringirse al socket local o tiene prioridad exacta sobre `%` en la tabla de usuarios. En Lerd, PHP-FPM se ejecuta en un contenedor distinto al de MySQL y llega por red desde otra IP; con `'%'` se permite la conexión por TCP desde cualquier origen en local. En un servidor de **producción** nunca se usaría `'%'` abierto, sino la **IP o subred privada exacta** del servidor web (por ejemplo `'dwes'@'10.0.0.15'`), o `'localhost'` si la app y la base de datos comparten máquina.

3. **¿Qué privilegios le quitarías a `dwes` si la aplicación solo tuviera que leer datos?**  
   Quitaría todos los permisos de escritura, modificación de estructura y administración (`INSERT`, `UPDATE`, `DELETE`, `CREATE`, `ALTER`, `DROP`, `TRUNCATE`, `INDEX`, `REFERENCES`, `GRANT OPTION`…), dejando únicamente **`SELECT`**.

---

## Paso 8 · Tu `proyecto-1915598` con el usuario `dwes`

### Configuración en `.env` (no se sube a Git)

```ini
database.default.hostname = 127.0.0.1
database.default.database = proyecto_1915598
database.default.username = dwes
database.default.password = TU_CONTRASEÑA
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### Método `Info::bd()` en `app/Controllers/Info.php` y ruta

Ruta en `app/Config/Routes.php`:

```php
$routes->get('info/bd', 'Info::bd');
```

Método añadido en `app/Controllers/Info.php`:

```php
public function bd(): string
{
    $db = \Config\Database::connect();

    $usuario = $db->query('SELECT CURRENT_USER() AS usuario')->getRow()->usuario;
    $tablas  = $db->listTables();

    $lineas   = [];
    $lineas[] = 'Servidor: ' . esc($db->getPlatform()) . ' ' . esc($db->getVersion());
    $lineas[] = 'Base de datos: ' . esc($db->getDatabase());
    $lineas[] = 'Usuario conectado: ' . esc($usuario);
    $lineas[] = 'Número de tablas: ' . count($tablas);

    return implode('<br>', $lineas);
}
```

### Comprobación actual de `info/bd`

![Salida actual de info/bd mostrando dwes@localhost](./Capturas/Guia_phpMyAdmin/info_bd_dwes_localhost.png)

> ⚠️ **Pendiente de corregir (`dwes@localhost` → `dwes@%`):** La conexión funciona (`MySQLi 13.1.2-MariaDB`, `proyecto_1915598`, `Número de tablas: 0`), pero muestra `dwes@localhost` porque MariaDB prioriza la cuenta exacta `'dwes'@'localhost'` sobre `'dwes'@'%'`. Para corregirlo, entrar como `root` en phpMyAdmin y ejecutar:
> ```sql
> CREATE USER IF NOT EXISTS 'dwes'@'%' IDENTIFIED BY 'TU_CONTRASEÑA';
> ALTER USER 'dwes'@'%' IDENTIFIED BY 'TU_CONTRASEÑA';
> GRANT ALL PRIVILEGES ON `proyecto\_%`.* TO 'dwes'@'%';
> GRANT ALL PRIVILEGES ON `ut0%`.* TO 'dwes'@'%';
> DROP USER IF EXISTS 'dwes'@'localhost';
> FLUSH PRIVILEGES;
> ```
> Después recargar `https://proyecto-1915598.test/info/bd` y comprobar que sale **`dwes@%`**.

### Commit del Paso 8 en GitHub

- **Enlace al commit:** <https://github.com/MrNegAura220/Proyecto-1915598/commit/dd539ae1329c3cfe81bd4c77f3302b097355e326>
- **Mensaje esperado por la guía:** `"UT5: comprobación de la conexión con el usuario dwes"`
- **Verificación pendiente:** Comprobar manualmente en GitHub que ese commit contiene `Info::bd()`, la ruta `info/bd`, el mensaje correcto y que **no** incluye `.env`.

---

## Paso 9 · Otras herramientas

> 📓 **Tarea de libreta** (recordar probar al menos una herramienta aparte de phpMyAdmin, por ejemplo `mysql -u dwes -p -h 127.0.0.1 -P 3306` en terminal o la ventana *Database* de PhpStorm / DBeaver).

| Herramienta | Tipo | ¿Necesita servidor web? | Una ventaja | Un inconveniente |
| :--- | :--- | :---: | :--- | :--- |
| **phpMyAdmin** | Web | Sí (Nginx + PHP) | Interfaz visual completa en castellano desde cualquier navegador. | Mayor riesgo de seguridad si se expone a Internet; exige configurar PHP y `config.inc.php`. |
| **Adminer** | Web | Sí (Nginx + PHP) | Un único fichero `.php` muy ligero y compatible con varios motores. | Menos opciones gráficas y herramientas avanzadas que phpMyAdmin o un cliente de escritorio. |
| **Cliente `mysql`** | Terminal (CLI) | No | Instantáneo, incluido con MySQL/MariaDB e ideal para scripts o conexión por SSH. | Sin interfaz gráfica; requiere escribir SQL y es menos cómodo para explorar tablas grandes. |
| **Database de PhpStorm / DBeaver** | IDE / Escritorio | No | Autocompletado SQL, diagramas E-R y edición ágil sin exponer nada por web. | Consume más memoria y hay que instalarlo en cada equipo (PhpStorm requiere licencia). |

**Conclusión:** Para trabajar en local en mi proyecto usaría la ventana *Database* de PhpStorm o DBeaver (junto con phpMyAdmin para inspecciones rápidas) porque facilitan consultar y ver tablas cómodamente sin depender de un servidor web público. En un servidor de producción usaría el cliente `mysql` por terminal a través de SSH, ya que no añade código web vulnerable ni expone la base de datos a Internet.

---

## Solución rápida de fallos comunes

| Error | Causa y solución |
| :--- | :--- |
| `No such file or directory` (`HY000/2002`) | `host = 'localhost'` (intenta socket Unix). Cambiar a `127.0.0.1` (Herd) o `lerd-mysql` (Lerd). |
| `Connection refused` (`HY000/2002`) | MySQL/MariaDB parado o `127.0.0.1` usado en Lerd. Arrancar el servicio o revisar host. |
| `getaddrinfo for lerd-mysql failed` | Se copió el host de Lerd en Herd, o en Lerd se lanzó `php spark` fuera del contenedor (`lerd php spark`). |
| «El acceso sin contraseña está prohibido» | `root` sin clave con `AllowNoPassword = false`. Cambiar temporalmente a `true` y devolver a `false` tras crear `dwes`. |
| Aviso sobre `blowfish_secret` | Debe tener exactamente 32 caracteres sin espacios (`bin2hex(random_bytes(16))`). |
| «El almacenamiento de configuración… no está completamente configurado» | Tablas opcionales para funciones avanzadas; se puede ignorar en este módulo. |
| `#1044 - Access denied` | Esperado con `tienda`; si ocurre con `proyecto_1915598`, revisar el prefijo `proyecto_` y el `GRANT`. |
| `http://phpmyadmin.test` da 404 | Verificar que la carpeta se llama exactamente `phpmyadmin` dentro de la carpeta de sitios (en Lerd, `lerd sites`). |

---

## Entregables, rúbrica y pendientes antes de cerrar

### Qué entregar (Guía phpMyAdmin)

- **Moodle (`aulavirtual.murciaeduca.es`, tarea `UT5 · Guía · phpMyAdmin`):**
  - Texto en línea: `https://github.com/MrNegAura220/Proyecto-1915598/commit/dd539ae1329c3cfe81bd4c77f3302b097355e326`
  - Archivo adjunto: captura del error `#1044` del Paso 7 (`error_1044_dwes_phpmyadmin.png`).
- **Libreta física (no se sube a Moodle):** tareas 📓 de los pasos **5, 6, 7 y 9**.
- **Comprobación presencial en clase:** abrir `http://phpmyadmin.test` como `dwes`, abrir `https://proyecto-1915598.test/info/bd` (debe mostrar `dwes@%`) y explicar una respuesta de la libreta.

### Rúbrica (Total: 10 puntos)

| Criterio | RA – CE | Puntos |
| :--- | :--- | :---: |
| Instalación y servidor (pasos 1 a 3 y diagrama) | RA1 – CE c) · RA4 – CE f) | 2,0 |
| Configuración (paso 4) | RA5 – CE e) · RA6 – CE a) | 2,0 |
| Autenticación (paso 6) | RA4 – CE d) | 1,5 |
| Usuario con privilegios mínimos (paso 7) | RA6 – CE b) | 2,0 |
| Conexión desde CodeIgniter (paso 8) | RA5 – CE e) · RA6 – CE b), c) | 1,5 |
| Otras herramientas (paso 9) | RA1 – CE g) | 1,0 |

### Checklist rápida de pendientes

- [ ] Borrar `'dwes'@'localhost'` en MariaDB y dejar solo `'dwes'@'%'` para que `/info/bd` muestre `dwes@%`.
- [ ] Repetir `error_1044_dwes_phpmyadmin.png` tras ese cambio para que se vea `'dwes'@'%'` (y sustituir la imagen en `./Capturas/Guia_phpMyAdmin/` si se desea).
- [ ] Verificar en GitHub que el commit `dd539ae1329c3cfe81bd4c77f3302b097355e326` tiene el mensaje correcto, los dos `TODO` hechos y **no** incluye `.env`.
- [ ] Comprobar que en `config.inc.php` está `AllowNoPassword = false`, existe `tmp/` y se ha borrado `setup/`.
- [ ] Pasar a la libreta física los Pasos 5 (rellenando los valores literales del panel de phpMyAdmin), 6 (anotando qué cambia en cookies al cerrar sesión), 7 y 9 (probando al menos una herramienta extra).

---

# Anexo · Inventario de capturas incluidas en `Capturas/`

### `Capturas/P01_Capturas_Ordenadas/` (23 archivos · Práctica 1)

`C01_requisitos.png`, `C02_crear_proyecto.png`, `C03_servir_proyecto.png`, `C04_raiz_public.png`, `C05_primer_commit.png`, `C06_estructura_vscode.png`, `C07_fichero_env.png`, `C08a_entorno_production.png`, `C08b_entorno_development.png`, `C08c_log_error.png`, `C09_pagina_info.png`, `C10_spark_list.png`, `C11_prueba_clonado.png`, `C12_debug_toolbar_routes.png`, `C13_volcado_d.png`, `C14_log_2026-12-16.jpg`, `C15_spark_routes.png`, `C16_pagina_404.png`, `C17a_curl_post_guardar.png`, `C17b_curl_post_404.png`, `C18_orden_rutas.png`, `C19_rutas_con_nombre.png`, `C20_git_log.png`.

### `Capturas/Guia_phpMyAdmin/` (2 archivos · Práctica 2)

- `error_1044_dwes_phpmyadmin.png` — Error `#1044` al intentar crear `tienda` (actualmente con `'dwes'@'localhost'`).
- `info_bd_dwes_localhost.png` — Salida de `info/bd` mostrando `MySQLi 13.1.2-MariaDB`, `proyecto_1915598`, `dwes@localhost` y `Número de tablas: 0`.

### `Capturas/Otras_capturas_recibidas/` (11 archivos · Capturas intermedias/extra de la sesión)

Incluye capturas enviadas anteriormente en la conversación que **no** formaban parte de la colección ordenada final `C01`–`C20` ni de los entregables finales de phpMyAdmin (`captura_extra_00.png`, `captura_extra_01.png`, `captura_extra_02.png`, `captura_extra_03.png`, `captura_extra_04.png`, `captura_extra_09.png`, `captura_extra_11.png`, `captura_extra_17.png`, `captura_extra_18.png`, `captura_extra_22.png`, `captura_extra_23.png`). Se conservan aquí para que no se pierda ningún archivo recibido; conviene revisarlas y borrar esta subcarpeta si no quieres incluirlas en la entrega final.
