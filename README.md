# 🐾 Exploradores de la Fauna Potosina

> **Aplicación Web Educativa e Interactiva sobre la Fauna del Estado de San Luis Potosí, México**  
> Dirigida a alumnos de nivel primaria y desarrollada con **PHP Nativo**, **MySQL (InnoDB, utf8mb4)**, **JavaScript**, **HTML5**, **CSS3**, **Bootstrap 5**, **Fetch API (AJAX)** y arquitectura **Modelo-Vista-Controlador (MVC)** para ejecutarse localmente en **XAMPP**.

---

## 📋 Características Principales del Sistema

### A. Aplicación Educativa para Alumnos (Acceso Libre y Privacidad Escolar)
- **Pantalla de Bienvenida:** Solicita únicamente el nombre del alumno (validado entre 2 y 40 caracteres) sin pedir correo, contraseña, escuela ni datos personales.
- **Almacenamiento Temporal (`sessionStorage`):** Conserva temporalmente en la pestaña actual el nombre del alumno, sus puntos acumulados, su historial de partidas y los animales explorados. **No guarda datos de niños en MySQL.**
- **Botón "Terminar aventura":** Borra de inmediato todos los datos temporales de `sessionStorage` y regresa a la pantalla de bienvenida.
- **Explorar Regiones:** Recorrido por las **4 regiones tradicionales de San Luis Potosí** (**Altiplano**, **Centro**, **Media** y **Huasteca**) mostrando exclusivamente los animales asociados a cada una.
- **Catálogo y Fichas Educativas:** Buscador por nombre, filtros por categoría (**Mamíferos**, **Aves**, **Reptiles**, **Anfibios**, **Peces**, **Insectos y otros invertebrados**) y fichas completas con lenguaje claro para niños (*¿Cómo soy?*, *¿Qué como?*, *¿Dónde vivo?*, *¿Sabías que...?*, *¿Cómo puedes cuidarme?*, estado de conservación NOM-059, fuente verificada y créditos fotográficos).
- **Apartado "Jugar y aprender" (5 Modalidades):**
  1. **Juego 1. Adivina el animal** (fotografía + 4 opciones de nombre).
  2. **Juego 2. ¿Qué come?** (identificación de dieta y alimentos).
  3. **Juego 3. Encuentra su hábitat** (identificación del ecosistema potosino).
  4. **Juego 4. Relaciona las parejas** (mediante clics, toques en pantalla táctil o arrastrar y soltar; cada pareja cuenta como 1 reactivo).
  5. **Juego 5. Desafío final** (combina preguntas aleatorias de las modalidades).
- **Niveles y Modos:** Niveles **Explorador** (1º–3º primaria) y **Experto** (4º–6º primaria); **Modo rápido (10 reactivos)** y **Modo completo (20 reactivos)**.
- **Puntuación, Reintentos y Estrellas:**
  - Acierto en el primer intento: **+10 puntos**.
  - Error: **0 puntos**, muestra una explicación educativa amigable y permite volver a intentar.
  - Acierto después de un error: permite avanzar y aprender, pero **no otorga puntos** (0 puntos).
  - Estrellas al finalizar: **1 estrella** (0–49%), **2 estrellas** (50–79%), **3 estrellas** (80–100%).

### B. Panel de Administrador (Protegido por Inicio de Sesión)
Incluye menú lateral con las 9 secciones requeridas:
- **A. Resumen general:** Estadísticas de animales únicos, especies por región, fotografías, categorías, hábitats y preguntas por nivel/estado.
- **B. Administración de animales:** Registrar, consultar, buscar, filtrar, editar, activar/desactivar y eliminar con confirmación, asociando múltiples regiones y hábitats.
- **C. Administración de regiones:** Modificar descripción, características geográficas, clima, color e imagen de las 4 regiones base.
- **D. Administración de categorías:** Agregar, editar, activar/desactivar y eliminar categorías.
- **E. Administración de hábitats:** Agregar, editar, activar/desactivar y eliminar hábitats.
- **F. Administración de fotografías:** Carga segura de imágenes (JPG, PNG, WebP hasta 5 MB, validación de MIME real con `finfo` y `getimagesize()`, nombres únicos aleatorios, bloqueo de ejecución de scripts en `uploads/`), autor, fuente y licencia.
- **G. Administración de preguntas:** Crear, editar, activar/desactivar y eliminar preguntas de opción múltiple o parejas de relación.
- **H. Configuración del administrador:** Cambio seguro de contraseña con `password_verify()` y `password_hash()`.
- **I. Cerrar sesión:** Finaliza la sesión regenerando el identificador.

---

## 🛠️ Guía Paso a Paso de Instalación y Uso en XAMPP (Sección 25)

### 1. Cómo instalar y abrir XAMPP
1. Descarga e instala **XAMPP para Windows** (con PHP 8.0 o superior) desde `https://www.apachefriends.org/es/`.
2. Abre el **XAMPP Control Panel**.
3. Haz clic en el botón **Start** junto a **Apache** y en **Start** junto a **MySQL** hasta que ambos aparezcan resaltados en verde.

