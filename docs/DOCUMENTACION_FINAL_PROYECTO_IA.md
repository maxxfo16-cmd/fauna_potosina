# PORTADA

**INSTITUTO / UNIVERSIDAD:** *(Espacio para nombre de la institución)*  
**CARRERA:** Ingeniería en Sistemas Computacionales / Tecnologías de la Información  
**ASIGNATURA:** Inteligencia Artificial  
**PROYECTO FINAL:** *Exploradores de la Fauna Potosina: Sistema Web Educativo Interactivo Basado en Conocimiento, Gamificación Adaptativa y Seguimiento Escolar para la Biodiversidad de San Luis Potosí*  
**INTEGRANTES DEL EQUIPO:** *(Espacio para nombres de los integrantes)*  
**DOCENTE DE LA ASIGNATURA:** *(Espacio para nombre del profesor)*  
**LUGAR Y FECHA:** San Luis Potosí, S. L. P., México — Diciembre de 2026  

---

# ÍNDICE

1. Introducción
2. Definición del Problema
3. Investigación Teórica
4. Diseño de la Solución
5. Implementación Técnica
6. Uso de Herramientas o Tecnologías
7. Análisis de Resultados
8. Innovación o Creatividad
9. Documentación del Proyecto
10. Presentación del Proyecto
11. Recomendaciones
12. Conclusiones
13. Aplicabilidad e Implementación del Proyecto
14. Referencias Bibliográficas
15. Anexos (Manual de Usuario – Manual Técnico)

---

# 1. INTRODUCCIÓN

El presente documento reúne la documentación integral del proyecto final de la materia de **Inteligencia Artificial**, titulado **Exploradores de la Fauna Potosina**, un sistema web educativo interactivo orientado a estudiantes de educación primaria (6 a 12 años) y docentes del estado de San Luis Potosí, México.

San Luis Potosí cuenta con una de las geografías ecológicas más contrastantes del país al ubicarse en la zona de transición entre los reinos biogeográficos Neártico y Neotropical, abarcando cuatro regiones tradicionales: **Altiplano**, **Centro**, **Media** y **Huasteca**. Sin embargo, los materiales digitales disponibles para el nivel primaria suelen mostrar fauna exótica de otros continentes, utilizan terminología científica poco accesible para niños y carecen de mecanismos de seguimiento escolar que permitan al profesor evaluar el aprendizaje de su grupo.

Para dar respuesta a esta problemática, se diseñó e implementó una plataforma web bajo arquitectura **Modelo-Vista-Controlador (MVC)** en PHP 8+, MySQL/MariaDB (`InnoDB`, `utf8mb4`), JavaScript ES6+ y Bootstrap 5, que integra una **Base de Conocimiento zoológica verificada** (30 especies reales de San Luis Potosí con fotografías auténticas), un **Motor de Reglas Pedagógicas y Gamificación Adaptativa** (5 modalidades de juego en niveles *Explorador* y *Experto*), un **Portal del Docente** basado en códigos de clase para supervisar en tiempo real los puntos y avances de cada estudiante, una **Evaluación Final calificada** con mínimo aprobatorio del 80%, y la emisión automatizada de un **Reconocimiento en PDF** para los alumnos acreditados.

---

# 2. DEFINICIÓN DEL PROBLEMA

### 2.1 Contextualización Geográfica y Ecológica en San Luis Potosí
De acuerdo con el *Estudio de Estado: La biodiversidad en San Luis Potosí* (CONABIO y SEGAM, 2019), la entidad alberga más de 2,100 especies de fauna distribuida en cuatro regiones tradicionales:
- **Región Altiplano:** Matorrales xerófilos, pastizales halófilos y sierras áridas (Sierra de Catorce, El Salado, Vanegas, Matehuala), hogar de especies endémicas en peligro de extinción como el perrito de la pradera mexicano (*Cynomys mexicanus*), el murciélago magueyero mayor (*Leptonycteris nivalis*) y el águila real (*Aquila chrysaetos*).
- **Región Centro:** Valles semiáridos y bosques templados de pino y encino (Sierra de San Miguelito y Sierra de Álvarez), hábitat del ajolote del Altiplano (*Ambystoma velasci*), el lagarto alicante de montaña (*Barisia ciliaris*) y el venado cola blanca (*Odocoileus virginianus*).
- **Región Media:** Manantiales termales y cuencas hidrográficas únicas como la Laguna de la Media Luna en Rioverde, hogar exclusivo en el mundo de peces microendémicos como el cachorrito de la Media Luna (*Cualac tessellatus*) y la mojarra de la Media Luna (*Herichthys bartonii*).
- **Región Huasteca:** Selvas medianas perennifolias, ríos caudalosos y cavernas kársticas (Sótano de las Golondrinas, Sierra del Abra-Tanchipa), donde habitan el jaguar (*Panthera onca*), la sardina ciega de las cavernas (*Astyanax jordani*), el loro huasteco (*Amazona viridigenalis*) y la guacamaya verde (*Ara militaris*).

