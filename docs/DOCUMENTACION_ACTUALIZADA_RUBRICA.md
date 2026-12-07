## 1. Definición del problema

### Contextualización y planteamiento del problema
El estado de San Luis Potosí posee una ubicación biogeográfica privilegiada en México al encontrarse en la zona de transición entre las regiones Neártica (árida y templada del norte) y Neotropical (cálida y húmeda del sur). Esta convergencia ecológica da lugar a cuatro regiones geográficas tradicionales con ecosistemas y comunidades animales claramente diferenciadas:

1. **Región Altiplano:** Dominada por matorrales xerófilos, pastizales naturales y sierras semiáridas (como la Sierra de Catorce y los llanos de El Salado, Vanegas y Matehuala), donde habitan especies endémicas en peligro de extinción como el perrito de la pradera mexicano (*Cynomys mexicanus*), el murciélago magueyero mayor (*Leptonycteris nivalis*) y el águila real (*Aquila chrysaetos*).
2. **Región Centro:** Integrada por valles semiáridos y bosques templados de pino y encino (Sierra de San Miguelito y Sierra de Álvarez), hábitat del ajolote del Altiplano (*Ambystoma velasci*), el lagarto alicante de montaña (*Barisia ciliaris*) y el venado cola blanca (*Odocoileus virginianus*).
3. **Región Media:** Zona de transición con manantiales termales y cuencas hidrográficas únicas como la Laguna de la Media Luna en Rioverde, hogar exclusivo en el mundo de peces microendémicos como el cachorrito de la Media Luna (*Cualac tessellatus*) y la mojarra de la Media Luna (*Herichthys bartonii*).
4. **Región Huasteca:** Ubicada en la vertiente oriental de la Sierra Madre Oriental, compuesta por selvas medianas perennifolias, ríos caudalosos y cavernas kársticas (como el Sótano de las Golondrinas y la Reserva de la Biosfera Sierra del Abra-Tanchipa), donde habitan el jaguar (*Panthera onca*), la sardina ciega de las cavernas (*Astyanax jordani*), el loro huasteco (*Amazona viridigenalis*) y la guacamaya verde (*Ara militaris*).

De acuerdo con el *Estudio de Estado: La biodiversidad en San Luis Potosí* (CONABIO y SEGAM, 2019), la entidad alberga más de 2,100 especies de fauna vertebrada e invertebrada, de las cuales más de 180 se encuentran en alguna categoría de riesgo dentro de la Norma Oficial Mexicana NOM-059-SEMARNAT-2010.

Sin embargo, en el nivel de educación primaria (niños de 6 a 12 años) persisten problemáticas educativas, ambientales y de seguimiento docente:
- **Predominio de fauna exótica ajena al contexto local:** Los materiales didácticos e interactivos que suelen utilizar los estudiantes de primaria muestran animales de otros continentes (leones africanos, jirafas, elefantes o pingüinos), provocando que los niños desconozcan las especies nativas y endémicas que viven en su propio municipio o región potosina.
- **Lenguaje técnico inaccesible:** Las fuentes científicas oficiales (catálogos de CONABIO, listados de la NOM-059-SEMARNAT-2010 y literatura especializada) emplean terminología biológica compleja que no está adaptada al nivel de comprensión lectora de alumnos de primaria.
- **Persistencia de mitos perjudiciales contra la fauna nativa:** La falta de educación ambiental temprana perpetúa creencias falsas (por ejemplo, pensar que el lagarto alicante *Barisia ciliaris* o el lagarto cornudo *Phrynosoma orbiculare* son venenosos, que el tlacuache transmite rabia fácilmente o que los murciélagos y búhos son dañinos), lo que deriva en agresiones contra especies benéficas e inofensivas.
- **Carencia de seguimiento escolar y evaluación formal por grupo:** Muchos recursos educativos infantiles funcionan de forma aislada sin ofrecer a los profesores un mecanismo sencillo para organizar a sus grupos mediante un código de clase, verificar qué alumnos han ingresado, monitorear su avance en puntos y fichas consultadas, ni evaluar formalmente su dominio mediante una calificación mínima aprobatoria.

### Justificación, relevancia y aplicación
El proyecto **Exploradores de la Fauna Potosina** resuelve estas necesidades integrando una plataforma web educativa interactiva con gestión escolar por **códigos de clase** y **evaluación sumativa calificada**.

