# Arquitectura del Sistema — Modelo-Vista-Controlador (MVC)

## 1. Principios de Diseño
El proyecto **Exploradores de la Fauna Potosina** está diseñado sobre arquitectura MVC en **PHP Nativo**, cumpliendo con los estándares de limpieza, seguridad y mantenibilidad requeridos:

- **Sin frameworks externos pesados:** Código entendible, ligero y fácil de auditar académicamente.
- **Separación de responsabilidades:**
  - **Modelos (`app/models/` y `core/Model.php`):** Encargados de la lógica de datos y consultas preparadas con PDO.
  - **Vistas (`app/views/`):** Plantillas en HTML5 y PHP divididas entre el portal del alumno y el panel de administración.
  - **Controladores (`app/controllers/` y `core/Controller.php`):** Coordinan las solicitudes del cliente, orquestan los modelos y entregan las vistas o respuestas JSON.
  - **Enrutador Front-Controller (`core/Router.php` y `public/index.php`):** Captura todas las solicitudes y las redirige hacia su controlador correspondiente de forma transparente.
- **Sesiones diferenciadas:**
  - Alumnos: Almacenamiento local mediante `sessionStorage` en el navegador del cliente. **Cero persistencia de datos privados de niños en el servidor**.
  - Administrador: Sesiones seguras de PHP protegidas por cookies `HttpOnly`, `SameSite=Lax`, regeneración de ID contra fijación de sesión y hash Bcrypt.

---

## 2. Mapa de Directorios del Proyecto

```
fauna_potosina/
│
├── app/                              # Lógica de la aplicación
│   ├── controllers/                  # Controladores
│   │   ├── HomeController.php        # Controlador de bienvenida y rutas principales
│   │   ├── RegionController.php      # Exploración de regiones
│   │   ├── AnimalController.php      # Catálogo, fichas y filtros
│   │   ├── DesafioController.php     # Retos y juegos educativos
│   │   └── admin/                    # Controladores del panel protegido
│   │       ├── AuthController.php    # Login y logout seguro
│   │       ├── DashboardController.php # Resumen estadístico
│   │       ├── AdminAnimalController.php
│   │       ├── AdminRegionController.php
│   │       ├── AdminCategoriaController.php
│   │       ├── AdminHabitatController.php
│   │       ├── AdminFotografiaController.php
│   │       └── AdminPreguntaController.php
│   │
│   ├── models/                       # Modelos de datos (Heredan de core/Model)
│   │   ├── Animal.php                # Consultas de especies y relaciones N:M
│   │   ├── Region.php                # Regiones de SLP
│   │   ├── Categoria.php             # Categorías zoológicas
│   │   ├── Habitat.php               # Ecosistemas
│   │   ├── Fotografia.php            # Galería de fotos y licencias
│   │   ├── Pregunta.php              # Banco de preguntas y opciones
│   │   └── Administrador.php         # Verificación y credenciales
│   │
│   ├── views/                        # Vistas HTML5 / PHP
│   │   ├── layouts/                  # Plantillas maestras (header, footer, nav)
│   │   │   ├── alumno.php
│   │   │   └── admin.php
│   │   ├── alumno/                   # Pantallas para los estudiantes
│   │   │   ├── bienvenida.php        # Ingreso de nombre (sessionStorage)
│   │   │   ├── index.php             # Menú principal de exploración
│   │   │   ├── regiones/             # Vista de las 4 regiones
│   │   │   ├── animales/             # Catálogo y fichas informativas
│   │   │   └── desafios/             # 5 modalidades de juegos
│   │   └── admin/                    # Vistas del panel administrativo
│   │       ├── login.php             # Formulario de acceso seguro
│   │       ├── dashboard.php         # Métricas del sistema
│   │       ├── animales/             # CRUD de fauna
│   │       ├── regiones/             # Edición de regiones
│   │       ├── categorias/           # CRUD categorías
│   │       ├── habitats/             # CRUD hábitats
│   │       ├── fotografias/          # Carga de fotos reales
│   │       └── preguntas/            # CRUD de reactivos
│   │
│   └── helpers/                      # Clases de utilidades
│       ├── SecurityHelper.php        # XSS (e()), CSRF (tokens), Bcrypt
│       └── SessionHelper.php         # Sesión admin, mensajes flash
│
├── config/                           # Parámetros del entorno
│   ├── config.php                    # Constantes globales, rutas y BD
│   └── Database.php                  # Conexión Singleton con PDO y fallback de puertos
│
├── core/                             # Núcleo del framework MVC nativo
│   ├── Router.php                    # Enrutamiento semántico
│   ├── Controller.php                # Renderizado de vistas y respuestas JSON
│   └── Model.php                     # Operaciones CRUD seguras con PDO
│
├── database/                         # Scripts de base de datos
│   └── fauna_potosina.sql            # Script DDL y DML listo para importar
│
├── docs/                             # Documentación técnica
│   ├── diccionario_datos.md          # Especificación de tablas y columnas
│   ├── arquitectura_mvc.md           # Este documento
│   └── test_models.php               # Script de prueba de modelos
│
├── public/                           # Directorio público web (Webroot)
│   ├── css/                          # Hojas de estilo
│   ├── js/                           # Scripts de interactividad y sessionStorage
│   ├── img/                          # Imágenes estáticas
│   │   ├── ui/                       # Iconos y logotipos
│   │   ├── regiones/                 # Fotos de las 4 regiones
│   │   └── animales/                 # Fotos reales de fauna
│   ├── uploads/                      # Fotografías subidas por el administrador
│   │   └── fotografias/
│   ├── .htaccess                     # Reescritura hacia index.php
│   └── index.php                     # Front controller
│
├── test_conexion.php                 # Diagnóstico de base de datos (CLI y Navegador)
├── .htaccess                         # Reenvío de raíz a public/
├── index.php                         # Reenvío de raíz
└── README.md                         # Guía de instalación y uso
```