Más de 180 especies presentes en el estado se encuentran catalogadas en alguna categoría de riesgo dentro de la Norma Oficial Mexicana **NOM-059-SEMARNAT-2010**.

### 2.2 Planteamiento del Problema
En la educación primaria potosina se identificaron cuatro problemáticas principales:
1. **Desconexión con la fauna local:** Los recursos educativos convencionales muestran fauna ajena al entorno del alumno (leones, jirafas, elefantes), impidiendo que los niños conozcan las especies nativas y endémicas de su estado.
2. **Lenguaje técnico inaccesible:** Las fuentes oficiales (CONABIO, NOM-059) emplean terminología especializada compleja para niños de 6 a 12 años.
3. **Mitos culturales que ponen en riesgo a especies benéficas:** Creencias erróneas sobre animales como el tlacuache, el lagarto alicante o los murciélagos provocan agresiones hacia fauna inofensiva y protegida.
4. **Falta de trazabilidad docente y evaluación:** Las plataformas infantiles aisladas no permiten al maestro organizar a su grupo mediante un código de clase, verificar qué alumnos participan ni certificar su aprovechamiento con una calificación formal.

### 2.3 Justificación, Relevancia y Aplicación
El proyecto **Exploradores de la Fauna Potosina** tiene aplicación directa en escuelas primarias (1.° a 6.° grado), salas de cómputo escolares y hogares de San Luis Potosí. Su relevancia radica en fomentar la conciencia ambiental desde la infancia y dotar al profesorado de una herramienta práctica para asignar actividades mediante códigos de clase, monitorear el avance individual de sus alumnos y acreditar el aprendizaje mediante un reconocimiento oficial en PDF al superar el Desafío Final en Nivel Experto con un mínimo del 80%.

---

# 3. INVESTIGACIÓN TEÓRICA

El proyecto se fundamenta en conceptos clave de **Inteligencia Artificial aplicada a la Educación (AIEd)**, **Sistemas Basados en el Conocimiento**, **Analítica del Aprendizaje (*Learning Analytics*)** e **Informática para la Biodiversidad**:

### 3.1 Sistemas Basados en el Conocimiento (SBC) y Redes Semánticas Taxonómicas
En Inteligencia Artificial simbólica (Russell y Norvig, 2021), un Sistema Basado en el Conocimiento separa explícitamente la **Base de Conocimiento (*Knowledge Base*)** del **Motor de Inferencia o Reglas (*Rule Engine*)**. En este sistema, la base de conocimiento modela el dominio zoológico potosino mediante una red semántica relacional: cada especie se asocia con su categoría taxonómica, tipo de alimentación, condición biológica (*Endémica, Nativa, Representativa*), distribución regional N:M y hábitats naturales. El motor de reglas consulta esta base para construir reactivos sin repetición, asociar parejas semánticas y emitir explicaciones formativas.

### 3.2 Sistemas Tutores Inteligentes (ITS) y Analítica del Aprendizaje (*Learning Analytics*)
De acuerdo con Nkambou, Bourdeau y Mizoguchi (2010) y Holmes, Bialik y Fadel (2019), un Sistema Tutor Inteligente integra cuatro módulos:
1. **Modelo del Dominio:** Base verificada con 30 especies reales de SLP, 4 regiones, 6 hábitats y 40 reactivos pedagógicos.
2. **Modelo del Estudiante:** Estado individual persistido por clase en base de datos y sincronizado en cliente (`FaunaSession`), registrando puntaje acumulado, especies consultadas, historial de partidas y mejor calificación en la evaluación final.
3. **Modelo Pedagógico (Tutor):** Reglas de estratificación cognitiva en dos niveles (**Explorador** para primaria baja y **Experto** para primaria alta) y regla de acreditación ($\ge 80\%$) en el Desafío Final Nivel Experto.
4. **Tablero de Analítica Docente:** Visualización en tiempo real de indicadores grupales e individuales (promedio de puntos, porcentaje de especies exploradas y estatus *APROBADO / NO APROBADO*).

### 3.3 Gamificación Cognitiva y Retroalimentación Formativa Inmediata
Basado en Deterding et al. (2011), Kapp (2012) y Shute (2008), el motor de evaluación aplica **andamiaje correctivo inmediato**: si el alumno se equivoca, el sistema no interrumpe el juego, sino que explica el porqué en lenguaje sencillo y permite reintentar hasta acertar, premiando con +10 puntos únicamente el acierto en el primer intento para conservar la objetividad de la calificación.