Su relevancia radica en que la conservación de especies amenazadas y endémicas comienza con el reconocimiento y valoración temprana de la biodiversidad local, al tiempo que dota al docente de herramientas reales de acompañamiento académico. El sistema tiene aplicación directa en aulas de educación primaria (1.° a 6.° grado), salas de cómputo escolares y hogares dentro de San Luis Potosí:
- El **docente** puede registrarse, generar códigos de clase únicos para cada grupo y observar en tiempo real el progreso de cada alumno (puntos acumulados, porcentaje de especies exploradas, partidas jugadas y calificación obtenida en el Desafío Final Nivel Experto).
- El **alumno** ingresa únicamente con su nombre, apellidos y el código de clase proporcionado por su profesor, explora las cuatro regiones potosinas y presenta desafíos interactivos donde el **Desafío Final en Nivel Experto** emite una calificación oficial en escala de 0 a 10 y porcentaje, con criterio aprobatorio de **80% (8.0 / 10)**.

---

## 2. Investigación teórica

El desarrollo del sistema se sustenta en pilares teóricos de **Inteligencia Artificial aplicada a la Educación (AIEd)**, **Sistemas Basados en el Conocimiento**, **Analítica del Aprendizaje (*Learning Analytics*)** e **Informática para la Biodiversidad**:

### Sistemas Basados en el Conocimiento (SBC) y Redes Semánticas Taxonómicas
En Inteligencia Artificial simbólica (Russell y Norvig, 2021), un Sistema Basado en el Conocimiento separa explícitamente la **Base de Conocimiento (*Knowledge Base*)** del **Motor de Inferencia o Reglas (*Rule Engine*)**. En este proyecto, la base de conocimiento representa el dominio zoológico y biogeográfico de San Luis Potosí mediante una red semántica relacional en la que cada especie se vincula formalmente con su categoría taxonómica, su grupo trófico (tipo de alimentación), su condición biológica (*Endémica, Nativa o Representativa*), su distribución multivaluada en las cuatro regiones del estado y sus hábitats naturales. Sobre esta estructura declarativa opera el motor de reglas encargado de filtrar información coherente, ensamblar reactivos dinámicos y validar las respuestas del usuario.

### Sistemas Tutores Inteligentes (ITS) y Analítica del Aprendizaje (*Learning Analytics*)
Conforme al modelo arquitectónico de los Sistemas Tutores Inteligentes descrito por Nkambou, Bourdeau y Mizoguchi (2010) y Holmes, Bialik y Fadel (2019), un entorno computacional de enseñanza articula cuatro componentes fundamentales, ampliados ahora con capacidades de seguimiento docente:
1. **Modelo del Dominio:** Repositorio estructurado con información biológica verificada sobre las 30 especies de San Luis Potosí, sus relaciones ecológicas y sus explicaciones formativas.
2. **Modelo del Estudiante (Persistente por Clase):** Registro estructurado en base de datos asociado a una clase específica (`clases` y `alumnos`), que conserva el puntaje total acumulado, las fichas de animales visitadas (`alumnos_animales_vistos`), el historial de partidas (`progreso_partidas`) y la mejor calificación obtenida en la evaluación final. Si el alumno vuelve a ingresar con su nombre y código de clase, el sistema recupera automáticamente su estado previo.
3. **Modelo Pedagógico (Tutor) y Evaluación Basada en Criterios:** Conjunto de reglas instruccionales que dosifica la dificultad cognitiva en dos niveles (**Explorador** para primaria baja y **Experto** para primaria alta) y aplica una regla formal de acreditación ($\ge 80\%$) en el **Desafío Final Nivel Experto**.
4. **Módulo de Interfaz Infantil y Tablero Docente (*Learning Analytics*):** Interfaz infantil intuitiva para el alumno y tablero analítico para el profesor que traduce las interacciones del estudiante en indicadores accionables (promedio de puntos, porcentaje de especies exploradas y estatus *Aprobado / No aprobado*).