---

## 3. Flujo del Ciclo de Vida de una Solicitud (Request Lifecycle)

```mermaid
sequenceDiagram
    autonumber
    actor Alumno as Alumno / Administrador
    participant Apache as Servidor Apache (.htaccess)
    participant Front as public/index.php
    participant Router as core/Router
    participant Ctrl as app/controllers/*
    participant Model as app/models/*
    participant DB as MySQL (fauna_potosina)
    participant View as app/views/*

    Alumno->>Apache: Petición HTTP (ej: /regiones o /animal/1)
    Apache->>Front: Reenvía a public/index.php
    Front->>Router: Router::dispatch()
    Router->>Ctrl: Instancia Controlador y ejecuta Acción
    Ctrl->>Model: Solicita datos del catálogo / regiones
    Model->>DB: Consulta preparada PDO (SELECT ... JOIN ...)
    DB-->>Model: Retorna registros (array asociativo UTF-8)
    Model-->>Ctrl: Entrega entidad(es)
    Ctrl->>View: Controller::render('vista', $data)
    View-->>Alumno: Retorna HTML5 renderizado con diseño educativo
```

---

## 4. Medidas de Seguridad Implementadas

1. **Inyecciones SQL:** Prevenidas al 100% mediante consultas preparadas PDO con vinculación de parámetros tipados (`prepare` y `execute`) y `PDO::ATTR_EMULATE_PREPARES => false`.
2. **Cross-Site Scripting (XSS):** Todos los valores emitidos en vistas pasan por `SecurityHelper::e()` que aplica `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
3. **Cross-Site Request Forgery (CSRF):** Los formularios administrativos integran tokens criptográficos generados con `bin2hex(random_bytes(32))` y validados con `hash_equals()`.
4. **Almacenamiento de Contraseñas:** Se utiliza `password_hash($pass, PASSWORD_BCRYPT)` con costo estándar. No se guardan contraseñas en texto claro.
5. **Fijación de Sesión:** Cada autenticación exitosa invoca `session_regenerate_id(true)`.
6. **Protección de Archivos Sensibles:** Las carpetas del núcleo, configuración y base de datos se encuentran fuera del acceso web directo o protegidas por `.htaccess`.
