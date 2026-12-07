## 1. Definición del problema

### Contextualización y planteamiento del problema
El estado de San Luis Potosí posee una ubicación biogeográfica privilegiada en México al encontrarse en la zona de transición entre las regiones Neártica (árida y templada del norte) y Neotropical (cálida y húmeda del sur). Esta convergencia ecológica da lugar a cuatro regiones geográficas tradicionales con ecosistemas y comunidades animales claramente diferenciadas:

1. **Región Altiplano:** Dominada por matorrales xerófilos, pastizales naturales y sierras semiáridas (como la Sierra de Catorce y los llanos de El Salado, Vanegas y Matehuala), donde habitan especies endémicas en peligro de extinción como el perrito de la pradera mexicano (*Cynomys mexicanus*), el murciélago magueyero mayor (*Leptonycteris nivalis*) y el águila real (*Aquila chrysaetos*).
2. **Región Centro:** Integrada por valles semiáridos y bosques templados de pino y encino (Sierra de San Miguelito y Sierra de Álvarez), hábitat del ajolote del Altiplano (*Ambystoma velasci*), el lagarto alicante de montaña (*Barisia ciliaris*) y el venado cola blanca (*Odocoileus virginianus*).
3. **Región Media:** Zona de transición con manantiales termales y cuencas hidrográficas únicas como la Laguna de la Media Luna en Rioverde, hogar exclusivo en el mundo de peces microendémicos como el cachorrito de la Media Luna (*Cualac tessellatus*) y la mojarra de la Media Luna (*Herichthys bartonii*).
4. **Región Huasteca:** Ubicada en la vertiente oriental de la Sierra Madre Oriental, compuesta por selvas medianas perennifolias, ríos caudalosos y cavernas kársticas (como el Sótano de las Golondrinas y la Reserva de la Biosfera Sierra del Abra-Tanchipa), donde habitan el jaguar (*Panthera onca*), la sardina ciega de las cavernas (*Astyanax jordani*), el loro huasteco (*Amazona viridigenalis*) y la guacamaya verde (*Ara militaris*).

De acuerdo con el *Estudio de Estado: La biodiversidad en San Luis Potosí* (CONABIO y SEGAM, 2019), la entidad alberga más de 2,100 especies de fauna vertebrada e invertebrada, de las cuales más de 180 se encuentran en alguna categoría de riesgo dentro de la Norma Oficial Mexicana NOM-059-SEMARNAT-2010.

Sin embargo, en el nivel de educación primaria (niños de 6 a 12 años) existe una marcada desconexión entre esta riqueza biológica regional y los recursos educativos digitales disponibles:
- **Predominio de fauna exótica ajena al contexto local:** Los materiales didácticos e interactivos que suelen utilizar los estudiantes de primaria muestran animales de otros continentes (leones africanos, jirafas, elefantes o pingüinos), provocando que los niños desconozcan las especies nativas y endémicas que viven en su propio municipio o región potosina.
- **Lenguaje técnico inaccesible:** Las fuentes científicas oficiales (catálogos de CONABIO, listados de la NOM-059-SEMARNAT-2010 y literatura especializada) emplean terminología biológica compleja que no está adaptada al nivel de comprensión lectora de alumnos de primaria.
- **Persistencia de mitos perjudiciales contra la fauna nativa:** La falta de educación ambiental temprana perpetúa creencias falsas (por ejemplo, pensar que el lagarto alicante *Barisia ciliaris* o el lagarto cornudo *Phrynosoma orbiculare* son venenosos, que el tlacuache transmite rabia fácilmente o que los murciélagos y búhos son dañinos), lo que deriva en agresiones contra especies benéficas e inofensivas.
- **Riesgos de privacidad infantil en plataformas en línea:** La mayoría de las aplicaciones educativas web exigen crear cuentas con nombres completos, correos electrónicos y contraseñas de menores de edad en bases de datos remotas, lo cual representa un riesgo de privacidad y dificulta el uso compartido de equipos en aulas de cómputo escolares.

### Justificación, relevancia y aplicación
El proyecto **Exploradores de la Fauna Potosina** se propone como una solución tecnológica y pedagógica para acercar el conocimiento científico de la fauna de San Luis Potosí a los niños de educación primaria mediante una aplicación web interactiva.