### Gamificación Cognitiva y Retroalimentación Formativa Inmediata
Con base en los estudios sobre gamificación educativa (Deterding et al., 2011; Kapp, 2012) y retroalimentación formativa (Shute, 2008), el aprendizaje escolar es más efectivo cuando el error del estudiante se atiende mediante **andamiaje correctivo inmediato (*Immediate Corrective Scaffolding*)**. Cuando el alumno se equivoca, el motor pedagógico despliega una explicación sencilla del concepto biológico correspondiente e invita al alumno a reintentar hasta encontrar la opción correcta, aplicando un esquema de puntuación diferencial que premia la precisión en el primer intento (+10 puntos) y asigna 0 puntos tras reintento para mantener la validez de la calificación final.

### Ingeniería de Prompts Basada en Restricciones y Plataformas de IA Taxonómica
Para la construcción del software y la curaduría de la base de conocimiento se empleó **Ingeniería de Prompts Basada en Restricciones (*Constraint-Based Prompting*)** y **Anclaje Factual (*Factual Grounding*)** (White et al., 2023), evitando alucinaciones de datos biológicos o geográficos. Adicionalmente, para la obtención de fotografías reales verificadas se integró la consulta programática a la API de **iNaturalist / Naturalista México (CONABIO)**, plataforma científica que utiliza modelos de **Visión por Computadora (Redes Neuronales Convolucionales)** y validación de curadores expertos para clasificar observaciones fotográficas de la biodiversidad mexicana a partir de su nomenclatura científica binomial.

### Referencias académicas y científicas (Formato APA 7)
- Comisión Nacional para el Conocimiento y Uso de la Biodiversidad [CONABIO] & Secretaría de Ecología y Gestión Ambiental [SEGAM]. (2019). *La biodiversidad en San Luis Potosí. Estudio de Estado* (Vols. 1–2). CONABIO. https://www.biodiversidad.gob.mx/region/EEB/estudios/ee_slp
- Deterding, S., Dixon, D., Khaled, R., & Nacke, L. (2011). From game design elements to gamefulness: Defining "gamification". *Proceedings of the 15th International Academic MindTrek Conference*, 9–15. https://doi.org/10.1145/2181037.2181040
- Holmes, W., Bialik, M., & Fadel, C. (2019). *Artificial Intelligence in Education: Promises and Implications for Teaching and Learning*. Center for Curriculum Redesign.
- Kapp, K. M. (2012). *The Gamification of Learning and Instruction: Game-based Methods and Strategies for Training and Education*. Pfeiffer / Wiley.
- Nkambou, R., Bourdeau, J., & Mizoguchi, R. (Eds.). (2010). *Advances in Intelligent Tutoring Systems* (Vol. 308). Springer. https://doi.org/10.1007/978-3-642-14363-2
- Russell, S., & Norvig, P. (2021). *Artificial Intelligence: A Modern Approach* (4th ed.). Pearson.
- Secretaría de Medio Ambiente y Recursos Naturales [SEMARNAT]. (2010). *Norma Oficial Mexicana NOM-059-SEMARNAT-2010, Protección ambiental-Especies nativas de México de flora y fauna silvestres-Categorías de riesgo*. Diario Oficial de la Federación.
- Shute, V. J. (2008). Focus on formative feedback. *Review of Educational Research*, 78(1), 153–189. https://doi.org/10.3102/0034654307313795
- White, J., Fu, Q., Hays, S., Sandborn, M., Olea, C., Gilbert, H., Elnashar, A., Spencer-Smith, J., & Schmidt, D. C. (2023). A prompt pattern catalog to enhance prompt engineering with ChatGPT. *arXiv preprint arXiv:2302.11382*.

---

## 3. Diseño de la solución

### Arquitectura del sistema (Patrón MVC Multi-Rol)
El sistema está estructurado bajo el patrón arquitectónico **Modelo-Vista-Controlador (MVC)** con un **Controlador Frontal (*Front Controller*)** único (`public/index.php`) que centraliza las peticiones HTTP y separa tres entornos funcionales:
1. **Portal del Alumno:** Selector inicial de rol, ingreso mediante **Nombre(s), Apellidos y Código de Clase**, exploración de las 4 regiones, catálogo filtrable con fichas educativas, motor de 5 desafíos interactivos y pantalla *Mis resultados* con boleta de calificación.
2. **Portal del Docente:** Registro e inicio de sesión independiente (`DocenteController`), panel de gestión de clases y generación de códigos de clase (`SLP-XXXX`), y vista detallada de seguimiento en vivo de los alumnos inscritos en cada clase.
3. **Panel del Administrador General:** Módulo protegido para administrar el catálogo biológico (animales, regiones, categorías, hábitats, fotografías y banco de preguntas).