### 2. Dónde colocar el proyecto en `htdocs`
Coloca la carpeta `fauna_potosina` dentro del directorio `C:\xampp\htdocs\`, de modo que la ruta quede así:
```text
C:\xampp\htdocs\fauna_potosina\
```
*(En este equipo ya se encuentra creado el enlace directo en `C:\xampp\htdocs\fauna_potosina` apuntando a `C:\Users\maxxf\.gemini\antigravity\scratch\fauna_potosina`).*

### 3. Cómo crear o importar la base de datos con phpMyAdmin
1. Con Apache y MySQL encendidos en XAMPP, abre tu navegador web e ingresa a:
   `http://localhost/phpmyadmin`
2. Haz clic en la pestaña superior **"Importar"** (*Import*).
3. Haz clic en **"Seleccionar archivo"** (*Choose File*) y selecciona el archivo ubicado en:
   `C:\xampp\htdocs\fauna_potosina\database\fauna_potosina.sql`
4. Asegúrate de que el conjunto de caracteres del archivo sea **utf-8** y haz clic en el botón **"Importar"** / **"Continuar"** al final de la página.
5. El script creará automáticamente la base de datos **`fauna_potosina`**, sus **11 tablas relacionales**, las **4 regiones**, las **6 categorías**, los **6 hábitats**, las **30 especies potosinas verificadas** y las **40 preguntas iniciales con 168 opciones**.

### 4. Cómo configurar la conexión MySQL
Los parámetros de conexión se encuentran en [`config/config.php`](config/config.php):
- `DB_HOST`: `127.0.0.1`
- `DB_PORT`: `3307` (la clase [`config/Database.php`](config/Database.php) intenta automáticamente el puerto `3307` y como respaldo el puerto estándar `3306` de XAMPP).
- `DB_NAME`: `fauna_potosina`
- `DB_USER`: `root`
- `DB_PASS`: `''` *(vacía por defecto en XAMPP)*

Para comprobar el diagnóstico de conexión en cualquier momento, abre:
`http://localhost/fauna_potosina/test_conexion.php`

### 5. Cómo crear o actualizar de forma segura el administrador inicial
El archivo `database/fauna_potosina.sql` crea la cuenta administrativa inicial utilizando un hash Bcrypt generado con `password_hash()`.
- **Usuario inicial:** `admin`
- **Contraseña inicial temporal:** `AdminFauna2026!`
- **Recomendación de seguridad:** Al ingresar por primera vez al panel administrativo, dirígete a la sección **H. Configuración** (`/admin/configuracion`) y cambia la contraseña por una clave personal segura. Si en algún momento deseas generar un nuevo hash desde PHP CLI, puedes ejecutar:
  ```powershell
  C:\xampp\php\php.exe -r "echo password_hash('TuNuevaClaveSegura!', PASSWORD_BCRYPT);"
  ```

### 6. Cómo entrar a la aplicación educativa (Portal del Alumno)
1. Abre tu navegador y entra a:
   **`http://localhost/fauna_potosina/`**
2. Escribe tu nombre en la pantalla de bienvenida y presiona **"¡Comenzar aventura!"**.
3. Recorre libremente **Explorar regiones**, **Catálogo**, **Jugar y aprender** y **Mis resultados**.

### 7. Cómo acceder al panel administrativo
1. Ingresa en tu navegador a:
   **`http://localhost/fauna_potosina/admin`** (o `http://localhost/fauna_potosina/admin/login`).
2. Introduce tu usuario (`admin`) y tu contraseña.

### 8. Cómo registrar nuevos animales y fotografías
1. Dentro del panel administrativo, haz clic en **B. Animales** en el menú lateral y luego en **"Registrar Nuevo Animal"**.
2. Completa los campos obligatorios de la ficha educativa, marca la región o regiones de San Luis Potosí donde habita, selecciona sus hábitats y sube su fotografía principal (en formato JPG, PNG o WebP menor a 5 MB) indicando el crédito del autor y la licencia.
3. Si deseas agregar más fotografías a la galería de un animal existente, entra a **F. Fotografías** (`/admin/fotografias`), elige la especie, selecciona el archivo de imagen, escribe el autor, la fuente y la licencia, y haz clic en **"Subir y Asociar Fotografía"**.

---

## 📚 Documentación Adicional en `docs/`
- [`docs/arquitectura_mvc.md`](docs/arquitectura_mvc.md): Explicación de la arquitectura MVC y ciclo de vida de las solicitudes.
- [`docs/diccionario_datos.md`](docs/diccionario_datos.md): Diccionario de datos completo y diagrama Entidad-Relación de las 11 tablas.
- [`docs/reporte_especies_y_fuentes.md`](docs/reporte_especies_y_fuentes.md): Reporte de las 30 especies verificadas, fuentes oficiales y lista de pendientes.
- [`docs/reporte_pruebas.md`](docs/reporte_pruebas.md): Registro de pruebas ejecutadas y resultados obtenidos.