Su relevancia radica en que la conservación de especies amenazadas y endémicas comienza con el reconocimiento y valoración temprana de la biodiversidad local. La aplicación tendrá uso directo en aulas de educación primaria (1.° a 6.° grado), salas de cómputo escolares y hogares dentro del estado, permitiendo a los alumnos explorar las cuatro regiones potosinas, consultar fichas didácticas adaptadas a su edad (*¿Cómo soy?*, *¿Qué como?*, *¿Dónde vivo?*, *¿Sabías que...?* y *¿Cómo puedes cuidarme?*) y reforzar su aprendizaje mediante desafíos interactivos sin almacenar datos personales de los menores en el servidor.

---

## 2. Investigación teórica

El desarrollo del sistema propuesto se sustenta en conceptos fundamentales de **Inteligencia Artificial aplicada a la Educación (AIEd)**, **Sistemas Basados en el Conocimiento** e **Informática para la Biodiversidad**:

### Sistemas Basados en el Conocimiento (SBC) y Redes Semánticas Taxonómicas
En Inteligencia Artificial simbólica (Russell y Norvig, 2021), un Sistema Basado en el Conocimiento separa explícitamente la **Base de Conocimiento (*Knowledge Base*)** del **Motor de Inferencia o Reglas (*Rule Engine*)**. En este proyecto, la base de conocimiento representará el dominio zoológico y biogeográfico de San Luis Potosí mediante una red semántica relacional en la que cada especie se vincula formalmente con su categoría taxonómica, su grupo trófico (tipo de alimentación), su condición biológica (*Endémica, Nativa o Representativa*), su distribución multivaluada en las cuatro regiones del estado y sus hábitats naturales. Sobre esta estructura declarativa operará el motor de reglas encargado de filtrar información coherente, ensamblar reactivos dinámicos y validar las respuestas del usuario.

### Sistemas Tutores Inteligentes (ITS) y Aprendizaje Adaptativo por Niveles
Conforme al modelo arquitectónico de los Sistemas Tutores Inteligentes descrito por Nkambou, Bourdeau y Mizoguchi (2010) y Holmes, Bialik y Fadel (2019), un entorno computacional de enseñanza articula cuatro componentes que guiarán el diseño de esta aplicación:
1. **Modelo del Dominio:** El repositorio estructurado con información biológica verificada sobre las especies de San Luis Potosí, sus relaciones ecológicas y sus explicaciones formativas.
2. **Modelo del Estudiante:** Un registro dinámico y temporal en el navegador (`sessionStorage`) que monitoreará durante la sesión el avance del alumno, su puntaje acumulado, las especies consultadas, el porcentaje de aciertos al primer intento y la cantidad de reintentos por partida.
3. **Modelo Pedagógico (Tutor):** El conjunto de reglas instruccionales que adaptará la dificultad cognitiva en dos niveles seleccionables:
   - **Nivel Explorador (Primaria Baja):** Reactivos enfocados en reconocimiento visual directo, dieta básica e identificación de hábitats generales.
   - **Nivel Experto (Primaria Alta):** Reactivos enfocados en especies microendémicas (como la ictiofauna de la Laguna de la Media Luna o de los ríos subterráneos de la Huasteca), adaptaciones evolutivas específicas y categorías de conservación de la NOM-059.
4. **Módulo de Interfaz Infantil:** Un entorno visual intuitivo, con iconografía clara, identidad cromática por región y retroalimentación inmediata.

### Gamificación Cognitiva y Retroalimentación Formativa Inmediata
Con base en los estudios sobre gamificación educativa (Deterding et al., 2011; Kapp, 2012) y retroalimentación formativa (Shute, 2008), el aprendizaje escolar es más efectivo cuando el error del estudiante se atiende mediante **andamiaje correctivo inmediato (*Immediate Corrective Scaffolding*)**. En lugar de expulsar al alumno del juego cuando se equivoca, el motor pedagógico detectará el error, desplegará una explicación sencilla del concepto biológico correspondiente e invitará al alumno a reintentar hasta encontrar la opción correcta, aplicando un esquema de puntuación diferencial que premia la precisión en el primer intento sin frustrar el proceso de aprendizaje.