### Diseño de la Base de Conocimiento y Gestión Escolar Relacional (3FN — 16 Tablas)
El modelo de datos está normalizado en **Tercera Forma Normal (3FN)** sobre MySQL/MariaDB (`InnoDB`, `utf8mb4`), ampliado de 11 a **16 tablas** para incorporar docentes, códigos de clase, alumnos y registro detallado de evaluaciones:

| # | Tabla | Función dentro del Modelo de Datos |
| :-: | :--- | :--- |
| 1 | `administradores` | Almacena la cuenta del administrador general del catálogo con contraseña cifrada (`Bcrypt`). |
| 2 | `regiones` | Modela las 4 regiones de San Luis Potosí (*Altiplano, Centro, Media y Huasteca*), clima, relieve y color temático. |
| 3 | `categorias` | Clasifica los grupos zoológicos (*Mamíferos, Aves, Reptiles, Anfibios, Peces* e *Insectos y otros invertebrados*). |
| 4 | `habitats` | Define los ecosistemas potosinos (matorral desértico, bosque de pino-encino, selva tropical, pastizales, ríos y cavernas). |
| 5 | `tipos_alimentacion` | Clasifica la dieta (*Carnívoro, Herbívoro, Omnívoro, Insectívoro* y *Frugívoro*) con descripción infantil. |
| 6 | `animales` | Entidad central con 30 especies verificadas de SLP, bloques didácticos, estado de conservación y fuentes. |
| 7 | `animales_regiones` | Tabla pivote N:M que asocia a cada especie con las regiones donde habita (70 asignaciones regionales). |
| 8 | `animales_habitats` | Tabla pivote N:M que relaciona a cada especie con sus hábitats naturales. |
| 9 | `fotografias` | Almacena las fotografías reales verificadas junto con sus créditos de autor, fuente y licencia. |
| 10 | `preguntas` | Banco de 40 reactivos clasificados por modalidad, nivel de dificultad (`explorador`, `experto`) y explicación educativa. |
| 11 | `opciones_respuesta` | Registra las 168 opciones de respuesta múltiple y pares de asociación semántica (`pareja_clave`). |
| 12 | `docentes` | Almacena las cuentas independientes de profesores (nombre completo, usuario/correo, escuela y hash `Bcrypt`). |
| 13 | `clases` | Registra los grupos creados por cada docente y su **código de clase único** (ej. `SLP-2025`), grado/grupo y estado activo/pausado. |
| 14 | `alumnos` | Registra a cada alumno vinculado a una `clase_id` (nombre, apellidos, `puntos_totales`, `partidas_jugadas`, `animales_vistos`, `mejor_calificacion_final`, `mejor_porcentaje_final` y `aprobado_desafio_final`). |
| 15 | `progreso_partidas` | Bitácora histórica de cada desafío completado por el alumno, incluyendo `calificacion_base10`, `porcentaje`, `es_evaluacion_final` y `aprobado`. |
| 16 | `alumnos_animales_vistos` | Relación N:M que registra qué fichas de animales ha explorado cada alumno para calcular su porcentaje real de avance. |

### Algoritmos y reglas del motor de evaluación y calificación

1. **Algoritmo de selección aleatoria estratificada sin repetición:**  
   Al iniciar una partida con modalidad $M \in \{\text{adivina\_animal}, \text{que\_come}, \text{encuentra\_habitat}, \text{relaciona\_parejas}, \text{desafio\_final}\}$, nivel $D \in \{\text{explorador}, \text{experto}\}$ y longitud solicitada $N_{\text{sol}} \in \{10, 20\}$:
   - Se filtran únicamente los reactivos activos $R(M, D)$ vinculados a especies activas (`activo = 1`).
   - En `relaciona_parejas`, se agrupan las opciones por `(pregunta_id, pareja_clave)` para formar pares únicos, contabilizando cada pareja como 1 reactivo.
   - Se aplica una permutación aleatoria uniforme tanto a los reactivos como a sus opciones, determinando la longitud efectiva:
     $$N_{\text{ef}} = \min\left(N_{\text{sol}}, \, |R(M, D)|\right)$$