### 3.4 Ingeniería de Prompts Basada en Restricciones y APIs de Visión Taxonómica
Para la curaduría de datos se aplicó **Ingeniería de Prompts Basada en Restricciones** (White et al., 2023) con anclaje factual (*Factual Grounding*) contra fuentes oficiales (CONABIO y NOM-059-SEMARNAT-2010). Las fotografías reales se obtuvieron consultando la API de **iNaturalist / Naturalista México (CONABIO)**, plataforma que emplea modelos de **Visión por Computadora (Redes Neuronales Convolucionales)** y validación por curadores biólogos para identificar especies mediante su nombre científico binomial.

---

# 4. DISEÑO DE LA SOLUCIÓN

### 4.1 Arquitectura General del Sistema (MVC Multi-Rol)
El sistema utiliza el patrón arquitectónico **Modelo-Vista-Controlador (MVC)** con un **Controlador Frontal (*Front Controller*)** único en `public/index.php` y un enrutador de expresiones regulares (`core/Router.php`), estructurado en tres portales:
- **Portal del Alumno:** Selector de rol inicial, ingreso con Nombre(s), Apellidos y Código de Clase, exploración de las 4 regiones, catálogo con buscador y filtros, fichas educativas completas, 5 minijuegos interactivos y panel *Mis resultados* con descarga de Reconocimiento PDF.
- **Portal del Docente:** Registro e inicio de sesión independiente (`DocenteController`), generación de códigos de clase (`Clase`), tablero de progreso de alumnos en vivo y descarga de reconocimientos PDF de alumnos aprobados.
- **Panel del Administrador General:** Gestión CRUD completa del catálogo biológico (animales, regiones, categorías, hábitats, fotografías y banco de preguntas).

### 4.2 Modelo de Datos y Base de Conocimiento Relacional (3FN — 16 Tablas)
La base de datos `fauna_potosina` está normalizada en **Tercera Forma Normal (3FN)** con motor `InnoDB` e intercalación `utf8mb4_unicode_ci`, compuesta por **16 tablas**:

| # | Tabla | Propósito dentro de la Arquitectura |
| :-: | :--- | :--- |
| 1 | `administradores` | Credenciales cifradas (`Bcrypt`) del administrador general del catálogo. |
| 2 | `regiones` | Las 4 regiones geográficas de SLP (*Altiplano, Centro, Media, Huasteca*). |
| 3 | `categorias` | Grupos taxonómicos (*Mamíferos, Aves, Reptiles, Anfibios, Peces, Invertebrados*). |
| 4 | `habitats` | Ecosistemas representativos potosinos (desierto, bosque, selva, pastizal, ríos, sótanos). |
| 5 | `tipos_alimentacion` | Clasificación trófica (*Carnívoro, Herbívoro, Omnívoro, Insectívoro, Frugívoro*). |
| 6 | `animales` | 30 especies verificadas con descripción física, dieta, dato curioso, conservación y consejo de protección. |
| 7 | `animales_regiones` | Relación N:M entre especies y las 4 regiones (70 asignaciones regionales). |
| 8 | `animales_habitats` | Relación N:M entre especies y hábitats principales/secundarios. |
| 9 | `fotografias` | Galería fotográfica real verificada con créditos de autor, fuente y licencia. |
| 10 | `preguntas` | Banco de 40 reactivos clasificados por modalidad y nivel (`explorador`, `experto`). |
| 11 | `opciones_respuesta` | 168 opciones de respuesta múltiple y pares semánticos (`pareja_clave`). |
| 12 | `docentes` | Cuentas de profesores (nombre completo, correo electrónico, escuela y hash `Bcrypt`). |
| 13 | `clases` | Grupos escolares y códigos de clase únicos generados por los docentes (ej. `SLP-2025`). |
| 14 | `alumnos` | Alumnos inscritos por clase, con `puntos_totales`, `partidas_jugadas`, `animales_vistos`, `mejor_calificacion_final`, `mejor_porcentaje_final` y `aprobado_desafio_final`. |
| 15 | `progreso_partidas` | Historial de partidas jugadas, calificación base 10, porcentaje, estrellas y estatus aprobatorio. |
| 16 | `alumnos_animales_vistos` | Relación N:M que registra qué fichas de animales ha visitado cada alumno. |