### Ingeniería de Prompts Basada en Restricciones y Plataformas de IA Taxonómica
Para la construcción del software y la curaduría de la base de conocimiento se empleará **Ingeniería de Prompts Basada en Restricciones (*Constraint-Based Prompt Engineering*)** y **Anclaje Factual (*Factual Grounding*)** (White et al., 2023), estableciendo reglas estrictas para evitar alucinaciones de datos (prohibición de inventar especies, distribuciones regionales o créditos fotográficos). Adicionalmente, para la obtención de fotografías reales se integrará el consumo de la API de **iNaturalist / Naturalista México (CONABIO)**, plataforma científica que utiliza modelos de **Visión por Computadora (Redes Neuronales Convolucionales)** y validación de curadores expertos para clasificar observaciones fotográficas de la biodiversidad mexicana a partir de su nomenclatura científica binomial.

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

### Arquitectura del sistema (Patrón MVC)
El sistema se estructurará bajo el patrón arquitectónico **Modelo-Vista-Controlador (MVC)** con un **Controlador Frontal (*Front Controller*)** único que centralizará todas las peticiones HTTP:
1. **Capa de Modelo (*Model*):** Encargada de representar la base de conocimiento zoológica y gestionar el acceso transaccional a la base de datos relacional mediante consultas parametrizadas.
2. **Capa de Vista (*View*):** Compuesta por las interfaces gráficas responsivas separadas en dos entornos: el **Portal Infantil del Alumno** (bienvenida, mapa/tarjetas de las 4 regiones, catálogo filtrable, ficha educativa del animal y desafíos interactivos) y el **Panel del Administrador** (resumen estadístico y módulos CRUD de animales, regiones, categorías, hábitats, fotografías y preguntas).
3. **Capa de Controlador (*Controller*):** Encargada de recibir las solicitudes despachadas por el enrutador semántico (`Router`), aplicar las reglas de negocio y coordinar la comunicación entre los modelos de conocimiento y las vistas o respuestas JSON.

### Diseño de la Base de Conocimiento Relacional (3FN)
El modelo de datos se diseñará en **Tercera Forma Normal (3FN)** sobre MySQL/MariaDB (`InnoDB`, `utf8mb4`), integrado por **11 tablas** relacionadas:

| # | Tabla | Función dentro del Modelo de Datos |
| :-: | :--- | :--- |
| 1 | `administradores` | Almacena la cuenta única del administrador con contraseña cifrada mediante `Bcrypt`. |
| 2 | `regiones` | Modela las 4 regiones de San Luis Potosí (*Altiplano, Centro, Media y Huasteca*), su clima, relieve, color temático e imagen. |
| 3 | `categorias` | Clasifica los grupos zoológicos (*Mamíferos, Aves, Reptiles, Anfibios, Peces* e *Insectos y otros invertebrados*). |
| 4 | `habitats` | Define los ecosistemas potosinos (matorral desértico, bosque de pino-encino, selva tropical, pastizales, ríos/manantiales y cavernas/sótanos). |
| 5 | `tipos_alimentacion` | Clasifica la dieta (*Carnívoro, Herbívoro, Omnívoro, Insectívoro* y *Frugívoro*) con descripción infantil. |
| 6 | `animales` | Entidad central con nombre común, nombre científico, condición (*Endémica, Nativa, Representativa*), bloques didácticos, estado de conservación y fuentes. |
| 7 | `animales_regiones` | Tabla pivote N:M que asocia a cada especie con una o varias regiones de SLP y su tipo de presencia regional. |
| 8 | `animales_habitats` | Tabla pivote N:M que relaciona a cada especie con sus hábitats naturales, indicando el hábitat principal. |
| 9 | `fotografias` | Almacena las rutas de fotografías verificadas junto con sus créditos obligatorios de autor, fuente y licencia. |
| 10 | `preguntas` | Contiene los reactivos clasificados por modalidad de juego, nivel de dificultad (`explorador`, `experto`) y su explicación educativa. |
| 11 | `opciones_respuesta` | Registra las opciones de respuesta múltiple (`es_correcta`) y los pares de asociación semántica (`pareja_clave`). |

### Algoritmos y reglas del motor de evaluación pedagógica