2. **Regla de puntuación con penalización por reintento:**  
   Para cada reactivo $i \in \{1, \dots, N_{\text{ef}}\}$, sea $e_i \ge 0$ el número de errores cometidos antes de acertar:
   - **Acierto al primer intento ($e_i = 0$):** Otorga **+10 puntos** y muestra la explicación científica de refuerzo.
   - **Error ($e_i \ge 1$):** Otorga **0 puntos**, muestra una explicación formativa sencilla y exige reintento hasta seleccionar la respuesta correcta.
   - **Acierto posterior a un error ($e_i \ge 1$):** Permite avanzar consolidando el aprendizaje, sumando **0 puntos**.

3. **Regla de calificación y acreditación en el Desafío Final (Nivel Experto):**  
   Al concluir los $N_{\text{ef}}$ reactivos, se calculan el porcentaje de dominio al primer intento $\eta$ y la calificación en escala base 10 ($C_{10}$):
   $$\eta = \text{round}\left( \frac{\text{Aciertos al primer intento}}{N_{\text{ef}}} \times 100 \right), \qquad C_{10} = \text{round}\left( \frac{\eta}{10}, \, 1 \right)$$
   - **Estrellas motivacionales:** $0\text{–}49\% \rightarrow 1\text{ estrella}$ (★☆☆), $50\text{–}79\% \rightarrow 2\text{ estrellas}$ (★★☆), $80\text{–}100\% \rightarrow 3\text{ estrellas}$ (★★★).
   - **Criterio de aprobación oficial (`modalidad = desafio_final` y `nivel = experto`):**
     $$\text{Estatus}(\eta) = \begin{cases} \text{APROBADO}, & \text{si } \eta \ge 80\% \quad (C_{10} \ge 8.0) \\ \text{NO APROBADO}, & \text{si } \eta < 80\% \quad (C_{10} < 8.0) \end{cases}$$

4. **Regla de recuperación de identidad de alumno en clase:**  
   Al ingresar con `(nombre, apellidos, codigo_clase)`, el sistema verifica que la clase esté activa (`clases.activo = 1`) y busca por coincidencia normalizada dentro de esa clase: si el alumno ya existía, recupera su registro (`puntos_totales`, `animales_vistos`, historial y calificación); de lo contrario, crea su inscripción inicial en la tabla `alumnos`.

---

## 4. Implementación técnica

El sistema implementa de manera funcional e integrada los siguientes módulos técnicos:

1. **Enrutamiento Frontal y Controladores Multi-Rol (`Router.php` y `public/index.php`):**  
   El controlador frontal centraliza las rutas semánticas para el portal del alumno (`/`, `/alumno/ingresar`, `/regiones`, `/animales`, `/desafios`, `/api/preguntas`, `/api/desafio/guardar`, `/resultados`), el portal del docente (`/docente/login`, `/docente/registro`, `/docente/dashboard`, `/docente/clases/crear`, `/docente/clase/{id}`) y el panel del administrador (`/admin/*`).
2. **Capa de Modelos Transaccionales con PDO Singleton (`Model.php` y `Database.php`):**  
   Todas las consultas a las 16 tablas utilizan sentencias preparadas nativas (`PDO::ATTR_EMULATE_PREPARES => false`) y manejo de excepciones. En `Alumno::registrarPartida()`, el guardado de la partida en `progreso_partidas` y la actualización de `puntos_totales`, `partidas_jugadas`, `mejor_calificacion_final` y `aprobado_desafio_final` en `alumnos` se ejecutan dentro de una transacción ACID (`beginTransaction`, `commit`, `rollBack`).
3. **Portal del Docente y Generación de Códigos de Clase (`DocenteController.php` y `Clase.php`):**  
   - El docente cuenta con registro e inicio de sesión propios protegidos con `password_hash()` (`Bcrypt`, costo 12), `password_verify()`, `session_regenerate_id(true)` y tokens anti-CSRF (`hash_equals`).
   - `Clase::generarCodigoUnico()` genera códigos legibles con prefijo estatal (`SLP-XXXX` sin caracteres ambiguos) o valida códigos personalizados.
   - En `docente/clase_detalle.php`, el profesor visualiza la tabla completa de alumnos inscritos en su clase, sus puntos, barra de progreso de especies exploradas, calificación en escala 0–10, porcentaje, estatus *APROBADO / NO APROBADO* y un modal con el historial detallado de partidas de cada estudiante.