### 4.3 Algoritmos y Reglas del Motor Pedagógico
1. **Selección aleatoria estratificada sin repetición:** Dado el par `(modalidad, nivel)` y la meta solicitada $N_{\text{sol}} \in \{10, 20\}$, el motor filtra reactivos activos asociados a especies activas, desagrega pares únicos en `relaciona_parejas`, aplica permutación aleatoria a reactivos y opciones, y ajusta la longitud efectiva a $N_{\text{ef}} = \min(N_{\text{sol}}, |R(M, D)|)$.
2. **Puntuación diferencial:** Acierto al primer intento ($e_i = 0$) otorga **+10 puntos**; cualquier error ($e_i \ge 1$) despliega explicación educativa y exige reintento otorgando **0 puntos**.
3. **Estrellas y Calificación Aprobatoria ($\ge 80\%$):**
   - Porcentaje al primer intento: $\eta = \text{round}((\text{Aciertos 1er intento} / N_{\text{ef}}) \times 100)$.
   - Estrellas: $0\text{–}49\% \rightarrow 1\text{ estrella}$, $50\text{–}79\% \rightarrow 2\text{ estrellas}$, $80\text{–}100\% \rightarrow 3\text{ estrellas}$.
   - Calificación base 10: $C_{10} = \text{round}(\eta / 10, 1)$.
   - En **Desafío Final (Nivel Experto)**, si $\eta \ge 80\%$ ($C_{10} \ge 8.0$) el estatus es **APROBADO** y habilita la descarga del **Reconocimiento PDF**; si $\eta < 80\%$ es **NO APROBADO**.

---

# 5. IMPLEMENTACIÓN TÉCNICA

1. **Enrutamiento y Seguridad de Directorios (`Router.php`, `.htaccess`):** Controlador frontal en `public/index.php` con rutas limpias para Alumno, Docente y Administrador, bloqueando el acceso HTTP directo a `app/`, `config/`, `core/` y `database/`.
2. **Persistencia PDO Singleton Multipuerto (`Database.php`, `Model.php`):** Conexión segura con `ATTR_EMULATE_PREPARES => false`, detección automática de puertos `3307`/`3306` y transacciones ACID (`beginTransaction`, `commit`, `rollBack`) para registrar partidas y relaciones N:M.
3. **Validaciones Estrictas de Integridad (`SecurityHelper.php`):**
   - Nombres y apellidos de alumnos y docentes validados contra dígitos (`validarNombreSinNumeros()`).
   - Correo electrónico del docente validado formalmente (`filter_var(..., FILTER_VALIDATE_EMAIL)`).
   - Contraseña segura del docente (`validarPasswordDocente()`): mínimo 8 caracteres, al menos 1 mayúscula, 1 minúscula y 1 número.
   - Protección contra XSS (`htmlspecialchars`), CSRF (`random_bytes` + `hash_equals`), fijación de sesión (`session_regenerate_id(true)`), hashing `Bcrypt` y validación binaria MIME (`finfo` + `getimagesize`).
4. **Motor Interactivo Asíncrono (`juego.php`, `DesafioController.php`, `alumno-session.js`):** Carga reactivos vía `Fetch API` (`GET /api/preguntas`), soporta clic/teclado y arrastrar/soltar (`HTML5 Drag & Drop API`) en parejas, muestra la boleta de calificación y persiste el resultado vía `POST /api/desafio/guardar`.
5. **Generador Nativo de Reconocimientos PDF (`PdfReconocimientoHelper.php`):** Construye un archivo PDF 1.4 válido en formato A4 horizontal sin librerías externas, con marco verde/dorado, datos del alumno, calificación, sello vectorial acreditado, firma del docente y folio único, descargable desde el panel del alumno y el panel del docente.

---

# 6. USO DE HERRAMIENTAS O TECNOLOGÍAS

| Categoría | Herramienta / Tecnología | Uso en el Proyecto |
| :--- | :--- | :--- |
| **Backend** | **PHP 8.2+ (POO Nativo)** | Núcleo MVC propio, controladores multi-rol, validaciones de seguridad y generación binaria de PDF. |
| **Base de Datos** | **MySQL / MariaDB 10.4 (`InnoDB`, `utf8mb4`)** | Esquema relacional en 3FN de 16 tablas con llaves foráneas e índices compuestos. |
| **Acceso a Datos** | **PDO (PHP Data Objects)** | Sentencias preparadas nativas y transacciones ACID. |
| **Frontend** | **JavaScript ES6+ (`Fetch API`, `Drag & Drop`, `sessionStorage`)** | Motor en tiempo real de los 5 minijuegos, validaciones en vivo y sincronización cliente-servidor. |
| **Interfaz UI** | **HTML5 + CSS3 + Bootstrap 5.3 + Bootstrap Icons** | Diseño responsivo infantil, tablero analítico docente y panel administrativo. |
| **IA Taxonómica y Ciencia Ciudadana** | **API iNaturalist / Naturalista México (CONABIO) y Wikimedia Commons API** | Descarga verificada por nombre científico de las 30 fotografías reales de especies, 4 regiones y 6 hábitats con licencias y autores reales. |
| **Asistencia IA** | **Agentes de Codificación IA + Ingeniería de Prompts** | Diseño incremental por etapas, curaduría biológica contrastada y verificación sintáctica automatizada. |
| **Servidor Local** | **XAMPP (Apache 2.4 + MariaDB + PHP)** | Entorno de ejecución local reproducible para escuelas y equipos de cómputo. |