#### 1. Algoritmo de selección aleatoria estratificada sin repetición
Al iniciar una partida con modalidad $M \in \{\text{adivina\_animal}, \text{que\_come}, \text{encuentra\_habitat}, \text{relaciona\_parejas}, \text{desafio\_final}\}$, nivel $D \in \{\text{explorador}, \text{experto}\}$ y longitud solicitada $N_{\text{sol}} \in \{10, 20\}$:
- El motor filtrará únicamente los reactivos activos $R(M, D)$ vinculados a especies activas (`activo = 1`).
- En la modalidad `relaciona_parejas`, el algoritmo agrupará las opciones por la tupla `(pregunta_id, pareja_clave)` para formar pares únicos $(\text{Elemento Izquierdo}, \text{Elemento Derecho})$, contabilizando **cada pareja como 1 reactivo**.
- Se aplicará una permutación aleatoria uniforme (*shuffle*) tanto a la lista de reactivos como al orden de las opciones de cada pregunta.
- El total efectivo de reactivos de la partida se determinará mediante la regla:
  $$N_{\text{ef}} = \min\left(N_{\text{sol}}, \, |R(M, D)|\right)$$
  Si existen menos reactivos activos que los solicitados, el sistema ajustará la partida al máximo disponible sin repetir ninguna pregunta e informará al alumno en pantalla.

#### 2. Regla de puntuación con penalización por reintento
Para cada reactivo $i \in \{1, \dots, N_{\text{ef}}\}$, sea $e_i \ge 0$ el número de errores cometidos por el alumno antes de acertar:
- **Acierto al primer intento ($e_i = 0$):** Otorga **$+10\text{ puntos}$**, muestra mensaje de felicitación y despliega la explicación científica de refuerzo.
- **Error ($e_i \ge 1$):** Otorga **$0\text{ puntos}$**, muestra una explicación formativa sencilla en pantalla y habilita el reintento obligatorio.
- **Acierto posterior a un error ($e_i \ge 1$):** Permite avanzar al siguiente reactivo consolidando el aprendizaje, pero suma **$0\text{ puntos}$**.

#### 3. Regla heurística de asignación de estrellas
Al concluir los $N_{\text{ef}}$ reactivos, se calculará el porcentaje de aciertos al primer intento:
$$\eta = \text{round}\left( \frac{\text{Aciertos al primer intento}}{N_{\text{ef}}} \times 100 \right)$$
y se asignarán de 1 a 3 estrellas según la siguiente regla de decisión:
- **De 0% a 49%:** 1 estrella ($\star\☆☆$) — *Mensaje de ánimo e invitación a seguir explorando las fichas.*
- **De 50% a 79%:** 2 estrellas ($\star\star☆$) — *Reconocimiento por buen desempeño y dominio intermedio.*
- **De 80% a 100%:** 3 estrellas ($\star\star\star$) — *Reconocimiento máximo como guardián experto de la fauna potosina.*

---

## 4. Implementación técnica

La implementación técnica del sistema contemplará el desarrollo coordinado de los siguientes subsistemas:

1. **Enrutamiento Frontal y Despachador Dinámico (`Router`):**  
   Se implementará un controlador frontal en `public/index.php` que recibirá todas las peticiones amigables (como `/regiones`, `/region/{slug}`, `/animales`, `/animal/{id}`, `/desafios` y `/api/desafio`) y las traducirá mediante expresiones regulares hacia el controlador y método correspondientes, bloqueando el acceso directo a los directorios internos del servidor mediante directivas `.htaccess`.
2. **Capa de Acceso a Datos con PDO Singleton:**  
   La conexión a MySQL se gestionará a través de una clase `Database` bajo el patrón Singleton utilizando la extensión nativa **PDO**, configurando sentencias preparadas reales (`PDO::ATTR_EMULATE_PREPARES => false`), manejo de excepciones (`PDO::ERRMODE_EXCEPTION`) y codificación `utf8mb4`. Las operaciones administrativas que actualicen relaciones N:M (`animales_regiones` y `animales_habitats`) se ejecutarán dentro de transacciones SQL (`beginTransaction`, `commit`, `rollBack`).