4. **Motor Interactivo de Desafíos y Sincronización Cliente-Servidor (`juego.php`, `DesafioController.php`, `alumno-session.js`):**  
   - El cliente solicita los reactivos en JSON (`GET /api/preguntas`) y gestiona la partida en tiempo real sin recargar la página (opción múltiple y tablero *Relaciona las parejas* con soporte de clic, teclado y `HTML5 Drag & Drop`).
   - Al terminar la partida, si corresponde al **Desafío Final en Nivel Experto**, despliega automáticamente la **Boleta de Calificación** con nota en base 10, porcentaje y estatus **APROBADO ($\ge 80\%$)** o **NO APROBADO ($< 80\%$)**, y envía el resultado mediante `fetch()` (`POST /api/desafio/guardar`) para persistirlo en MySQL y actualizar el marcador del profesor.
   - Al consultar la ficha de un animal (`AnimalController::ficha()`), se registra automáticamente la especie en `alumnos_animales_vistos` para actualizar el progreso de exploración del estudiante.
5. **Seguridad Defensiva y Validación Multimedia (`SecurityHelper.php` y `SessionHelper.php`):**  
   Protección integral contra Inyección SQL (PDO nativo), XSS (`htmlspecialchars` UTF-8), CSRF (`random_bytes` + `hash_equals`), fijación de sesión (`HttpOnly`, `SameSite=Lax`), validación binaria MIME (`finfo` + `getimagesize`) para imágenes subidas y bloqueo de acceso directo mediante archivos `.htaccess`.

---

## 5. Uso de herramientas o tecnologías

Para la construcción y verificación del proyecto se integraron adecuadamente los siguientes lenguajes, librerías, plataformas y herramientas de Inteligencia Artificial:

| Categoría | Herramienta / Tecnología | Uso y Aporte Técnico en el Sistema |
| :--- | :--- | :--- |
| **Lenguaje Backend** | **PHP 8.2+ (POO Nativo)** | Implementación del núcleo MVC propio (`Router`, `Controller`, `Model`), lógica de los 3 portales (Alumno, Docente, Administrador) y seguridad de sesiones. |
| **Gestor de Base de Datos** | **MySQL / MariaDB 10.4 (`InnoDB`, `utf8mb4`)** | Persistencia relacional normalizada (3FN) de 16 tablas con llaves foráneas en cascada/restricción para fauna, docentes, códigos de clase, alumnos y calificaciones. |
| **Acceso a Datos** | **PDO (PHP Data Objects)** | Consultas SQL parametrizadas nativas y transacciones ACID para garantizar integridad entre el progreso del alumno y el tablero del docente. |
| **Lenguaje Frontend** | **JavaScript ES6+ (Fetch API, Drag & Drop API, Web Storage API)** | Motor asíncrono de los 5 minijuegos, cálculo en tiempo real de estrellas y calificación, tablero de parejas interactivo y sincronización `FaunaSession` con el servidor. |
| **Diseño e Interfaz Web** | **HTML5 + CSS3 + Bootstrap 5.3 + Bootstrap Icons** | Diseño responsivo y amigable para primaria en el portal infantil, interfaz profesional para el docente (tablas, modales de historial y tarjetas de métricas) y panel administrativo. |
| **Plataformas de IA Taxonómica y Ciencia Ciudadana** | **API de iNaturalist / Naturalista México (CONABIO) y Wikimedia Commons API** | Adquisición automatizada por nombre científico de las 30 fotografías reales de especies potosinas, 4 regiones y 6 hábitats con sus créditos y licencias Creative Commons. |
| **Desarrollo Asistido por IA** | **Agentes de Codificación IA + Ingeniería de Prompts Estructurada** | Diseño iterativo por etapas, curaduría biológica contrastada con CONABIO y NOM-059-SEMARNAT-2010, y validación sintáctica automatizada (`php -l` sin errores en los 63 archivos PHP del sistema). |
| **Entorno de Servidor Local** | **XAMPP (Apache 2.4 + MariaDB + PHP)** | Servidor local multipuerto (`3307`/`3306`) con soporte de reescritura de URLs limpias y protección de directorios mediante `.htaccess`. |