---

# 7. ANÁLISIS DE RESULTADOS

Las pruebas de integración, sintaxis y funcionamiento realizadas sobre el sistema completo arrojaron los siguientes resultados verificados:

1. **Integridad del Código y Arquitectura MVC:** El análisis sintáctico automatizado (`php -l`) sobre la totalidad de los archivos PHP del proyecto (controladores, modelos, helpers, vistas y núcleo) finalizó con **0 errores de sintaxis**.
2. **Desempeño de la Base de Conocimiento (Script `docs/test_models.php`):**
   - **30 especies activas** verificadas de San Luis Potosí distribuidas en las 4 regiones (**Altiplano: 16**, **Centro: 16**, **Media: 20**, **Huasteca: 18**; **70 asignaciones regionales** en total) y 6 categorías zoológicas (**10 Mamíferos, 7 Aves, 4 Reptiles, 3 Anfibios, 3 Peces y 3 Invertebrados**).
   - **30 / 30 fotografías reales verificadas en disco**, además de **4 / 4 imágenes de regiones** y **6 / 6 imágenes de hábitats**.
   - **40 preguntas activas** (**22 nivel Explorador** y **18 nivel Experto**) con **168 opciones y pares semánticos** verificados.
3. **Pruebas Funcionales de Flujo Escolar (Alumno y Docente):**
   - Se comprobó el registro e inicio de sesión docente con validaciones de correo, nombre sin números y contraseña robusta, la generación de códigos de clase (ej. `SLP-2025`, `SLP-ZHCE`) y el ingreso de alumnos recuperando su puntaje previo al reingresar con sus mismos datos.
   - Se validó la evaluación del **Desafío Final en Nivel Experto**: puntuaciones menores al 80% (p. ej. `4.0 / 10` / `40%`) registraron estatus **`NO APROBADO (<80%)`**, mientras que al alcanzar `80%` o `100%` (`10.0 / 10`) el sistema actualizó el estatus a **`APROBADO`**, reflejándolo inmediatamente en el tablero del profesor y habilitando la descarga del **Reconocimiento PDF** en ambos paneles.
   - Se detectó y corrigió un problema visual de parpadeo en el modal de historial del docente ocasionado por un contexto de apilamiento CSS (`transform` en `.card-aventura`), moviendo los modales fuera de la tarjeta y desactivando la animación cuando un modal está abierto.

---

# 8. INNOVACIÓN O CREATIVIDAD

1. **Integración de Base de Conocimiento Regional con Códigos de Clase Escolares:** A diferencia de aplicaciones educativas genéricas o juegos aislados sin contexto geográfico, el proyecto combina contenido 100% verificado de las 4 regiones de San Luis Potosí con un sistema ligero de **aulas virtuales por código de clase**, sin requerir que los niños de primaria recuerden contraseñas complejas.
2. **Andamiaje Formativo Sin Castigo Punitivo + Calificación Objetiva:** La combinación de reintentos educativos obligatorios (que garantizan que el niño aprenda el concepto antes de avanzar) con la penalización únicamente en puntaje (+10 pts al primer intento / 0 pts tras error) permite evaluar de manera justa el dominio real del alumno.
3. **Emisión Instantánea de Reconocimientos PDF Nativos sin Dependencias Externas:** Se diseñó un generador PDF 1.4 puro en PHP (`PdfReconocimientoHelper`) capaz de producir diplomas vectoriales con sello de acreditación, folio único y firma del docente al instante en servidores locales sin internet ni librerías externas.
4. **Curaduría Visual Auténtica vía APIs de Ciencia Ciudadana:** Cada especie cuenta con fotografía real obtenida por taxonomía binomial desde Naturalista México / CONABIO con créditos explícitos de autor y licencia, promoviendo el respeto a la propiedad intelectual desde edad temprana.

---

# 9. DOCUMENTACIÓN DEL PROYECTO