3. **Motor Interactivo de Desafíos mediante Fetch API y JSON:**  
   El controlador de desafíos proveerá un endpoint asíncrono que entregará en formato JSON los reactivos barajados de la partida según la modalidad, nivel y cantidad seleccionada. En el navegador, un motor escrito en **JavaScript ES6+** renderizará dinámicamente cada pregunta o tablero de emparejamiento, controlará la barra de progreso en tiempo real, gestionará los estados de error y reintento sin recargar la página, y admitirá tanto interacción por clic/teclado como arrastrar y soltar (**HTML5 Drag & Drop API**).
4. **Gestión de Estado del Alumno Basada en Privacidad (`sessionStorage`):**  
   Se programará un módulo cliente (`FaunaSession`) que almacenará en `window.sessionStorage` el nombre del alumno, su puntaje acumulado en la sesión, las fichas visitadas y el historial de partidas jugadas, permitiendo personalizar toda la interfaz infantil sin guardar datos personales de menores en la base de datos.
5. **Mecanismos de Seguridad Defensiva en el Panel Administrativo:**  
   El módulo administrativo implementará autenticación con `password_hash()` y `password_verify()` (algoritmo `Bcrypt`), regeneración de identificador de sesión (`session_regenerate_id(true)`) tras el inicio de sesión, validación de tokens anti-CSRF (`random_bytes` + `hash_equals`) en todas las peticiones `POST`, escape sistemático de salidas HTML (`htmlspecialchars`) contra ataques XSS, y validación binaria de imágenes subidas mediante `finfo(FILEINFO_MIME_TYPE)` y `getimagesize()`.
6. **Integración de Fotografías Reales Verificadas:**  
   Para garantizar que cada especie cuente con una fotografía real y verificada sin enlaces externos rotos, se implementará un flujo de consulta hacia las APIs públicas de **iNaturalist / Naturalista México** y **Wikimedia Commons** por nombre científico, descargando las imágenes al repositorio local del proyecto junto con sus créditos reales de autor y licencia Creative Commons.

---

## 5. Uso de herramientas o tecnologías

Para el desarrollo integral del proyecto se seleccionó un conjunto de lenguajes, librerías, estándares web y herramientas de Inteligencia Artificial alineadas con los requerimientos técnicos y educativos:

| Categoría | Herramienta / Tecnología | Justificación y Uso en el Proyecto |
| :--- | :--- | :--- |
| **Lenguaje Backend** | **PHP 8+ (POO Nativo)** | Construcción de la arquitectura MVC propia (`Router`, `Controller`, `Model`), lógica de negocio del portal infantil, panel CRUD administrativo y validaciones de seguridad. |
| **Gestor de Base de Datos** | **MySQL / MariaDB (`InnoDB`, `utf8mb4`)** | Almacenamiento relacional normalizado (3FN) de las 11 tablas que conforman la base de conocimiento zoológica y geográfica de San Luis Potosí. |
| **Acceso a Datos** | **PDO (PHP Data Objects)** | Interfaz segura para consultas parametrizadas con sentencias preparadas nativas que previenen la inyección SQL y soportan transacciones ACID. |
| **Lenguaje Frontend** | **JavaScript ES6+ (ECMAScript)** | Desarrollo del motor interactivo de los 5 juegos, peticiones asíncronas mediante `Fetch API`, soporte `Drag & Drop` y manejo de estado en `sessionStorage`. |
| **Diseño e Interfaz Web** | **HTML5 + CSS3 + Bootstrap 5 + Bootstrap Icons** | Maquetación responsiva, accesible y adaptada a niños de primaria, con tarjetas temáticas diferenciadas para las regiones Altiplano, Centro, Media y Huasteca. |
| **Plataformas de IA Taxonómica y Ciencia Ciudadana** | **API de iNaturalist / Naturalista México (CONABIO) y Wikimedia Commons API** | Consulta programática por nomenclatura científica binomial para la obtención de fotografías reales verificadas mediante modelos de visión por computadora y curaduría biológica. |
| **Desarrollo Asistido por IA** | **Agentes de Codificación IA + Ingeniería de Prompts Estructurada** | Planificación incremental del software, estructuración de reglas de negocio, verificación sintáctica automatizada y contraste de datos biológicos con fuentes de CONABIO y NOM-059-SEMARNAT-2010. |
| **Entorno de Servidor Local** | **XAMPP (Apache + MariaDB + PHP)** | Entorno de ejecución local estandarizado para laboratorios escolares de cómputo que permite operar el sistema sin requerir servicios externos de pago. |