El proyecto cuenta con documentación técnica y académica completa alojada en el directorio `docs/`:
- [DOCUMENTACION_FINAL_PROYECTO_IA.md](file:///C:/Users/maxxf/.gemini/antigravity/scratch/fauna_potosina/docs/DOCUMENTACION_FINAL_PROYECTO_IA.md) — Documento maestro del proyecto final.
- [arquitectura_mvc.md](file:///C:/Users/maxxf/.gemini/antigravity/scratch/fauna_potosina/docs/arquitectura_mvc.md) — Diagrama y explicación detallada de capas MVC y rutas.
- [diccionario_datos.md](file:///C:/Users/maxxf/.gemini/antigravity/scratch/fauna_potosina/docs/diccionario_datos.md) — Diccionario de datos y relaciones de la base de datos.
- [reporte_especies_y_fuentes.md](file:///C:/Users/maxxf/.gemini/antigravity/scratch/fauna_potosina/docs/reporte_especies_y_fuentes.md) — Inventario de las 30 especies verificadas y sus fuentes científicas (CONABIO, NOM-059-SEMARNAT-2010, Naturalista México).
- [reporte_pruebas.md](file:///C:/Users/maxxf/.gemini/antigravity/scratch/fauna_potosina/docs/reporte_pruebas.md) — Bitácora de pruebas de conexión, modelos, seguridad y flujo funcional.
- [README.md](file:///C:/Users/maxxf/.gemini/antigravity/scratch/fauna_potosina/README.md) — Guía rápida de instalación y arranque en XAMPP.

---

# 10. PRESENTACIÓN DEL PROYECTO

Para la demostración funcional del sistema frente a evaluadores o docentes se recomienda seguir el siguiente guion de presentación de 5 pasos:
1. **Pantalla Inicial y Selector de Rol (`/`):** Mostrar la interfaz amigable donde se elige ingresar como **Alumno(a)** o **Docente**.
2. **Flujo del Docente (`/docente/login` y `/docente/dashboard`):** Iniciar sesión como profesor (o registrar una nueva cuenta con las validaciones activas), generar un nuevo código de clase (ej. `SLP-XXXX`) y mostrar la tabla vacía esperando alumnos.
3. **Flujo del Alumno (Ingreso, Exploración y Catálogo):** Entrar como alumno usando su nombre, apellidos y el código de clase recién creado; recorrer las **4 regiones de San Luis Potosí** y abrir una ficha educativa (ej. *Cachorrito de la Media Luna* o *Jaguar*) para mostrar cómo se actualiza su progreso de especies exploradas.
4. **Demostración de los Desafíos y Evaluación Final Experto (`/desafios`):** Jugar una modalidad interactiva mostrando la retroalimentación educativa ante un error y presentar el **Desafío Final en Nivel Experto** obteniendo $\ge 80\%$ para desplegar la boleta de **APROBADO** y descargar el **Reconocimiento PDF**.
5. **Verificación en Tiempo Real en el Panel del Docente (`/docente/clase/{id}`):** Actualizar la vista del profesor para demostrar que el alumno ya aparece en la lista con sus puntos acumulados, barra de progreso, historial de partidas, calificación aprobatoria y botón para descargar su Reconocimiento PDF.

---

# 11. RECOMENDACIONES

1. **Ampliación progresiva del banco de reactivos:** Utilizar el panel administrativo (`/admin/preguntas`) para incrementar periódicamente el número de preguntas por modalidad y región, manteniendo al menos 20 reactivos distintos en nivel *Explorador* y *Experto* para el *Modo Completo*.
2. **Respaldo periódico de la base de datos y fotografías subidas:** Realizar copias de seguridad regulares de la base de datos `fauna_potosina` y de la carpeta `public/uploads/fotografias/` antes de cada ciclo escolar.
3. **Despliegue en red local escolar o servidor HTTPS:** Si la plataforma se publica en un servidor institucional fuera de `localhost`, habilitar certificado SSL (`HTTPS`) para proteger las credenciales de docentes y administradores durante el tránsito en red.
4. **Uso guiado en el aula:** Combinar el uso del catálogo de regiones con actividades de investigación escolar en equipos para fomentar la lectura de los apartados *¿Sabías que...?* y *¿Cómo puedes cuidarme?* antes de presentar el Desafío Final Experto.

---

# 12. CONCLUSIONES

El desarrollo de **Exploradores de la Fauna Potosina** demuestra que la integración de técnicas de **Inteligencia Artificial simbólica (Sistemas Basados en el Conocimiento y Reglas Pedagógicas)**, **Gamificación Formativa** y **Analítica del Aprendizaje** en una arquitectura web MVC sólida produce una herramienta educativa de alto impacto social y académico.

Se cumplió satisfactoriamente con todos los objetivos planteados: se consolidó una base de conocimiento verificada con 30 especies reales de San Luis Potosí y sus fotografías auténticas, se construyó un motor interactivo con 5 modalidades de juego y evaluación acreditable al 80%, se habilitó un portal completo para docentes con códigos de clase y seguimiento en vivo, y se automatizó la emisión de reconocimientos en PDF, todo ello respaldado por controles de seguridad y validaciones estrictas de integridad de datos.

---

# 13. APLICABILIDAD E IMPLEMENTACIÓN DEL PROYECTO

El sistema se encuentra completamente implementado, probado y listo para operar en:
- **Laboratorios de cómputo de escuelas primarias de San Luis Potosí:** Instalado en un servidor local con **XAMPP** (Apache + MariaDB + PHP 8+), donde una sola computadora puede actuar como servidor local para toda el aula a través de la red Wi-Fi/LAN escolar.
- **Uso en casa y estudio autónomo:** Los alumnos pueden repasar desde casa ingresando con el código de clase asignado por su maestro y descargar su diploma en PDF al aprobar el Desafío Final Experto.
- **Escalabilidad institucional:** Gracias a la separación entre el **Administrador General** (curaduría de fauna) y los **Docentes** (gestión de grupos y alumnos), el sistema puede ser adoptado simultáneamente por múltiples escuelas primarias de las cuatro regiones del estado sin mezclar la información de sus respectivos grupos.

---

# 14. REFERENCIAS BIBLIOGRÁFICAS

- Comisión Nacional para el Conocimiento y Uso de la Biodiversidad [CONABIO] & Secretaría de Ecología y Gestión Ambiental [SEGAM]. (2019). *La biodiversidad en San Luis Potosí. Estudio de Estado* (Vols. 1–2). CONABIO. https://www.biodiversidad.gob.mx/region/EEB/estudios/ee_slp
- Deterding, S., Dixon, D., Khaled, R., & Nacke, L. (2011). From game design elements to gamefulness: Defining "gamification". *Proceedings of the 15th International Academic MindTrek Conference: Envisioning Future Media Environments*, 9–15. https://doi.org/10.1145/2181037.2181040
- Holmes, W., Bialik, M., & Fadel, C. (2019). *Artificial Intelligence in Education: Promises and Implications for Teaching and Learning*. Center for Curriculum Redesign.
- Kapp, K. M. (2012). *The Gamification of Learning and Instruction: Game-based Methods and Strategies for Training and Education*. Pfeiffer / Wiley.
- Nkambou, R., Bourdeau, J., & Mizoguchi, R. (Eds.). (2010). *Advances in Intelligent Tutoring Systems* (Vol. 308). Springer Science & Business Media. https://doi.org/10.1007/978-3-642-14363-2
- Russell, S., & Norvig, P. (2021). *Artificial Intelligence: A Modern Approach* (4th ed.). Pearson.
- Secretaría de Medio Ambiente y Recursos Naturales [SEMARNAT]. (2010). *Norma Oficial Mexicana NOM-059-SEMARNAT-2010, Protección ambiental-Especies nativas de México de flora y fauna silvestres-Categorías de riesgo y especificaciones para su inclusión, exclusión o cambio-Lista de especies en riesgo*. Diario Oficial de la Federación.
- Shute, V. J. (2008). Focus on formative feedback. *Review of Educational Research*, 78(1), 153–189. https://doi.org/10.3102/0034654307313795
- White, J., Fu, Q., Hays, S., Sandborn, M., Olea, C., Gilbert, H., Elnashar, A., Spencer-Smith, J., & Schmidt, D. C. (2023). A prompt pattern catalog to enhance prompt engineering with ChatGPT. *arXiv preprint arXiv:2302.11382*.

---

# 15. ANEXOS (MANUAL DE USUARIO – MANUAL TÉCNICO)

## Anexo A: Manual de Usuario

### A.1 Acceso al Sistema
1. Inicia **Apache** y **MySQL** en el Panel de Control de XAMPP.
2. Abre tu navegador e ingresa a: `http://localhost/fauna_potosina/public/`

### A.2 Guía para el Alumno
1. **Ingresar a la clase:** En la pantalla inicial, selecciona **"Ingresar como Alumno(a)"**, escribe tu **Nombre(s)** y **Apellidos** (solo letras, sin números) y el **Código de Clase** proporcionado por tu profesor (por ejemplo, `SLP-2025`). Si ya habías entrado antes con los mismos datos en esa clase, recuperarás tus puntos automáticamente.
2. **Explorar regiones y catálogo:** Usa los botones **Explorar regiones** (*Altiplano, Centro, Media, Huasteca*) o **Catálogo** para buscar animales y abrir sus fichas educativas. Cada ficha visitada suma a tu progreso de exploración.
3. **Jugar y aprender:** Entra a **Jugar y aprender**, selecciona nivel (**Explorador** o **Experto**), duración (**10** o **20** reactivos) y cualquiera de los 5 juegos. Si fallas una pregunta, lee la explicación y vuelve a intentar; si aciertas al primer intento ganas **+10 puntos**.
4. **Aprobar Desafío Final Experto y descargar Reconocimiento PDF:** Elige **Juego 5: Desafío final** en **Nivel Experto**. Si obtienes **80% o más (`8.0 / 10`)**, aparecerá tu estatus **APROBADO** y el botón **"Descargar Reconocimiento en PDF"** tanto en la pantalla final del juego como en el apartado **Mis resultados**.

### A.3 Guía para el Docente
1. **Registro o inicio de sesión:** En la pantalla inicial selecciona **"Ingresar como Docente"** o entra a `http://localhost/fauna_potosina/public/docente/login`.
   - Cuenta de demostración: Usuario `docente` / Contraseña `DocenteSLP2025!`.
   - Para crear cuenta nueva, ingresa nombre completo (sin números), un correo electrónico válido y una contraseña de mínimo 8 caracteres con mayúscula, minúscula y número.
2. **Crear códigos de clase:** En tu panel, llena el formulario *"Generar Nuevo Código de Clase"* con el nombre de la materia, grado/grupo y código (automático o personalizado) y compártelo con tus alumnos.
3. **Supervisar alumnos y descargar diplomas:** Haz clic en **"Ver alumnos y su progreso"** en cualquiera de tus clases para ver puntos acumulados, especies exploradas, partidas jugadas (con el botón **Ver partidas**), calificación del Desafío Final Experto y el botón **"Reconocimiento PDF"** en los alumnos aprobados.

### A.4 Guía rápida para el Administrador General
- Ingresa a `http://localhost/fauna_potosina/public/admin/login` (Usuario: `admin` / Contraseña inicial: `AdminFaunaSLP2025!`). Desde ahí podrás administrar especies, regiones, categorías, hábitats, fotografías y el banco de preguntas.

---

## Anexo B: Manual Técnico

### B.1 Requisitos del Entorno de Ejecución
- **Servidor Web:** Apache 2.4+ con módulo `mod_rewrite` habilitado.
- **Intérprete:** PHP 8.0+ (extensiones requeridas: `pdo_mysql`, `mbstring`, `fileinfo`, `gd`, `zip`).
- **Base de Datos:** MySQL 5.7+ o MariaDB 10.4+ (soporte `InnoDB` y `utf8mb4`).

### B.2 Estructura de Directorios del Proyecto (`fauna_potosina/`)
- `config/` — `config.php` (rutas y constantes) y `Database.php` (conexión PDO Singleton multipuerto `3307`/`3306`).
- `core/` — `Router.php` (enrutador dinámico), `Controller.php` y `Model.php` (consultas preparadas y transacciones).
- `app/helpers/` — `SecurityHelper.php` (XSS, CSRF, Bcrypt, validaciones, MIME), `SessionHelper.php` (sesiones de alumno, docente y admin) y `PdfReconocimientoHelper.php` (generador PDF 1.4).
- `app/models/` — `Animal.php`, `Region.php`, `Categoria.php`, `Habitat.php`, `TipoAlimentacion.php`, `Fotografia.php`, `Pregunta.php`, `Administrador.php`, `Docente.php`, `Clase.php` y `Alumno.php`.
- `app/controllers/` — Controladores de alumno, `DocenteController.php` y subcarpeta `admin/`.
- `app/views/` — Layouts (`alumno.php`, `docente.php`, `admin.php`) y vistas por módulo.
- `database/` — `fauna_potosina.sql` (esquema completo de 16 tablas y datos semilla verificados).
- `public/` — Único directorio público web (`index.php`, `css/`, `js/`, `img/`, `uploads/`).

### B.3 Instalación y Puesta en Marcha en XAMPP
1. Copiar o vincular la carpeta del proyecto en `C:\xampp\htdocs\fauna_potosina`.
2. Abrir `phpMyAdmin` o la consola de MySQL e importar `database/fauna_potosina.sql` (crea automáticamente la base de datos `fauna_potosina`, sus 16 tablas y todos los registros iniciales).
3. Verificar `config/config.php` (`DB_HOST`, `DB_PORT` `3307` o `3306`, `DB_NAME`, `DB_USER`, `DB_PASS`).
4. Comprobar la salud de la conexión ingresando a `http://localhost/fauna_potosina/public/health` o ejecutando `php docs/test_models.php`.
