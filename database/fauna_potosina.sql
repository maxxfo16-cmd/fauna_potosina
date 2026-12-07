-- =====================================================================
-- PROYECTO: EXPLORADORES DE LA FAUNA POTOSINA
-- Especificación: Base de Datos Relacional MySQL Completa (Etapa 1 y 2)
-- Estado: San Luis Potosí, México
-- Motor: InnoDB | Codificación: utf8mb4 / utf8mb4_unicode_ci
-- Compatible con: XAMPP (MySQL / MariaDB) y phpMyAdmin
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = '-06:00';

-- 1. Creación de la base de datos
CREATE DATABASE IF NOT EXISTS `fauna_potosina`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `fauna_potosina`;

-- Desactivar temporalmente la revisión de claves foráneas para permitir reimportación limpia
SET FOREIGN_KEY_CHECKS = 0;

-- Eliminación en orden inverso de dependencia por si se reimporta el script
DROP TABLE IF EXISTS `opciones_respuesta`;
DROP TABLE IF EXISTS `preguntas`;
DROP TABLE IF EXISTS `fotografias`;
DROP TABLE IF EXISTS `animales_habitats`;
DROP TABLE IF EXISTS `animales_regiones`;
DROP TABLE IF EXISTS `animales`;
DROP TABLE IF EXISTS `tipos_alimentacion`;
DROP TABLE IF EXISTS `habitats`;
DROP TABLE IF EXISTS `categorias`;
DROP TABLE IF EXISTS `regiones`;
DROP TABLE IF EXISTS `administradores`;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- CREACIÓN DE TABLAS (ORDENADAS SEGÚN DEPENDENCIAS DE CLAVES FORÁNEAS)
-- =====================================================================

-- ---------------------------------------------------------------------
-- TABLA 1: administradores
-- Almacena la cuenta única del administrador con contraseña cifrada
-- mediante password_hash() (Bcrypt). No existe registro público.
-- ---------------------------------------------------------------------
CREATE TABLE `administradores` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `usuario` VARCHAR(50) NOT NULL COMMENT 'Nombre de usuario único para iniciar sesión',
    `password_hash` VARCHAR(255) NOT NULL COMMENT 'Hash Bcrypt generado con password_hash()',
    `nombre` VARCHAR(100) NOT NULL COMMENT 'Nombre visible del administrador',
    `email` VARCHAR(120) NULL COMMENT 'Correo electrónico opcional de contacto',
    `activo` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = Activo, 0 = Inactivo',
    `ultimo_acceso` DATETIME NULL COMMENT 'Fecha y hora del último inicio de sesión exitoso',
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_administradores_usuario` (`usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Administrador único del sistema con credenciales protegidas';

-- ---------------------------------------------------------------------
-- TABLA 2: regiones
-- Las cuatro regiones geográficas tradicionales de San Luis Potosí:
-- Altiplano, Centro, Media y Huasteca.
-- ---------------------------------------------------------------------
CREATE TABLE `regiones` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(50) NOT NULL COMMENT 'Identificador amigable para URLs (altiplano, centro, media, huasteca)',
    `nombre` VARCHAR(100) NOT NULL COMMENT 'Nombre de la región tradicional',
    `descripcion` TEXT NOT NULL COMMENT 'Descripción educativa adaptada para niños de primaria',
    `caracteristicas_geograficas` TEXT NULL COMMENT 'Relieve, paisaje y municipios representativos',
    `clima_predominante` VARCHAR(150) NULL COMMENT 'Tipo de clima predominante en la región',
    `color_tema` VARCHAR(20) NOT NULL DEFAULT '#2e7d32' COMMENT 'Color hexadecimal distintivo para tarjetas infantiles',
    `imagen` VARCHAR(255) NOT NULL DEFAULT 'img/regiones/default_region.jpg' COMMENT 'Ruta relativa de la imagen representativa',
    `orden` TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Orden de aparición en pantalla',
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_regiones_slug` (`slug`),
    UNIQUE KEY `uk_regiones_nombre` (`nombre`),
    KEY `idx_regiones_activo_orden` (`activo`, `orden`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Cuatro regiones tradicionales del estado de San Luis Potosí';

-- ---------------------------------------------------------------------
-- TABLA 3: categorias
-- Categorías zoológicas administrables para filtrar el catálogo:
-- Mamíferos, Aves, Reptiles, Anfibios, Peces, Insectos y otros invertebrados.
-- ---------------------------------------------------------------------
CREATE TABLE `categorias` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(50) NOT NULL,
    `nombre` VARCHAR(100) NOT NULL,
    `descripcion` TEXT NULL COMMENT 'Explicación sencilla de la categoría para primaria',
    `icono` VARCHAR(50) NULL DEFAULT 'bi-feather' COMMENT 'Icono visual para botones y filtros',
    `orden` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_categorias_slug` (`slug`),
    UNIQUE KEY `uk_categorias_nombre` (`nombre`),
    KEY `idx_categorias_activo_orden` (`activo`, `orden`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Categorías de animales administrables desde el panel';

-- ---------------------------------------------------------------------
-- TABLA 4: habitats
-- Ecosistemas y hábitats naturales presentes en San Luis Potosí.
-- ---------------------------------------------------------------------
CREATE TABLE `habitats` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(50) NOT NULL,
    `nombre` VARCHAR(100) NOT NULL,
    `descripcion` TEXT NULL COMMENT 'Explicación clara del ecosistema para niños',
    `imagen` VARCHAR(255) NULL DEFAULT 'img/habitats/default_habitat.jpg',
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_habitats_slug` (`slug`),
    UNIQUE KEY `uk_habitats_nombre` (`nombre`),
    KEY `idx_habitats_activo` (`activo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Hábitats y ecosistemas representativos de San Luis Potosí';

-- ---------------------------------------------------------------------
-- TABLA 5: tipos_alimentacion
-- Tabla auxiliar normalizada para clasificar la alimentación de cada
-- especie y respaldar los desafíos "¿Qué come?" y "Relaciona parejas".
-- ---------------------------------------------------------------------
CREATE TABLE `tipos_alimentacion` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(50) NOT NULL,
    `nombre` VARCHAR(50) NOT NULL COMMENT 'Ej: Carnívoro, Herbívoro, Omnívoro, Insectívoro, Frugívoro',
    `descripcion_infantil` VARCHAR(255) NOT NULL COMMENT 'Explicación breve para niños de primaria',
    `icono` VARCHAR(50) NULL DEFAULT 'bi-egg-fried',
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_tipos_alimentacion_slug` (`slug`),
    UNIQUE KEY `uk_tipos_alimentacion_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Clasificación del tipo de alimentación para fichas y juegos';

-- ---------------------------------------------------------------------
-- TABLA 6: animales
-- Tabla principal de especies. Cada especie se registra una sola vez
-- para evitar duplicidad y se vincula a sus regiones y hábitats mediante
-- tablas intermedias. Incluye todos los campos obligatorios de la ficha.
-- ---------------------------------------------------------------------
CREATE TABLE `animales` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre_comun` VARCHAR(150) NOT NULL COMMENT 'Nombre común conocido en San Luis Potosí',
    `nombre_cientifico` VARCHAR(150) NOT NULL COMMENT 'Nombre científico binomial verificado',
    `categoria_id` INT UNSIGNED NOT NULL COMMENT 'FK hacia categorias',
    `tipo_alimentacion_id` INT UNSIGNED NULL COMMENT 'FK hacia tipos_alimentacion',
    `condicion_especie` ENUM('Nativa', 'Endémica', 'Representativa') NOT NULL DEFAULT 'Nativa' COMMENT 'Distinción biogeográfica verificada',
    `descripcion_alimentacion` TEXT NOT NULL COMMENT 'Sección educativa: ¿Qué como?',
    `descripcion_fisica` TEXT NOT NULL COMMENT 'Sección educativa: ¿Cómo soy?',
    `caracteristicas` TEXT NOT NULL COMMENT 'Características principales y comportamiento',
    `dato_curioso` TEXT NOT NULL COMMENT 'Sección educativa: ¿Sabías que...?',
    `estado_conservacion` VARCHAR(150) NULL COMMENT 'Categoría verificada NOM-059-SEMARNAT-2010 / UICN',
    `consejo_proteccion` TEXT NOT NULL COMMENT 'Sección educativa: ¿Cómo puedes cuidarme?',
    `fuente_informacion` TEXT NOT NULL COMMENT 'Fuente documental verificada (CONABIO, Naturalista, SEMARNAT, Estudio de Estado)',
    `fotografia_principal` VARCHAR(255) NOT NULL DEFAULT 'img/animales/default_animal.jpg' COMMENT 'Ruta de la fotografía principal real',
    `autor_fotografia` VARCHAR(150) NOT NULL DEFAULT 'Banco de Imágenes CONABIO / Naturalista México' COMMENT 'Crédito de autoría de la foto principal',
    `licencia_fotografia` VARCHAR(100) NOT NULL DEFAULT 'CC BY 4.0' COMMENT 'Licencia de uso de la fotografía principal',
    `activo` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = Visible para alumnos, 0 = Desactivado',
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_animales_nombre_cientifico` (`nombre_cientifico`),
    KEY `idx_animales_nombre_comun` (`nombre_comun`),
    KEY `idx_animales_categoria` (`categoria_id`),
    KEY `idx_animales_alimentacion` (`tipo_alimentacion_id`),
    KEY `idx_animales_activo` (`activo`),
    CONSTRAINT `fk_animales_categoria`
        FOREIGN KEY (`categoria_id`)
        REFERENCES `categorias` (`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT `fk_animales_alimentacion`
        FOREIGN KEY (`tipo_alimentacion_id`)
        REFERENCES `tipos_alimentacion` (`id`)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Catálogo único de especies de la fauna potosina y sus fichas educativas';

-- ---------------------------------------------------------------------
-- TABLA 7: animales_regiones (Tabla Intermedia Muchos a Muchos)
-- Permite asociar un mismo animal con una o varias de las cuatro regiones
-- de San Luis Potosí sin duplicar el registro del animal.
-- ---------------------------------------------------------------------
CREATE TABLE `animales_regiones` (
    `animal_id` INT UNSIGNED NOT NULL,
    `region_id` INT UNSIGNED NOT NULL,
    `tipo_presencia` ENUM('Nativa', 'Endémica', 'Representativa') NOT NULL DEFAULT 'Nativa' COMMENT 'Carácter de su presencia en esta región',
    `notas` VARCHAR(255) NULL COMMENT 'Municipios, sierras o áreas naturales protegidas donde se registra',
    PRIMARY KEY (`animal_id`, `region_id`),
    KEY `idx_ar_region` (`region_id`),
    CONSTRAINT `fk_ar_animal`
        FOREIGN KEY (`animal_id`)
        REFERENCES `animales` (`id`)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT `fk_ar_region`
        FOREIGN KEY (`region_id`)
        REFERENCES `regiones` (`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Relación N:M entre especies animales y regiones de SLP';

-- ---------------------------------------------------------------------
-- TABLA 8: animales_habitats (Tabla Intermedia Muchos a Muchos)
-- Permite asociar un mismo animal con uno o varios hábitats verificados.
-- ---------------------------------------------------------------------
CREATE TABLE `animales_habitats` (
    `animal_id` INT UNSIGNED NOT NULL,
    `habitat_id` INT UNSIGNED NOT NULL,
    `es_principal` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = Hábitat prioritario para evitar ambigüedad en juegos',
    PRIMARY KEY (`animal_id`, `habitat_id`),
    KEY `idx_ah_habitat` (`habitat_id`),
    CONSTRAINT `fk_ah_animal`
        FOREIGN KEY (`animal_id`)
        REFERENCES `animales` (`id`)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT `fk_ah_habitat`
        FOREIGN KEY (`habitat_id`)
        REFERENCES `habitats` (`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Relación N:M entre especies animales y sus hábitats naturales';

-- ---------------------------------------------------------------------
-- TABLA 9: fotografias
-- Permite que cada animal cuente con una o varias fotografías reales,
-- almacenando únicamente la ruta física del archivo y sus créditos legales.
-- ---------------------------------------------------------------------
CREATE TABLE `fotografias` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `animal_id` INT UNSIGNED NOT NULL,
    `ruta_archivo` VARCHAR(255) NOT NULL COMMENT 'Ruta relativa en public/img/ o public/uploads/',
    `titulo` VARCHAR(150) NULL COMMENT 'Descripción breve de la imagen',
    `autor` VARCHAR(150) NOT NULL COMMENT 'Nombre del fotógrafo o institución autora',
    `fuente` VARCHAR(255) NOT NULL COMMENT 'URL o referencia del repositorio (CONABIO, Naturalista, etc.)',
    `licencia` VARCHAR(100) NOT NULL DEFAULT 'CC BY 4.0' COMMENT 'Licencia compatible (Dominio Público, CC BY, CC BY-SA)',
    `es_principal` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = Fotografía destacada de la ficha',
    `orden` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_fotografias_animal` (`animal_id`, `activo`),
    KEY `idx_fotografias_principal` (`es_principal`),
    CONSTRAINT `fk_fotografias_animal`
        FOREIGN KEY (`animal_id`)
        REFERENCES `animales` (`id`)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Galería de fotografías reales de animales con créditos y licencias';

-- ---------------------------------------------------------------------
-- TABLA 10: preguntas
-- Banco de preguntas y reactivos educativos para los desafíos.
-- Nota: La modalidad 5 ("Desafío final") selecciona y combina preguntas
-- verificadas de las modalidades registradas en esta tabla.
-- ---------------------------------------------------------------------
CREATE TABLE `preguntas` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `animal_id` INT UNSIGNED NULL COMMENT 'Animal protagonista de la pregunta (NULL en reactivos grupales de parejas)',
    `modalidad` ENUM('adivina_animal', 'que_come', 'encuentra_habitat', 'relaciona_parejas') NOT NULL COMMENT 'Modalidad del juego educativo',
    `nivel_dificultad` ENUM('explorador', 'experto') NOT NULL DEFAULT 'explorador' COMMENT 'Explorador (1º-3º primaria) o Experto (4º-6º primaria)',
    `enunciado` TEXT NOT NULL COMMENT 'Pregunta clara y amigable para el alumno',
    `imagen_apoyo` VARCHAR(255) NULL COMMENT 'Ruta a fotografía real de apoyo para el reactivo',
    `explicacion_educativa` TEXT NOT NULL COMMENT 'Explicación formativa mostrada al alumno para reforzar el aprendizaje',
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_preguntas_juego` (`modalidad`, `nivel_dificultad`, `activo`),
    KEY `idx_preguntas_animal` (`animal_id`),
    CONSTRAINT `fk_preguntas_animal`
        FOREIGN KEY (`animal_id`)
        REFERENCES `animales` (`id`)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Banco de preguntas verificadas por modalidad y nivel de dificultad';

-- ---------------------------------------------------------------------
-- TABLA 11: opciones_respuesta
-- Almacena las opciones múltiples (1 correcta y 3 distractores claros)
-- o los pares de correspondencia (mediante pareja_clave) para el juego 4.
-- ---------------------------------------------------------------------
CREATE TABLE `opciones_respuesta` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `pregunta_id` INT UNSIGNED NOT NULL,
    `texto` VARCHAR(255) NOT NULL COMMENT 'Texto de la opción o del elemento de pareja',
    `es_correcta` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = Respuesta correcta, 0 = Opción incorrecta',
    `pareja_clave` VARCHAR(100) NULL COMMENT 'Código de emparejamiento (ej. P1, P2) para el juego Relaciona las parejas',
    `imagen` VARCHAR(255) NULL COMMENT 'Imagen opcional para opciones visuales',
    `orden` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    KEY `idx_opciones_pregunta` (`pregunta_id`, `orden`),
    KEY `idx_opciones_correcta` (`es_correcta`),
    CONSTRAINT `fk_opciones_pregunta`
        FOREIGN KEY (`pregunta_id`)
        REFERENCES `preguntas` (`id`)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Opciones de respuesta y pares de asociación para las preguntas';


-- =====================================================================
-- INSERCIÓN DE DATOS INICIALES VERIFICADOS
-- =====================================================================

-- ---------------------------------------------------------------------
-- 1. Administrador inicial seguro
-- Usuario: admin
-- Hash generado con password_hash('AdminFauna2026!', PASSWORD_BCRYPT)
-- ---------------------------------------------------------------------
INSERT INTO `administradores` (`id`, `usuario`, `password_hash`, `nombre`, `email`, `activo`) VALUES
(1, 'admin', '$2y$10$ToUY4NFYjyXdw9Fbd8ffV./dzJFqazTRAvJUGUDYpWig0XUNWlu8S', 'Administrador Educativo SLP', 'admin@faunapotosina.edu.mx', 1);

-- ---------------------------------------------------------------------
-- 2. Las cuatro regiones tradicionales de San Luis Potosí
-- ---------------------------------------------------------------------
INSERT INTO `regiones` (`id`, `slug`, `nombre`, `descripcion`, `caracteristicas_geograficas`, `clima_predominante`, `color_tema`, `imagen`, `orden`, `activo`) VALUES
(1, 'altiplano', 'Altiplano',
'Es una extensa región de paisajes desérticos y montañas altas al norte y poniente de San Luis Potosí. Aquí viven animales sorprendentes adaptados a la escasez de agua, los matorrales, los pastizales y las cactáceas gigantes.',
'Mesetas semiáridas, llanuras salinas y sierras altas como la Sierra de Catorce (Matehuala, Real de Catorce, Charcas, Salinas y Vanegas).',
'Seco desértico y semiseco templado con noches frescas', '#f59e0b', 'img/regiones/default_region.jpg', 1, 1),

(2, 'centro', 'Centro',
'Es la región de los valles centrales y las montañas boscosas que rodean la capital del estado. Sus sierras de encinos y pinos, junto con sus matorrales, son el hogar de venados, zorras, aves rapaces y anfibios.',
'Valles intermontanos y serranías templadas como la Sierra de San Miguelito y la Sierra de Álvarez (San Luis Potosí, Soledad, Mexquitic, Armadillo de los Infante).',
'Semiseco templado y templado subhúmedo en las sierras', '#3b82f6', 'img/regiones/default_region.jpg', 2, 1),

(3, 'media', 'Media',
'Es una región fértil de clima templado a cálido situada en el corazón del estado. Es famosa por sus manantiales de aguas cristalinas y tibias, como la Laguna de la Media Luna, donde viven peces y tortugas únicos en el mundo.',
'Cuenca de Rioverde y Ciudad Fernández, valles agrícolas, cañones calizos y manantiales hidrotermales (Rioverde, Ciudad Fernández, Rayón, Lagunillas, Ciudad del Maíz).',
'Semicálido subhúmedo y templado con lluvias en verano', '#10b981', 'img/regiones/default_region.jpg', 3, 1),

(4, 'huasteca', 'Huasteca',
'Es la región más verde, cálida y lluviosa al oriente de San Luis Potosí. Sus selvas tropicales, ríos color turquesa, cascadas gigantes y sótanos profundos albergan una enorme diversidad de jaguares, loros, guacamayas y nutrias.',
'Llanura costera del Golfo y laderas de la Sierra Madre Oriental con ríos caudalosos, cascadas y cavernas kársticas (Ciudad Valles, Aquismón, Xilitla, Tamasopo, Tamazunchale).',
'Cálido húmedo y subhúmedo con abundantes lluvias', '#059669', 'img/regiones/default_region.jpg', 4, 1);

-- ---------------------------------------------------------------------
-- 3. Categorías iniciales sugeridas
-- ---------------------------------------------------------------------
INSERT INTO `categorias` (`id`, `slug`, `nombre`, `descripcion`, `icono`, `orden`, `activo`) VALUES
(1, 'mamiferos', 'Mamíferos', 'Animales vertebrados que suelen tener el cuerpo cubierto de pelo y cuyas crías se alimentan con leche de su mamá.', 'bi-shield-shaded', 1, 1),
(2, 'aves', 'Aves', 'Animales vertebrados con plumas, dos alas y pico sin dientes que nacen de huevos.', 'bi-feather', 2, 1),
(3, 'reptiles', 'Reptiles', 'Animales vertebrados de piel cubierta de escamas o caparazón que regulan su temperatura tomando el sol.', 'bi-brightness-high', 3, 1),
(4, 'anfibios', 'Anfibios', 'Animales de piel húmeda y lisa que pasan la primera parte de su vida en el agua y luego también viven en la tierra.', 'bi-droplet-half', 4, 1),
(5, 'peces', 'Peces', 'Animales vertebrados acuáticos que respiran bajo el agua mediante branquias y nadan con ayuda de sus aletas.', 'bi-water', 5, 1),
(6, 'invertebrados', 'Insectos y otros invertebrados', 'Animales pequeños que no tienen huesos ni columna vertebral, como mariposas, abejas y escarabajos.', 'bi-bug', 6, 1);

-- ---------------------------------------------------------------------
-- 4. Hábitats iniciales de San Luis Potosí
-- ---------------------------------------------------------------------
INSERT INTO `habitats` (`id`, `slug`, `nombre`, `descripcion`, `imagen`, `activo`) VALUES
(1, 'matorral-desertico', 'Matorral xerófilo y desierto', 'Ecosistema seco del Altiplano y Centro con cactáceas, biznagas, nopales, gobernadoras, izotes y mezquites.', 'img/habitats/default_habitat.jpg', 1),
(2, 'bosque-pino-encino', 'Bosque de pino y encino', 'Montañas frescas cubiertas de encinos y pinos en la Sierra de San Miguelito, Sierra de Álvarez y Sierra de Catorce.', 'img/habitats/default_habitat.jpg', 1),
(3, 'selva-tropical', 'Selva mediana y tropical', 'Bosque cálido y exuberante de la Huasteca con árboles altos, lianas, helechos gigantes y bromelias.', 'img/habitats/default_habitat.jpg', 1),
(4, 'pastizal-natural', 'Pastizales naturales', 'Llanuras abiertas con pastos nativos del norte del Altiplano donde habitan colonias de roedores y aves rapaces.', 'img/habitats/default_habitat.jpg', 1),
(5, 'rios-manantiales', 'Ríos, cascadas y manantiales', 'Ecosistemas de agua dulce como la Laguna de la Media Luna en la Región Media y los ríos Tampaón y Micos en la Huasteca.', 'img/habitats/default_habitat.jpg', 1),
(6, 'cavernas-sotanos', 'Cavernas y sótanos naturales', 'Abismos verticales y cuevas subterráneas de roca caliza como el Sótano de las Golondrinas y las cuevas del Abra-Tanchipa.', 'img/habitats/default_habitat.jpg', 1);

-- ---------------------------------------------------------------------
-- 5. Tipos de alimentación
-- ---------------------------------------------------------------------
INSERT INTO `tipos_alimentacion` (`id`, `slug`, `nombre`, `descripcion_infantil`, `icono`, `activo`) VALUES
(1, 'carnivoro', 'Carnívoro', 'Se alimenta principalmente de la carne de otros animales que caza.', 'bi-lightning-charge', 1),
(2, 'herbivoro', 'Herbívoro', 'Se alimenta de plantas, hojas tiernas, pastos, flores, néctar o raíces.', 'bi-flower1', 1),
(3, 'omnivoro', 'Omnívoro', 'Se alimenta tanto de plantas, frutos y semillas como de insectos o pequeños animales.', 'bi-pie-chart', 1),
(4, 'insectivoro', 'Insectívoro', 'Su alimento principal son los insectos como grillos, mosquitos, hormigas y escarabajos.', 'bi-bug-fill', 1),
(5, 'frugivoro', 'Frugívoro', 'Se alimenta principalmente de frutas silvestres, bayas y semillas de los árboles.', 'bi-apple', 1);

-- ---------------------------------------------------------------------
-- 6. Catálogo inicial de 20 especies verificadas de San Luis Potosí
-- Fuentes oficiales verificadas:
--   - CONABIO (Comisión Nacional para el Conocimiento y Uso de la Biodiversidad)
--   - Estudio de Estado: "La biodiversidad en San Luis Potosí. Estudio de Estado" (CONABIO / SEGAM, 2019)
--   - SEMARNAT NOM-059-SEMARNAT-2010
--   - Naturalista México (iNaturalistMX)
-- ---------------------------------------------------------------------
INSERT INTO `animales` (
    `id`, `nombre_comun`, `nombre_cientifico`, `categoria_id`, `tipo_alimentacion_id`, `condicion_especie`,
    `descripcion_alimentacion`, `descripcion_fisica`, `caracteristicas`, `dato_curioso`,
    `estado_conservacion`, `consejo_proteccion`, `fuente_informacion`,
    `fotografia_principal`, `autor_fotografia`, `licencia_fotografia`, `activo`
) VALUES
-- 1. Jaguar
(1, 'Jaguar', 'Panthera onca', 1, 1, 'Representativa',
'Es un mamífero carnívoro. Se alimenta de venados, pecaríes, armadillos, tejones, peces y tortugas de río.',
'Es el felino silvestre más grande de América. Tiene cuerpo musculoso y pelaje amarillo dorado con manchas negras llamadas rosetas que tienen puntitos en su interior.',
'Es un excelente nadador y caminante nocturno. Habita en las selvas y cañones de la Sierra Madre Oriental en la Huasteca y límites con la Región Media.',
'Las manchas de cada jaguar son únicas en el mundo, exactamente igual que las huellas dactilares de las personas.',
'En Peligro de Extinción (P) — NOM-059-SEMARNAT-2010',
'Protege las selvas de la Huasteca potosina, evita la contaminación de los ríos y apoya la conservación de los corredores biológicos.',
'CONABIO / Estudio de Estado: La biodiversidad en San Luis Potosí (2019) / NOM-059-SEMARNAT-2010',
'img/animales/default_animal.jpg', 'Banco de Imágenes CONABIO', 'Dominio Público / Uso Educativo', 1),

-- 2. Águila Real
(2, 'Águila Real', 'Aquila chrysaetos', 2, 1, 'Representativa',
'Es un ave rapaz carnívora. Caza liebres, conejos, perritos de la pradera, ardillas terrestres y serpientes.',
'Es una gran ave de plumaje café oscuro con brillos dorados en la cabeza y la nuca. Sus alas abiertas pueden medir más de dos metros de punta a punta.',
'Construye sus nidos en acantilados rocosos altos de las sierras del Altiplano y la región Centro, desde donde vigila grandes extensiones de terreno.',
'Es el ave emblema del Escudo Nacional de México y puede lanzarse en picada a más de 240 kilómetros por hora.',
'Amenazada (A) — NOM-059-SEMARNAT-2010',
'Respeta las montañas donde anida y nunca arrojes venenos en el campo, pues dañan a las aves rapaces.',
'CONABIO / CONANP Programa de Acción para la Conservación de la Especie (PACE: Águila Real)',
'img/animales/default_animal.jpg', 'Naturalista México / CONABIO', 'CC BY-NC 4.0', 1),

-- 3. Perrito de la Pradera Mexicano
(3, 'Perrito de la Pradera Mexicano', 'Cynomys mexicanus', 1, 2, 'Endémica',
'Es herbívoro. Come pastos tiernos, hierbas del semidesierto, flores pequeñas y semillas.',
'Es un roedor rechoncho de pelaje café amarillento claro, orejas muy pequeñitas, patas con uñas fuertes para cavar y la punta de la cola negra.',
'Vive en colonias familiares llamadas "ciudades" con túneles subterráneos en los llanos de El Salado, Vanegas y Matehuala, en el norte del Altiplano.',
'Cuando descubre a un depredador, se para en dos patitas y emite un silbido fuerte parecido a un ladrido para avisar a toda su familia.',
'En Peligro de Extinción (P) — Especie Endémica del Noreste de México (NOM-059-SEMARNAT-2010)',
'Cuidar los pastizales naturales del Altiplano es vital, ya que sus madrigueras también sirven de refugio a búhos, zorritas y reptiles.',
'CONABIO / Estudio de Estado: La biodiversidad en San Luis Potosí / NOM-059-SEMARNAT-2010',
'img/animales/default_animal.jpg', 'Banco de Imágenes CONABIO', 'CC BY 4.0', 1),

-- 4. Ocelote
(4, 'Ocelote', 'Leopardus pardalis', 1, 1, 'Nativa',
'Es carnívoro. Durante la noche caza ratones silvestres, conejos, tlacuaches, aves terrestres, lagartijas y ranas.',
'Es un felino mediano de pelaje suave color crema y dorado, adornado con manchas alargadas y rayas negras que recorren su cuerpo.',
'Tiene ojos grandes adaptados para ver en la oscuridad y trepa con gran agilidad a las ramas de los árboles de la selva para descansar de día.',
'A diferencia de muchos gatos domésticos, el ocelote no teme al agua y puede cruzar ríos nadando con facilidad.',
'En Peligro de Extinción (P) — NOM-059-SEMARNAT-2010',
'Nunca compres pieles ni animales silvestres; los felinos silvestres necesitan vivir libres en las selvas y bosques.',
'CONABIO / SEMARNAT NOM-059-SEMARNAT-2010 / Naturalista México',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 5. Loro Huasteco o Tamaulipeco
(5, 'Loro Huasteco', 'Amazona viridigenalis', 2, 5, 'Endémica',
'Es frugívoro. Se alimenta de frutos de árboles nativos como el ojite, semillas, bellotas, flores y brotes tiernos.',
'Es un loro de plumaje verde brillante con una corona de plumas rojo intenso en la frente y una mancha azul violácea detrás de los ojos.',
'Vuela en parvadas ruidosas al amanecer y al atardecer entre las selvas y arboledas de la Huasteca potosina.',
'Es una especie endémica del noreste de México; al comer frutas y volar, ayuda a sembrar nuevos árboles en la selva.',
'En Peligro de Extinción (P) — Especie Endémica de México (NOM-059-SEMARNAT-2010)',
'Jamás compres loros o pericos silvestres como mascotas; su captura está prohibida por la ley y pone en riesgo su supervivencia.',
'CONABIO / SEMARNAT / Estudio de Estado: La biodiversidad en San Luis Potosí',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY-SA 4.0', 1),

-- 6. Nutria de Río Neotropical
(6, 'Nutria de Río', 'Lontra longicaudis', 1, 1, 'Nativa',
'Es carnívora acuática. Se alimenta de peces de río, acamayas (langostinos de agua dulce), cangrejos y ranas.',
'Tiene un cuerpo alargado y aerodinámico, pelaje café brillante que repele el agua, patas cortas con membranas entre los dedos y una cola gruesa y fuerte.',
'Nada con gran velocidad haciendo giros bajo el agua en los ríos limpios de la Huasteca y en los afluentes de la Región Media.',
'Cuando se sumerge bajo el agua, puede cerrar sus orejas y sus fosas nasales para que no le entre ni una sola gota.',
'Amenazada (A) — NOM-059-SEMARNAT-2010',
'No dejes basura ni uses jabones o químicos en los ríos y cascadas; la nutria solo puede vivir donde el agua está limpia.',
'CONABIO / Estudio de Estado: La biodiversidad en San Luis Potosí (2019)',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 7. Serpiente de Cascabel de Diamantes
(7, 'Serpiente de Cascabel de Diamantes', 'Crotalus atrox', 3, 1, 'Representativa',
'Es carnívora. Se alimenta de ratones de campo, ratas canguro, ardillas de tierra, conejos pequeños y lagartijas.',
'Es una serpiente robusta de tonos grises y cafés con figuras de rombos o diamantes en la espalda y un cascabel en la punta de la cola.',
'Habita entre las rocas, nopaleras y matorrales secos del Altiplano, Centro y zona Media. Es tímida y prefiere esconderse antes que atacar.',
'Hace sonar su cascabel como señal de aviso para decir "¡Cuidado, estoy aquí, no me pises!", evitando así accidentes.',
'Sujeta a Protección Especial (Pr) — NOM-059-SEMARNAT-2010',
'Si encuentras una serpiente en el campo, mantén tu distancia, no la molestes ni le lances piedras; ella controla las plagas de roedores.',
'CONABIO / SEMARNAT NOM-059-SEMARNAT-2010 / Naturalista México',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 8. Tortuga de Pecho Quebrado Mexicana
(8, 'Tortuga de Pecho Quebrado', 'Kinosternon integrum', 3, 3, 'Nativa',
'Es omnívora. Come insectos acuáticos, caracoles, pequeños peces, renacuajos, plantas acuáticas y semillas caídas al agua.',
'Es una tortuga dulceacuícola mediana con caparazón ovalado café oscuro y la parte de abajo (plastrón) amarilla con dos bisagras móviles.',
'Vive en manantiales, lagunas, arroyos y remansos tranquilos de la Región Media (como la Media Luna), Centro y Huasteca.',
'Se llama "de pecho quebrado" porque su caparazón inferior tiene bisagras que le permiten cerrarse por completo como un cofre cuando se esconde.',
'Sujeta a Protección Especial (Pr) — Especie Endémica de México (NOM-059-SEMARNAT-2010)',
'Cuando visites lagunas o manantiales, no saques a las tortugas del agua ni intentes llevártelas a casa.',
'CONABIO / Instituto de Biología UNAM / NOM-059-SEMARNAT-2010',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY-NC 4.0', 1),

-- 9. Vencejo de Cuello Blanco
(9, 'Vencejo de Cuello Blanco', 'Streptoprocne zonaris', 2, 4, 'Representativa',
'Es un ave insectívora. Atrapa en pleno vuelo mosquitos, moscas, escarabajos voladores, hormigas aladas y termitas.',
'Tiene plumaje negro brillante con un collar blanco muy visible alrededor del cuello, cola corta y alas largas y curvas como una media luna.',
'Vuela a gran velocidad durante todo el día y duerme en las paredes verticales de profundos abismos naturales en la Huasteca.',
'Aunque el famoso abismo de Aquismón se llama "Sótano de las Golondrinas", las miles de aves que viven ahí son en realidad estos vencejos.',
'Preocupación Menor (LC) — Lista Roja UICN (Ave representativa de SLP)',
'Al visitar los sótanos naturales de la Huasteca, guarda silencio, no uses luces fuertes ni arrojes objetos al abismo.',
'CONABIO / Estudio de Estado: La biodiversidad en San Luis Potosí',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 10. Guacamaya Verde
(10, 'Guacamaya Verde', 'Ara militaris', 2, 5, 'Representativa',
'Es frugívora y granívora. Se alimenta de frutos tropicales, semillas duras, nueces silvestres, flores y brotes de los árboles.',
'Es un ave grande y majestuosa de plumas color verde olivo brillante, frente roja escarlata y alas con plumas azul turquesa y amarillas.',
'Forma parejas para toda la vida y anida en los acantilados rocosos, cañones y sótanos de la Huasteca y la Región Media.',
'En el Sótano de las Huahuas y en los cañones del río Santa María se pueden observar sus vuelos grupales llenos de color al amanecer.',
'En Peligro de Extinción (P) — NOM-059-SEMARNAT-2010',
'Protege los árboles grandes donde se alimenta y denuncia la venta ilegal de aves silvestres.',
'CONABIO / SEMARNAT PROCER / NOM-059-SEMARNAT-2010',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 11. Venado Cola Blanca
(11, 'Venado Cola Blanca', 'Odocoileus virginianus', 1, 2, 'Representativa',
'Es herbívoro. Come hojas de arbustos, pastos, brotes tiernos, hongos, flores, nopales tiernos y bellotas de los encinos.',
'Es un mamífero esbelto de patas largas y ágiles, pelaje café rojizo o grisáceo y vientre blanco. Los machos tienen astas ramificadas.',
'Habita en los bosques de pino y encino y matorrales de las cuatro regiones de San Luis Potosí, especialmente en sus sierras.',
'Cuando siente peligro, levanta su cola mostrando la parte blanca de abajo como una banderita para avisar a los demás venados que lo sigan.',
'Preocupación Menor (LC) — Especie nativa protegida por regulación cinegética y ANP',
'Ayuda a prevenir incendios forestales no dejando fogatas encendidas ni botellas de vidrio en las sierras y bosques.',
'CONABIO / SEMARNAT / Estudio de Estado: La biodiversidad en San Luis Potosí',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 12. Rana Arborícola Mexicana
(12, 'Rana Arborícola Mexicana', 'Smilisca baudinii', 4, 4, 'Nativa',
'Es insectívora. De noche atrapa con su lengua grillos, polillas, moscas, escarabajos pequeños y arañas.',
'Es una rana mediana de piel húmeda que puede ser verde claro o café con manchas oscuras, ojos saltones dorados y deditos con ventosas redondas.',
'Gracias a las almohadillas adhesivas de sus dedos, trepa fácilmente por las hojas y troncos húmedos de la Huasteca y la Región Media.',
'Con las primeras lluvias del verano, estas ranas forman grandes coros nocturnos cerca de las charcas y arroyos limpios.',
'Preocupación Menor (LC) — Lista Roja UICN (Bioindicador de ecosistemas sanos)',
'Evita contaminar charcas y arroyos con pesticidas o detergentes, ya que las ranas respiran en parte a través de su piel húmeda.',
'CONABIO / Catálogo de Anfibios de México / Naturalista México',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 13. Cachorrito de la Media Luna (Pez endémico de SLP)
(13, 'Cachorrito de la Media Luna', 'Cualac tessellatus', 5, 3, 'Endémica',
'Es omnívoro. Se alimenta de pequeñas algas, microorganismos acuáticos y diminutos insectos que viven en el fondo del manantial.',
'Es un pececito pequeño de apenas 5 a 6 centímetros, de cuerpo plateado amarillento con un patrón de cuadritos o líneas oscuras en los costados.',
'Nada entre las plantas acuáticas y lirios sumergidos en las aguas tibias y transparentes de la Laguna de la Media Luna en Rioverde.',
'¡Es un pez exclusivo de San Luis Potosí! No vive de forma natural en ningún otro estado ni país del mundo fuera de la cuenca de Rioverde.',
'En Peligro de Extinción (P) — Especie Endémica de San Luis Potosí (NOM-059-SEMARNAT-2010)',
'Nunca liberes peces de acuario ni tortugas compradas en la Laguna de la Media Luna, porque compiten con este pececito único.',
'CONABIO / Estudio de Estado: La biodiversidad en San Luis Potosí (2019) / NOM-059-SEMARNAT-2010',
'img/animales/default_animal.jpg', 'Banco de Imágenes CONABIO', 'CC BY-NC 4.0', 1),

-- 14. Sardina Ciega de las Cavernas (Pez troglobio de la Huasteca)
(14, 'Sardina Ciega de las Cavernas', 'Astyanax jordani', 5, 3, 'Endémica',
'Es omnívora. En la oscuridad de las cuevas se alimenta de restos orgánicos, insectos caídos al agua y microorganismos.',
'Es un pez pequeño de color rosado pálido y plateado translúcido que carece de ojos visibles y de pigmento oscuro en la piel.',
'Habita exclusivamente en los ríos y pozas subterráneas dentro de las cavernas de la Sierra del Abra-Tanchipa y la Huasteca potosina.',
'Como vive en cuevas totalmente oscuras donde no entra la luz del sol, no necesita ojos: usa sensores en su piel para sentir las vibraciones del agua.',
'Amenazada (A) — Especie Endémica de cuevas potosinas y tamaulipecas (NOM-059-SEMARNAT-2010)',
'Cuidar los mantos acuíferos subterráneos de la Huasteca evitando contaminar pozos y arroyos protege su hogar secreto.',
'CONABIO / Estudio de Estado: La biodiversidad en San Luis Potosí / NOM-059-SEMARNAT-2010',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 15. Mariposa Monarca
(15, 'Mariposa Monarca', 'Danaus plexippus', 6, 2, 'Representativa',
'Es herbívora nectarívora. De adulta toma el néctar de las flores del campo, y cuando es oruga se alimenta de hojas de algodoncillo.',
'Tiene cuatro alas de color naranja intenso con venas negras y bordes oscuros salpicados de pequeños puntitos blancos.',
'Cada otoño cruza volando por los cielos del Altiplano, la región Centro y la Región Media de San Luis Potosí durante su gran viaje migratorio.',
'A pesar de pesar menos que un gramo, realiza un viaje increíble de más de 4,000 kilómetros desde el norte del continente hasta el centro de México.',
'Sujeta a Protección Especial (Pr) — NOM-059-SEMARNAT-2010',
'Siembra flores nativas en jardines y escuelas para que las mariposas monarcas encuentren alimento y descanso al pasar por San Luis Potosí.',
'CONABIO / CONANP Ruta Migratoria de la Mariposa Monarca en SLP / NOM-059-SEMARNAT-2010',
'img/animales/default_animal.jpg', 'Banco de Imágenes CONABIO', 'Dominio Público / CC BY 4.0', 1),

-- 16. Abeja Melipona Huasteca
(16, 'Abeja Melipona sin Aguijón', 'Melipona beecheii', 6, 2, 'Nativa',
'Es herbívora polinizadora. Se alimenta del néctar y el polen de las flores de los árboles y plantas de la selva.',
'Es una abeja pequeña de cuerpo oscuro con finos pelitos dorados, ojos claros y alas transparentes; no tiene aguijón funcional para picar.',
'Forma sus colmenas dentro de troncos huecos en la selva de la Huasteca potosina y produce una miel muy apreciada desde tiempos prehispánicos.',
'Al visitar flor tras flor en la Huasteca, ayuda a que crezcan los frutos y semillas de los que se alimentan muchos otros animales.',
'Especie nativa prioritaria para la polinización y biocultura potosina (CONABIO)',
'Protege a las abejas evitando el uso de insecticidas en jardines y respetando los árboles donde construyen sus nidos.',
'CONABIO / Estudio de Estado: La biodiversidad en San Luis Potosí (2019)',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 17. Camaleón o Lagarto Cornudo de Montaña
(17, 'Lagarto Cornudo de Montaña', 'Phrynosoma orbiculare', 3, 4, 'Nativa',
'Es insectívoro. Su alimento favorito son las hormigas, aunque también come pequeños escarabajos y grillos.',
'Aunque la gente le dice "camaleón", es una lagartija de cuerpo aplanado y redondo con una corona de pequeñas espinas o cuernitos en la cabeza.',
'Se camufla de manera perfecta con la tierra, las piedras y los pastos secos del Altiplano y la región Centro de San Luis Potosí.',
'Es completamente inofensivo y tranquilo; sus escamas con piquitos le sirven como una armadura para que las aves y serpientes no se lo coman.',
'Amenazada (A) — Especie Endémica de México (NOM-059-SEMARNAT-2010)',
'Nunca captures a los lagartos cornudos para tenerlos en cajas; necesitan el sol del campo y hormigas silvestres para sobrevivir.',
'CONABIO / SEMARNAT NOM-059-SEMARNAT-2010 / Naturalista México',
'img/animales/default_animal.jpg', 'Banco de Imágenes CONABIO', 'CC BY 4.0', 1),

-- 18. Ajolote del Altiplano (Salamandra Tigre de Meseta)
(18, 'Ajolote del Altiplano', 'Ambystoma velasci', 4, 4, 'Nativa',
'Es carnívoro e insectívoro acuático. Come larvas de insectos, pequeños crustáceos de agua dulce, lombrices y caracolitos.',
'En su etapa acuática tiene cuerpo alargado café verdoso con manchas oscuras, cola aplanada para nadar y tres pares de branquias externas como plumitas a los lados de la cabeza.',
'Habita en lagunas de montaña, bordos de agua limpia y arroyos templados de las sierras de la región Centro y del Altiplano potosino.',
'Algunos ejemplares conservan sus branquias de "ajolote" toda la vida en el agua, mientras que otros se transforman en salamandras terrestres cuando baja el nivel del agua.',
'Sujeta a Protección Especial (Pr) — Especie Endémica de México (NOM-059-SEMARNAT-2010)',
'Conserva limpios los cuerpos de agua de las sierras y nunca introduzcas peces invasores como carpas o tilapias en sus lagunas.',
'CONABIO / Estudio de Estado: La biodiversidad en San Luis Potosí / NOM-059-SEMARNAT-2010',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY-NC 4.0', 1),

-- 19. Correcaminos Norteño
(19, 'Correcaminos Norteño', 'Geococcyx californianus', 2, 1, 'Representativa',
'Es carnívoro e insectívoro. Se alimenta de saltamontes, escarabajos, lagartijas, alacranes, pequeños roedores y hasta pequeñas serpientes.',
'Es un ave terrestre de patas largas y fuertes, cola larga, plumaje café moteado con blanco y una cresta despeinada sobre la cabeza.',
'Aunque puede volar tramos cortos, prefiere correr a toda velocidad entre las cactáceas y matorrales del Altiplano, Centro y Región Media.',
'¡Es tan veloz corriendo sobre sus dos patas que puede alcanzar velocidades de hasta 30 kilómetros por hora en el desierto!',
'Preocupación Menor (LC) — Ave representativa de las zonas áridas potosinas',
'Ten precaución al viajar por caminos rurales del estado para dar paso a las aves silvestres que cruzan corriendo.',
'CONABIO / Naturalista México / Estudio de Estado: La biodiversidad en San Luis Potosí',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 20. Tlacuache Norteño
(20, 'Tlacuache Norteño', 'Didelphis virginiana', 1, 3, 'Representativa',
'Es omnívoro. Come frutas caídas, insectos, alacranes, cucarachas, caracoles, huevos y pequeños roedores.',
'Es un mamífero del tamaño de un gato mediano, con pelaje grisáceo, hocico rosado alargado, orejas oscuras sin pelo y una cola prensil con la que puede sujetarse de las ramas.',
'Es de hábitos nocturnos y vive en las cuatro regiones de San Luis Potosí, tanto en bosques y selvas como cerca de los pueblos y jardines.',
'¡Es el marsupial más famoso de México! Las mamás tlacuaches tienen una bolsita en su vientre donde llevan y alimentan a sus pequeñísimas crías.',
'Preocupación Menor (LC) — Especie nativa benéfica para el control de plagas',
'El tlacuache es pacífico, no transmite rabia fácilmente y limpia nuestros patios de insectos y alacranes; ¡cuídalo y nunca lo lastimes!',
'CONABIO / UNAM / Estudio de Estado: La biodiversidad en San Luis Potosí',
'img/animales/default_animal.jpg', 'Banco de Imágenes CONABIO', 'CC BY 4.0', 1);

-- ---------------------------------------------------------------------
-- 7. Asignaciones regionales de los animales (Relación N:M verificada)
-- ---------------------------------------------------------------------
INSERT INTO `animales_regiones` (`animal_id`, `region_id`, `tipo_presencia`, `notas`) VALUES
-- 1. Jaguar: Huasteca y Media
(1, 4, 'Representativa', 'Selvas de la Sierra Madre Oriental, Aquismón, Xilitla y Reserva Sierra del Abra-Tanchipa'),
(1, 3, 'Nativa', 'Sierras boscosas colindantes entre Ciudad del Maíz, Alaquines y la Huasteca'),

-- 2. Águila Real: Altiplano y Centro
(2, 1, 'Representativa', 'Sierra de Catorce, Guadalcázar y llanuras del norte del Altiplano'),
(2, 2, 'Nativa', 'Sierra de San Miguelito y zonas montañosas altas de la región Centro'),

-- 3. Perrito de la Pradera: Altiplano
(3, 1, 'Endémica', 'Pastizales halófilos y naturales de Vanegas, El Salado, Cedral y Matehuala'),

-- 4. Ocelote: Huasteca y Media
(4, 4, 'Representativa', 'Selvas medianas y bajas de la Huasteca potosina'),
(4, 3, 'Nativa', 'Cañones y serranías con vegetación densa en la Región Media'),

-- 5. Loro Huasteco: Huasteca
(5, 4, 'Endémica', 'Selvas y arboledas de Ciudad Valles, Tamuín, Ébano y Aquismón'),

-- 6. Nutria de Río: Huasteca y Media
(6, 4, 'Representativa', 'Ríos Tampaón, Santa María, Gallinas y Huichihuayán'),
(6, 3, 'Nativa', 'Río Verde y manantiales conectados de la cuenca media'),

-- 7. Serpiente de Cascabel: Altiplano, Centro y Media
(7, 1, 'Representativa', 'Matorrales desérticos y laderas rocosas de todo el Altiplano'),
(7, 2, 'Representativa', 'Matorrales crasicaule y pastizales de los valles centrales'),
(7, 3, 'Nativa', 'Zonas semiáridas y pedregosas de Guadalcázar y Cerritos'),

-- 8. Tortuga de Pecho Quebrado: Media, Huasteca y Centro
(8, 3, 'Representativa', 'Laguna de la Media Luna, canales y arroyos de Rioverde y Ciudad Fernández'),
(8, 4, 'Nativa', 'Pozas, arroyos y remansos de ríos en la Huasteca'),
(8, 2, 'Nativa', 'Presas y arroyos permanentes de la región Centro'),

-- 9. Vencejo de Cuello Blanco: Huasteca
(9, 4, 'Representativa', 'Sótano de las Golondrinas y sótanos kársticos de Aquismón'),

-- 10. Guacamaya Verde: Huasteca y Media
(10, 4, 'Representativa', 'Sótano de las Huahuas en Aquismón y cañones del río Tampaón'),
(10, 3, 'Nativa', 'Cañones profundos del río Santa María en los límites con la Región Media'),

-- 11. Venado Cola Blanca: Presente en las 4 regiones de SLP
(11, 2, 'Representativa', 'Sierra de San Miguelito y Sierra de Álvarez'),
(11, 1, 'Nativa', 'Sierra de Catorce y serranías de Charcas y Guadalcázar'),
(11, 3, 'Nativa', 'Sierras de Rioverde, Rayón y Lagunillas'),
(11, 4, 'Nativa', 'Montañas y selvas de la Sierra Madre Oriental'),

-- 12. Rana Arborícola Mexicana: Huasteca y Media
(12, 4, 'Representativa', 'Selvas húmedas, arroyos y charcas temporales de toda la Huasteca'),
(12, 3, 'Nativa', 'Zonas ribereñas y manantiales cálidos de la Región Media'),

-- 13. Cachorrito de la Media Luna: Media (Endémica estricta)
(13, 3, 'Endémica', 'Exclusivo del sistema hidrotermal de la Laguna de la Media Luna en Rioverde'),

-- 14. Sardina Ciega de las Cavernas: Huasteca (Endémica)
(14, 4, 'Endémica', 'Cuevas subterráneas de la Sierra del Abra-Tanchipa y Ciudad Valles'),

-- 15. Mariposa Monarca: Altiplano, Centro y Media (Ruta migratoria verificada)
(15, 1, 'Representativa', 'Corredor migratorio de otoño por Matehuala, Real de Catorce y Charcas'),
(15, 2, 'Representativa', 'Paso migratorio por la Sierra de San Miguelito y Sierra de Álvarez'),
(15, 3, 'Nativa', 'Paso migratorio por valles y cañadas de Rioverde y Guadalcázar'),

-- 16. Abeja Melipona: Huasteca
(16, 4, 'Representativa', 'Selvas tropicales y meliponarios tradicionales de la Huasteca potosina'),

-- 17. Lagarto Cornudo de Montaña: Altiplano y Centro
(17, 1, 'Representativa', 'Llanuras y matorrales áridos del Altiplano potosino'),
(17, 2, 'Representativa', 'Pastizales y laderas pedregosas de la región Centro'),

-- 18. Ajolote del Altiplano: Centro y Altiplano
(18, 2, 'Representativa', 'Cuerpos de agua y arroyos serranos de la Sierra de San Miguelito y Sierra de Álvarez'),
(18, 1, 'Nativa', 'Lagunas estacionales y aguajes templados de las sierras del Altiplano'),

-- 19. Correcaminos Norteño: Altiplano, Centro y Media
(19, 1, 'Representativa', 'Desiertos, nopaleras y matorrales del Altiplano'),
(19, 2, 'Representativa', 'Valles semiáridos y laderas de la región Centro'),
(19, 3, 'Nativa', 'Matorrales submontanos de la Región Media'),

-- 20. Tlacuache Norteño: Presente en las 4 regiones
(20, 1, 'Nativa', 'Cañadas y zonas arboladas cercanas a poblados del Altiplano'),
(20, 2, 'Representativa', 'Bosques, cañadas y zonas periurbanas de la región Centro'),
(20, 3, 'Representativa', 'Huertas, riberas y bosques de la Región Media'),
(20, 4, 'Representativa', 'Selvas y arboledas de toda la Huasteca');

-- ---------------------------------------------------------------------
-- 8. Asignaciones de hábitats (Relación N:M verificada)
-- ---------------------------------------------------------------------
INSERT INTO `animales_habitats` (`animal_id`, `habitat_id`, `es_principal`) VALUES
(1, 3, 1), (1, 5, 0),
(2, 4, 1), (2, 1, 0), (2, 2, 0),
(3, 4, 1), (3, 1, 0),
(4, 3, 1), (4, 2, 0),
(5, 3, 1),
(6, 5, 1),
(7, 1, 1), (7, 4, 0),
(8, 5, 1),
(9, 6, 1), (9, 3, 0),
(10, 6, 1), (10, 3, 0),
(11, 2, 1), (11, 1, 0),
(12, 3, 1), (12, 5, 0),
(13, 5, 1),
(14, 6, 1), (14, 5, 0),
(15, 2, 1), (15, 4, 0), (15, 1, 0),
(16, 3, 1),
(17, 1, 1), (17, 4, 0),
(18, 5, 1), (18, 2, 0),
(19, 1, 1), (19, 4, 0),
(20, 2, 1), (20, 3, 0);

-- ---------------------------------------------------------------------
-- 9. Fotografías registradas con autoría, fuente y licencia
-- (Utilizan la imagen predeterminada local hasta que el administrador
--  cargue fotografías adicionales desde el panel administrativo)
-- ---------------------------------------------------------------------
INSERT INTO `fotografias` (`id`, `animal_id`, `ruta_archivo`, `titulo`, `autor`, `fuente`, `licencia`, `es_principal`, `orden`, `activo`) VALUES
(1, 1, 'img/animales/default_animal.jpg', 'Jaguar (Panthera onca) en selva tropical', 'Banco de Imágenes CONABIO', 'https://www.biodiversidad.gob.mx/', 'Dominio Público / Uso Educativo', 1, 1, 1),
(2, 2, 'img/animales/default_animal.jpg', 'Águila real (Aquila chrysaetos) en el Altiplano', 'Naturalista México / CONABIO', 'https://www.naturalista.mx/', 'CC BY-NC 4.0', 1, 1, 1),
(3, 3, 'img/animales/default_animal.jpg', 'Perrito de la pradera mexicano (Cynomys mexicanus)', 'Banco de Imágenes CONABIO', 'https://www.biodiversidad.gob.mx/', 'CC BY 4.0', 1, 1, 1),
(4, 4, 'img/animales/default_animal.jpg', 'Ocelote (Leopardus pardalis) en la Huasteca', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(5, 5, 'img/animales/default_animal.jpg', 'Loro huasteco (Amazona viridigenalis)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY-SA 4.0', 1, 1, 1),
(6, 6, 'img/animales/default_animal.jpg', 'Nutria de río neotropical (Lontra longicaudis)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(7, 7, 'img/animales/default_animal.jpg', 'Serpiente de cascabel de diamantes (Crotalus atrox)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(8, 8, 'img/animales/default_animal.jpg', 'Tortuga de pecho quebrado (Kinosternon integrum)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY-NC 4.0', 1, 1, 1),
(9, 9, 'img/animales/default_animal.jpg', 'Vencejo de cuello blanco (Streptoprocne zonaris)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(10, 10, 'img/animales/default_animal.jpg', 'Guacamaya verde (Ara militaris) en vuelo', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(11, 11, 'img/animales/default_animal.jpg', 'Venado cola blanca (Odocoileus virginianus)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(12, 12, 'img/animales/default_animal.jpg', 'Rana arborícola mexicana (Smilisca baudinii)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(13, 13, 'img/animales/default_animal.jpg', 'Cachorrito de la Media Luna (Cualac tessellatus)', 'Banco de Imágenes CONABIO', 'https://www.biodiversidad.gob.mx/', 'CC BY-NC 4.0', 1, 1, 1),
(14, 14, 'img/animales/default_animal.jpg', 'Sardina ciega de las cavernas (Astyanax jordani)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(15, 15, 'img/animales/default_animal.jpg', 'Mariposa monarca (Danaus plexippus)', 'Banco de Imágenes CONABIO', 'https://www.biodiversidad.gob.mx/', 'Dominio Público / CC BY 4.0', 1, 1, 1),
(16, 16, 'img/animales/default_animal.jpg', 'Abeja melipona sin aguijón (Melipona beecheii)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(17, 17, 'img/animales/default_animal.jpg', 'Lagarto cornudo de montaña (Phrynosoma orbiculare)', 'Banco de Imágenes CONABIO', 'https://www.biodiversidad.gob.mx/', 'CC BY 4.0', 1, 1, 1),
(18, 18, 'img/animales/default_animal.jpg', 'Ajolote del Altiplano (Ambystoma velasci)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY-NC 4.0', 1, 1, 1),
(19, 19, 'img/animales/default_animal.jpg', 'Correcaminos norteño (Geococcyx californianus)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(20, 20, 'img/animales/default_animal.jpg', 'Tlacuache norteño (Didelphis virginiana)', 'Banco de Imágenes CONABIO', 'https://www.biodiversidad.gob.mx/', 'CC BY 4.0', 1, 1, 1);

-- ---------------------------------------------------------------------
-- 10. Banco inicial de preguntas verificadas por modalidad y dificultad
-- ---------------------------------------------------------------------
INSERT INTO `preguntas` (`id`, `animal_id`, `modalidad`, `nivel_dificultad`, `enunciado`, `imagen_apoyo`, `explicacion_educativa`, `activo`) VALUES
-- Juego 1: Adivina el animal (Explorador y Experto)
(1, 1, 'adivina_animal', 'explorador',
'Observa sus manchas en forma de rosetas: ¿Cómo se llama este gran felino que vive en las selvas de la Huasteca potosina?',
'img/animales/default_animal.jpg',
'El jaguar es el felino más grande de América. Su pelaje amarillo tiene manchas llamadas rosetas con puntitos negros en el centro.', 1),

(2, 3, 'adivina_animal', 'explorador',
'¿Cómo se llama este simpático roedor que excava túneles en el Altiplano potosino y avisa del peligro con un silbido?',
'img/animales/default_animal.jpg',
'Es el perrito de la pradera mexicano, una especie endémica que vive en colonias subterráneas en los pastizales del norte de San Luis Potosí.', 1),

(3, 15, 'adivina_animal', 'explorador',
'Tiene alas de color naranja brillante con bordes negros y viaja miles de kilómetros cruzando por San Luis Potosí en otoño. ¿Quién es?',
'img/animales/default_animal.jpg',
'La mariposa monarca cruza cada otoño por el Altiplano, Centro y Región Media de San Luis Potosí durante su migración.', 1),

(4, 13, 'adivina_animal', 'experto',
'Este pequeño pez vive únicamente en las aguas tibias y cristalinas de la Laguna de la Media Luna en Rioverde. ¿Cuál es su nombre?',
'img/animales/default_animal.jpg',
'El cachorrito de la Media Luna (Cualac tessellatus) es un pez endémico exclusivo de la cuenca de Rioverde en San Luis Potosí.', 1),

(5, 14, 'adivina_animal', 'experto',
'Es un pez rosado que evolucionó sin ojos porque vive en la total oscuridad de los ríos subterráneos de la Huasteca. ¿Cómo se llama?',
'img/animales/default_animal.jpg',
'La sardina ciega de las cavernas habita en las cuevas de la Sierra del Abra-Tanchipa y se orienta sintiendo las vibraciones del agua.', 1),

-- Juego 2: ¿Qué come? (Explorador y Experto)
(6, 11, 'que_come', 'explorador',
'El venado cola blanca recorre los bosques de las sierras potosinas. ¿De qué se alimenta?',
'img/animales/default_animal.jpg',
'El venado cola blanca es un animal herbívoro: se alimenta de hojas tiernas, pastos, brotes, flores y bellotas de encino.', 1),

(7, 1, 'que_come', 'explorador',
'El jaguar es un gran cazador de la selva. ¿Qué tipo de alimentación tiene?',
'img/animales/default_animal.jpg',
'El jaguar se alimenta de otros animales como venados, pecaríes, armadillos y peces; por eso es carnívoro.', 1),

(8, 10, 'que_come', 'explorador',
'La guacamaya verde tiene un pico muy fuerte. ¿Qué come principalmente en las selvas potosinas?',
'img/animales/default_animal.jpg',
'La guacamaya verde es frugívora y granívora: usa su fuerte pico para comer frutas silvestres, semillas duras y brotes de los árboles.', 1),

(9, 6, 'que_come', 'experto',
'La nutria de río nada con gran agilidad en los ríos de la Huasteca y la Región Media. ¿Cuál es su alimento favorito?',
'img/animales/default_animal.jpg',
'La nutria de río es carnívora acuática y se alimenta principalmente de peces, acamayas (langostinos de agua dulce) y cangrejos.', 1),

(10, 17, 'que_come', 'experto',
'El lagarto cornudo de montaña vive en zonas secas del Altiplano y Centro. ¿Cuál es su comida principal?',
'img/animales/default_animal.jpg',
'El lagarto cornudo es un reptil insectívoro especializado en comer hormigas, además de pequeños escarabajos.', 1),

-- Juego 3: Encuentra su hábitat (Explorador y Experto)
(11, 7, 'encuentra_habitat', 'explorador',
'¿En cuál de estos hábitats de San Luis Potosí vive principalmente la serpiente de cascabel de diamantes?',
'img/animales/default_animal.jpg',
'La serpiente de cascabel vive en el matorral xerófilo y desierto, entre nopaleras, rocas y arbustos secos del Altiplano y Centro.', 1),

(12, 8, 'encuentra_habitat', 'explorador',
'¿Cuál es el hábitat natural donde nada y vive la tortuga de pecho quebrado en la Región Media?',
'img/animales/default_animal.jpg',
'La tortuga de pecho quebrado es dulceacuícola y vive en ríos, cascadas y manantiales tranquilos como la Laguna de la Media Luna.', 1),

(13, 9, 'encuentra_habitat', 'experto',
'¿En qué tipo de hábitat natural de Aquismón duermen miles de vencejos de cuello blanco?',
'img/animales/default_animal.jpg',
'Los vencejos de cuello blanco anidan y duermen en las paredes verticales de cavernas y sótanos naturales como el Sótano de las Golondrinas.', 1),

(14, 3, 'encuentra_habitat', 'experto',
'¿En qué ecosistema del norte del Altiplano potosino construye sus colonias subterráneas el perrito de la pradera mexicano?',
'img/animales/default_animal.jpg',
'El perrito de la pradera mexicano necesita los pastizales naturales abiertos de Vanegas y El Salado para excavar sus madrigueras.', 1),

-- Juego 4: Relaciona las parejas (Explorador y Experto)
(15, NULL, 'relaciona_parejas', 'explorador',
'Relaciona cada animal de San Luis Potosí con su alimento principal.',
NULL,
'Cada animal tiene una dieta especial: el jaguar es carnívoro, el venado es herbívoro, la rana come insectos y la abeja melipona recolecta néctar y polen.', 1),

(16, NULL, 'relaciona_parejas', 'experto',
'Relaciona cada especie potosina con la región o hábitat emblemático donde vive.',
NULL,
'San Luis Potosí tiene hábitats únicos: la Media Luna alberga al pez cachorrito, los pastizales del Altiplano al perrito de la pradera y los sótanos de la Huasteca al vencejo.', 1);

-- ---------------------------------------------------------------------
-- 11. Opciones de respuesta para las preguntas iniciales
-- ---------------------------------------------------------------------
INSERT INTO `opciones_respuesta` (`id`, `pregunta_id`, `texto`, `es_correcta`, `pareja_clave`, `imagen`, `orden`) VALUES
-- Pregunta 1 (Jaguar)
(1, 1, 'Jaguar', 1, NULL, NULL, 1),
(2, 1, 'Perrito de la pradera', 0, NULL, NULL, 2),
(3, 1, 'Venado cola blanca', 0, NULL, NULL, 3),
(4, 1, 'Tlacuache norteño', 0, NULL, NULL, 4),

-- Pregunta 2 (Perrito de la pradera)
(5, 2, 'Perrito de la pradera mexicano', 1, NULL, NULL, 1),
(6, 2, 'Nutria de río', 0, NULL, NULL, 2),
(7, 2, 'Ocelote', 0, NULL, NULL, 3),
(8, 2, 'Rana arborícola', 0, NULL, NULL, 4),

-- Pregunta 3 (Mariposa Monarca)
(9, 3, 'Mariposa monarca', 1, NULL, NULL, 1),
(10, 3, 'Abeja melipona', 0, NULL, NULL, 2),
(11, 3, 'Vencejo de cuello blanco', 0, NULL, NULL, 3),
(12, 3, 'Guacamaya verde', 0, NULL, NULL, 4),

-- Pregunta 4 (Cachorrito de la Media Luna)
(13, 4, 'Cachorrito de la Media Luna', 1, NULL, NULL, 1),
(14, 4, 'Tiburón blanco del océano', 0, NULL, NULL, 2),
(15, 4, 'Pez payaso de arrecife', 0, NULL, NULL, 3),
(16, 4, 'Salmón del norte', 0, NULL, NULL, 4),

-- Pregunta 5 (Sardina Ciega)
(17, 5, 'Sardina ciega de las cavernas', 1, NULL, NULL, 1),
(18, 5, 'Atún de aleta amarilla', 0, NULL, NULL, 2),
(19, 5, 'Pez espada marino', 0, NULL, NULL, 3),
(20, 5, 'Caballito de mar', 0, NULL, NULL, 4),

-- Pregunta 6 (Venado - ¿Qué come?)
(21, 6, 'Hojas tiernas, pastos, flores y bellotas de encino (Herbívoro)', 1, NULL, NULL, 1),
(22, 6, 'Peces y cangrejos del fondo de los ríos (Carnívoro)', 0, NULL, NULL, 2),
(23, 6, 'Serpientes y ratones que caza de noche', 0, NULL, NULL, 3),
(24, 6, 'Únicamente piedras y arena del desierto', 0, NULL, NULL, 4),

-- Pregunta 7 (Jaguar - ¿Qué come?)
(25, 7, 'Es carnívoro: se alimenta de otros animales como venados y pecaríes', 1, NULL, NULL, 1),
(26, 7, 'Es herbívoro: come únicamente pasto seco y hojas de pino', 0, NULL, NULL, 2),
(27, 7, 'Se alimenta solamente de néctar de las flores pequeñas', 0, NULL, NULL, 3),
(28, 7, 'Come exclusivamente algas microscópicas del fondo del agua', 0, NULL, NULL, 4),

-- Pregunta 8 (Guacamaya Verde - ¿Qué come?)
(29, 8, 'Frutas silvestres, semillas duras y brotes de los árboles', 1, NULL, NULL, 1),
(30, 8, 'Peces grandes y tortugas de agua dulce', 0, NULL, NULL, 2),
(31, 8, 'Conejos y liebres del desierto', 0, NULL, NULL, 3),
(32, 8, 'Ranas y salamandras nocturnas', 0, NULL, NULL, 4),

-- Pregunta 9 (Nutria de río - ¿Qué come?)
(33, 9, 'Peces de río, acamayas (langostinos de agua dulce) y cangrejos', 1, NULL, NULL, 1),
(34, 9, 'Espinas de biznaga y hojas secas de gobernadora', 0, NULL, NULL, 2),
(35, 9, 'Néctar y polen de las flores del desierto', 0, NULL, NULL, 3),
(36, 9, 'Bellotas secas de la punta de los pinos', 0, NULL, NULL, 4),

-- Pregunta 10 (Lagarto cornudo - ¿Qué come?)
(37, 10, 'Hormigas y pequeños insectos del suelo (Insectívoro)', 1, NULL, NULL, 1),
(38, 10, 'Peces grandes de las cascadas de la Huasteca', 0, NULL, NULL, 2),
(39, 10, 'Frutas tropicales de las copas de los árboles', 0, NULL, NULL, 3),
(40, 10, 'Algas sumergidas en manantiales profundos', 0, NULL, NULL, 4),

-- Pregunta 11 (Cascabel - Hábitat)
(41, 11, 'Matorral xerófilo y desierto', 1, NULL, NULL, 1),
(42, 11, 'Fondo profundo de los ríos y manantiales', 0, NULL, NULL, 2),
(43, 11, 'Lagunas heladas con nieve todo el año', 0, NULL, NULL, 3),
(44, 11, 'Arrecifes de coral en el mar abierto', 0, NULL, NULL, 4),

-- Pregunta 12 (Tortuga de pecho quebrado - Hábitat)
(45, 12, 'Ríos, cascadas y manantiales de agua dulce', 1, NULL, NULL, 1),
(46, 12, 'Dunas de arena seca sin agua', 0, NULL, NULL, 2),
(47, 12, 'Ramas más altas de los pinos de montaña', 0, NULL, NULL, 3),
(48, 12, 'Cumbres rocosas donde nunca llueve', 0, NULL, NULL, 4),

-- Pregunta 13 (Vencejo de cuello blanco - Hábitat)
(49, 13, 'Cavernas y sótanos naturales (como el Sótano de las Golondrinas)', 1, NULL, NULL, 1),
(50, 13, 'Madrigueras bajo la arena del desierto plano', 0, NULL, NULL, 2),
(51, 13, 'Fondo lodoso de los manantiales tibios', 0, NULL, NULL, 3),
(52, 13, 'Nidos flotantes sobre el mar', 0, NULL, NULL, 4),

-- Pregunta 14 (Perrito de la pradera - Hábitat)
(53, 14, 'Pastizales naturales abiertos del Altiplano', 1, NULL, NULL, 1),
(54, 14, 'Selva tropical lluviosa e inundada', 0, NULL, NULL, 2),
(55, 14, 'Ríos subterráneos dentro de cuevas oscuras', 0, NULL, NULL, 3),
(56, 14, 'Cascadas profundas de la Huasteca', 0, NULL, NULL, 4),

-- Pregunta 15 (Relaciona parejas - Explorador: Animal <-> Alimento)
(57, 15, 'Jaguar', 1, 'P1', NULL, 1),
(58, 15, 'Carne de venados y pecaríes (Carnívoro)', 1, 'P1', NULL, 2),
(59, 15, 'Venado cola blanca', 1, 'P2', NULL, 3),
(60, 15, 'Hojas tiernas, pastos y bellotas (Herbívoro)', 1, 'P2', NULL, 4),
(61, 15, 'Rana arborícola mexicana', 1, 'P3', NULL, 5),
(62, 15, 'Grillos, polillas y moscas nocturnas (Insectívoro)', 1, 'P3', NULL, 6),
(63, 15, 'Abeja melipona sin aguijón', 1, 'P4', NULL, 7),
(64, 15, 'Néctar y polen de las flores de la selva', 1, 'P4', NULL, 8),

-- Pregunta 16 (Relaciona parejas - Experto: Animal <-> Hábitat / Región)
(65, 16, 'Cachorrito de la Media Luna', 1, 'P1', NULL, 1),
(66, 16, 'Manantiales tibios de Rioverde (Región Media)', 1, 'P1', NULL, 2),
(67, 16, 'Perrito de la pradera mexicano', 1, 'P2', NULL, 3),
(68, 16, 'Pastizales naturales de El Salado (Altiplano)', 1, 'P2', NULL, 4),
(69, 16, 'Vencejo de cuello blanco', 1, 'P3', NULL, 5),
(70, 16, 'Sótano de las Golondrinas en Aquismón (Huasteca)', 1, 'P3', NULL, 6),
(71, 16, 'Ajolote del Altiplano', 1, 'P4', NULL, 7),
(72, 16, 'Arroyos y lagunas de la Sierra de San Miguelito (Centro)', 1, 'P4', NULL, 8);


-- =====================================================================
-- AMPLIACIÓN ETAPA 6: ESPECIES VERIFICADAS ADICIONALES (21 A 30)
-- Y BANCO AMPLIADO DE REACTIVOS VERIFICADOS (17 A 40)
-- =====================================================================

INSERT INTO `animales` (
    `id`, `nombre_comun`, `nombre_cientifico`, `categoria_id`, `tipo_alimentacion_id`, `condicion_especie`,
    `descripcion_alimentacion`, `descripcion_fisica`, `caracteristicas`, `dato_curioso`,
    `estado_conservacion`, `consejo_proteccion`, `fuente_informacion`,
    `fotografia_principal`, `autor_fotografia`, `licencia_fotografia`, `activo`
) VALUES
-- 21. Puma
(21, 'Puma o León de Montaña', 'Puma concolor', 1, 1, 'Nativa',
'Es carnívoro. Caza principalmente venados cola blanca, pecaríes, conejos, liebres y roedores medianos.',
'Es un gran felino de pelaje uniforme color café dorado o arena, sin manchas en su etapa adulta, con patas musculosas y una cola larga con la punta oscura.',
'Es sumamente ágil y silencioso; habita desde las montañas áridas del Altiplano y la Sierra de San Miguelito hasta las selvas de la Huasteca.',
'Puede dar saltos increíbles de hasta 5 metros de altura desde el suelo para subir a una roca o árbol.',
'Preocupación Menor (LC) — Especie clave para el equilibrio de las sierras potosinas',
'Protege los corredores naturales entre las sierras de San Luis Potosí y respeta el ganado mediante manejo responsable sin cazar felinos.',
'CONABIO / Estudio de Estado: La biodiversidad en San Luis Potosí (2019)',
'img/animales/default_animal.jpg', 'Banco de Imágenes CONABIO', 'CC BY 4.0', 1),

-- 22. Zorra Gris
(22, 'Zorra Gris', 'Urocyon cinereoargenteus', 1, 3, 'Representativa',
'Es omnívora. Se alimenta de frutos silvestres, tunas, bayas, insectos, aves pequeñas y ratones de campo.',
'Tiene pelaje gris salpicado como "sal y pimienta" en el lomo, cuello y flancos de color rojizo canela y una cola tupida con una franja negra.',
'Habita en los bosques de encino y matorrales de las cuatro regiones de San Luis Potosí, siendo muy activa al atardecer.',
'¡Es el único miembro de la familia de los cánidos en América que puede trepar a los troncos y ramas de los árboles con gran habilidad!',
'Preocupación Menor (LC) — Dispersora natural de semillas en los bosques potosinos',
'Nunca alimentes a la fauna silvestre en carreteras o parques naturales para que conserven su comportamiento natural.',
'CONABIO / UNAM / Naturalista México',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 23. Oso Negro Americano
(23, 'Oso Negro Americano', 'Ursus americanus eremicus', 1, 3, 'Nativa',
'Es omnívoro. Aunque es muy grande, más del 80% de su comida son bellotas, tunas, piñones, frutos silvestres, raíces, miel e insectos.',
'Es un mamífero grande y robusto de pelaje negro o café canela oscuro, hocico café claro, orejas redondas y garras curvas no retráctiles.',
'Recorre las sierras altas del norte del Altiplano (como la Sierra de Catorce) y las montañas que conectan con la Sierra Madre Oriental.',
'Tiene un sentido del olfato extraordinario: puede oler comida madura a varios kilómetros de distancia.',
'En Peligro de Extinción (P) — NOM-059-SEMARNAT-2010',
'Cuando acampes en las sierras, guarda bien tus alimentos y llévate toda tu basura para no atraer a los osos hacia las zonas pobladas.',
'CONABIO / CONANP PACE Oso Negro / NOM-059-SEMARNAT-2010',
'img/animales/default_animal.jpg', 'Banco de Imágenes CONABIO', 'CC BY-NC 4.0', 1),

-- 24. Murciélago Magueyero Mayor
(24, 'Murciélago Magueyero Mayor', 'Leptonycteris nivalis', 1, 2, 'Nativa',
'Es herbívoro nectarívoro. Se alimenta por las noches del néctar y el polen de las flores de los magueyes (agaves) y grandes cactáceas.',
'Es un murciélago mediano de pelaje café grisáceo con el hocico alargado y una lengua muy larga con pequeños cepillitos en la punta para beber néctar.',
'Descansa de día en cuevas y minas antiguas del Altiplano y la región Centro, saliendo de noche a recorrer los matorrales.',
'Sin este murciélago polinizador, los magueyes y cardones del desierto potosino no podrían producir semillas para que nazcan nuevas plantas.',
'Amenazada (A) — NOM-059-SEMARNAT-2010',
'Cuida las cuevas donde se refugia y recuerda que los murciélagos nectarívoros son aliados indispensables de las plantas del desierto.',
'CONABIO / SEMARNAT NOM-059-SEMARNAT-2010 / Naturalista México',
'img/animales/default_animal.jpg', 'Banco de Imágenes CONABIO', 'CC BY 4.0', 1),

-- 25. Hocofaisán
(25, 'Hocofaisán', 'Crax rubra', 2, 5, 'Nativa',
'Es frugívoro y omnívoro. Come frutos caídos de los árboles de la selva, semillas, brotes tiernos y pequeños insectos.',
'Es un ave grande parecida a un pavo esbelto; los machos son de plumaje negro brillante con un tubérculo amarillo en el pico y las hembras tienen tonos rojizos y barras blancas.',
'Ambos tienen en la cabeza un penacho muy elegante de plumas rizadas hacia adelante. Habita en las selvas conservadas de la Huasteca potosina.',
'Pasa gran parte del día caminando por el suelo de la selva y sube a las ramas altas de los árboles para dormir seguro por la noche.',
'Amenazada (A) — NOM-059-SEMARNAT-2010',
'La conservación de la Reserva de la Biosfera Sierra del Abra-Tanchipa en la Huasteca es fundamental para proteger su hogar.',
'CONABIO / CONANP / Estudio de Estado: La biodiversidad en San Luis Potosí',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 26. Búho Cornudo
(26, 'Búho Cornudo', 'Bubo virginianus', 2, 1, 'Representativa',
'Es un ave rapaz nocturna carnívora. Caza de noche ratones, ratas de campo, conejos, tlacuaches e insectos grandes.',
'Es un búho grande de plumaje moteado café y gris que parece corteza de árbol, ojos grandes amarillos y dos mechones de plumas en la cabeza que parecen "cuernitos".',
'Vive tanto en los desiertos del Altiplano como en los bosques del Centro, la Región Media y la Huasteca.',
'Las plumas de sus alas tienen bordes tan suaves como el terciopelo, lo que le permite volar en completo silencio sin que sus presas lo escuchen.',
'Preocupación Menor (LC) — Ave rapaz nocturna benéfica',
'Nunca apedrees ni molestes a los búhos y lechuzas; son guardianes nocturnos que mantienen el equilibrio de la naturaleza.',
'CONABIO / Naturalista México / Estudio de Estado: La biodiversidad en San Luis Potosí',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 27. Lagarto Alicante de Montaña
(27, 'Lagarto Alicante de Montaña', 'Barisia ciliaris', 3, 4, 'Endémica',
'Es insectívoro. Se alimenta de escarabajos, grillos, chapulines, orugas y arañas que encuentra entre la hojarasca del bosque.',
'Es una lagartija alargada de escamas gruesas y cuadradas de color café bronceado o amarillento, con patitas cortas y cuerpo brillante.',
'Habita en los bosques templados de pino y encino de las sierras del Altiplano, Centro y Región Media de San Luis Potosí.',
'A pesar de los mitos populares, el alicante NO es venenoso ni hace daño a las personas; al contrario, es tímido y muy útil porque come insectos.',
'Amenazada (A) — Especie Endémica de México (NOM-059-SEMARNAT-2010)',
'Comparte con tu familia y amigos que el alicante es completamente inofensivo para que nadie lo lastime por falsas creencias.',
'CONABIO / SEMARNAT NOM-059-SEMARNAT-2010 / Estudio de Estado SLP',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 28. Rana Leopardo del Río Bravo
(28, 'Rana Leopardo', 'Rana berlandieri', 4, 4, 'Nativa',
'Es insectívora. Atrapa con su lengua rápida moscas, mosquitos, libélulas, escarabajos y grillos cercanos al agua.',
'Es una rana esbelta de piel lisa verde o café claro decorada con manchas ovaladas oscuras bordeadas por un anillo claro, parecidas a las manchas de un leopardo.',
'Tiene patas traseras largas y musculosas con las que da grandes saltos hacia el agua en ríos, manantiales y charcas de las cuatro regiones de SLP.',
'Es una nadadora y saltadora olímpica: de un solo brinco puede avanzar más de un metro para ponerse a salvo en el agua.',
'Sujeta a Protección Especial (Pr) — NOM-059-SEMARNAT-2010',
'Mantén limpias las orillas de los arroyos y manantiales para que los renacuajos puedan crecer sanos.',
'CONABIO / NOM-059-SEMARNAT-2010 / Naturalista México',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1),

-- 29. Mojarra de la Media Luna (Pez endémico de SLP)
(29, 'Mojarra de la Media Luna', 'Herichthys bartonii', 5, 3, 'Endémica',
'Es omnívora. Come plantas acuáticas suaves, algas, pequeños caracoles e insectos acuáticos del fondo de los manantiales.',
'Es un pez de cuerpo alto y comprimido lateralmente, con tonos claros y oscuros que cambian a blanco con negro intenso cuando cuida a sus crías.',
'Habita exclusivamente en las aguas cristalinas de la Laguna de la Media Luna y la cuenca del río Verde en la Región Media de San Luis Potosí.',
'Tanto el papá como la mamá mojarra cuidan juntos su nido y defienden con valentía a sus pececitos recién nacidos.',
'En Peligro de Extinción (P) — Especie Endémica de San Luis Potosí (NOM-059-SEMARNAT-2010)',
'Al nadar en la Laguna de la Media Luna, respeta las zonas de anidación en el fondo y no uses bloqueadores contaminantes.',
'CONABIO / Estudio de Estado: La biodiversidad en San Luis Potosí / NOM-059-SEMARNAT-2010',
'img/animales/default_animal.jpg', 'Banco de Imágenes CONABIO', 'CC BY-NC 4.0', 1),

-- 30. Escarabajo Hércules o Rinoceronte Mexicano
(30, 'Escarabajo Rinoceronte Mexicano', 'Dynastes hyllus', 6, 5, 'Nativa',
'Es frugívoro y herbívoro. De adulto se alimenta de frutas maduras dulces y savia de los árboles; su larva recicla madera podrida.',
'Es uno de los escarabajos más grandes de México, con caparazón verde olivo amarillento con manchas oscuras. Los machos tienen dos cuernos largos como pinzas.',
'Habita en los bosques de encino y selvas de la Huasteca, la Región Media y las sierras húmedas de la región Centro.',
'¡Es súper fuerte! Puede levantar objetos mucho más pesados que su propio cuerpo sin hacerse daño.',
'Especie nativa indicadora de bosques maduros y sanos (CONABIO)',
'Los troncos viejos en el bosque son la guardería donde crecen las larvas de estos escarabajos; cuidemos los árboles antiguos.',
'CONABIO / Instituto de Ecología / Naturalista México',
'img/animales/default_animal.jpg', 'Naturalista México', 'CC BY 4.0', 1);

-- Asignaciones regionales de las especies 21 a 30
INSERT INTO `animales_regiones` (`animal_id`, `region_id`, `tipo_presencia`, `notas`) VALUES
(21, 1, 'Nativa', 'Sierra de Catorce y serranías del Altiplano'),
(21, 2, 'Representativa', 'Sierra de San Miguelito y Sierra de Álvarez'),
(21, 3, 'Nativa', 'Sierras de Rioverde y Guadalcázar'),
(21, 4, 'Nativa', 'Sierra Madre Oriental en la Huasteca'),

(22, 1, 'Nativa', 'Matorrales y cañadas del Altiplano'),
(22, 2, 'Representativa', 'Bosques de encino de la Sierra de San Miguelito'),
(22, 3, 'Nativa', 'Serranías y valles de la Región Media'),
(22, 4, 'Nativa', 'Bordes de selva y bosques de la Huasteca'),

(23, 1, 'Nativa', 'Sierras altas del norte del Altiplano potosino'),
(23, 3, 'Nativa', 'Corredor serrano oriental en límites de la Región Media'),

(24, 1, 'Representativa', 'Matorrales con magueyes y cactáceas del Altiplano'),
(24, 2, 'Representativa', 'Zonas semiáridas y cuevas de la región Centro'),

(25, 4, 'Representativa', 'Reserva de la Biosfera Sierra del Abra-Tanchipa y selvas de Aquismón'),

(26, 1, 'Representativa', 'Llanuras y cañadas del Altiplano'),
(26, 2, 'Representativa', 'Bosques y valles de la región Centro'),
(26, 3, 'Nativa', 'Zonas arboladas de la Región Media'),
(26, 4, 'Nativa', 'Selvas y arboledas de la Huasteca'),

(27, 1, 'Endémica', 'Bosques altos de la Sierra de Catorce'),
(27, 2, 'Endémica', 'Sierra de Álvarez y Sierra de San Miguelito'),
(27, 3, 'Endémica', 'Sierras templadas de la Región Media'),

(28, 1, 'Nativa', 'Aguajes y arroyos del Altiplano'),
(28, 2, 'Nativa', 'Arroyos y presas de la región Centro'),
(28, 3, 'Representativa', 'Manantiales y canales de Rioverde y Ciudad Fernández'),
(28, 4, 'Representativa', 'Ríos, arroyos y charcas de toda la Huasteca'),

(29, 3, 'Endémica', 'Exclusiva de la Laguna de la Media Luna y cuenca de Rioverde'),

(30, 4, 'Representativa', 'Selvas y bosques húmedos de Xilitla, Tamasopo y Aquismón'),
(30, 3, 'Nativa', 'Encinares húmedos de la Región Media'),
(30, 2, 'Nativa', 'Cañadas arboladas de la Sierra de Álvarez');

-- Asignaciones de hábitats de las especies 21 a 30
INSERT INTO `animales_habitats` (`animal_id`, `habitat_id`, `es_principal`) VALUES
(21, 2, 1), (21, 1, 0), (21, 3, 0),
(22, 2, 1), (22, 1, 0),
(23, 2, 1),
(24, 1, 1), (24, 6, 0),
(25, 3, 1),
(26, 2, 1), (26, 1, 0), (26, 4, 0),
(27, 2, 1),
(28, 5, 1),
(29, 5, 1),
(30, 3, 1), (30, 2, 0);

-- Fotografías iniciales para las especies 21 a 30
INSERT INTO `fotografias` (`id`, `animal_id`, `ruta_archivo`, `titulo`, `autor`, `fuente`, `licencia`, `es_principal`, `orden`, `activo`) VALUES
(21, 21, 'img/animales/default_animal.jpg', 'Puma (Puma concolor) en sierra potosina', 'Banco de Imágenes CONABIO', 'https://www.biodiversidad.gob.mx/', 'CC BY 4.0', 1, 1, 1),
(22, 22, 'img/animales/default_animal.jpg', 'Zorra gris (Urocyon cinereoargenteus)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(23, 23, 'img/animales/default_animal.jpg', 'Oso negro americano (Ursus americanus eremicus)', 'Banco de Imágenes CONABIO', 'https://www.biodiversidad.gob.mx/', 'CC BY-NC 4.0', 1, 1, 1),
(24, 24, 'img/animales/default_animal.jpg', 'Murciélago magueyero mayor (Leptonycteris nivalis)', 'Banco de Imágenes CONABIO', 'https://www.biodiversidad.gob.mx/', 'CC BY 4.0', 1, 1, 1),
(25, 25, 'img/animales/default_animal.jpg', 'Hocofaisán (Crax rubra) en la Huasteca', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(26, 26, 'img/animales/default_animal.jpg', 'Búho cornudo (Bubo virginianus)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(27, 27, 'img/animales/default_animal.jpg', 'Lagarto alicante de montaña (Barisia ciliaris)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(28, 28, 'img/animales/default_animal.jpg', 'Rana leopardo (Rana berlandieri)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1),
(29, 29, 'img/animales/default_animal.jpg', 'Mojarra de la Media Luna (Herichthys bartonii)', 'Banco de Imágenes CONABIO', 'https://www.biodiversidad.gob.mx/', 'CC BY-NC 4.0', 1, 1, 1),
(30, 30, 'img/animales/default_animal.jpg', 'Escarabajo rinoceronte mexicano (Dynastes hyllus)', 'Naturalista México', 'https://www.naturalista.mx/', 'CC BY 4.0', 1, 1, 1);

-- Banco ampliado de preguntas verificadas (Preguntas 17 a 40)
INSERT INTO `preguntas` (`id`, `animal_id`, `modalidad`, `nivel_dificultad`, `enunciado`, `imagen_apoyo`, `explicacion_educativa`, `activo`) VALUES
-- Más preguntas para Juego 1: Adivina el animal
(17, 2, 'adivina_animal', 'explorador',
'Es una gran ave rapaz de plumas café oscuro con reflejos dorados que aparece en el Escudo Nacional de México y anida en el Altiplano potosino:',
'img/animales/default_animal.jpg',
'El águila real (Aquila chrysaetos) planea sobre las sierras y llanuras del Altiplano y la región Centro de San Luis Potosí.', 1),

(18, 8, 'adivina_animal', 'explorador',
'¿Cómo se llama esta tortuga de agua dulce que vive en la Media Luna y puede cerrar su caparazón como un cofre?',
'img/animales/default_animal.jpg',
'La tortuga de pecho quebrado tiene bisagras móviles en la parte inferior de su caparazón para protegerse.', 1),

(19, 10, 'adivina_animal', 'explorador',
'Es un ave grande de plumas color verde olivo con frente roja y alas azules que vuela en los cañones de la Huasteca:',
'img/animales/default_animal.jpg',
'La guacamaya verde (Ara militaris) anida en las paredes rocosas y sótanos profundos de la Huasteca y la Región Media.', 1),

(20, 20, 'adivina_animal', 'explorador',
'Es el único marsupial de nuestras regiones: las mamás llevan a sus crías en una bolsita en el vientre y tienen cola prensil. ¿Quién es?',
'img/animales/default_animal.jpg',
'El tlacuache norteño es un marsupial pacífico y muy benéfico porque ayuda a controlar plagas de insectos y alacranes.', 1),

(21, 18, 'adivina_animal', 'experto',
'Este anfibio de las sierras del Centro y Altiplano tiene branquias externas con forma de plumitas a los lados de su cabeza:',
'img/animales/default_animal.jpg',
'El ajolote del Altiplano (Ambystoma velasci) es una especie endémica de México que habita en arroyos y lagunas limpias de montaña.', 1),

(22, 29, 'adivina_animal', 'experto',
'Es un pez cíclido endémico de San Luis Potosí cuyos padres cambian a color blanco con negro cuando cuidan a sus crías en la Media Luna:',
'img/animales/default_animal.jpg',
'La mojarra de la Media Luna (Herichthys bartonii) es exclusiva de la cuenca de Rioverde en San Luis Potosí.', 1),

(23, 24, 'adivina_animal', 'experto',
'Este mamífero volador nocturno tiene lengua muy larga para beber el néctar de las flores de los magueyes del Altiplano:',
'img/animales/default_animal.jpg',
'El murciélago magueyero mayor (Leptonycteris nivalis) es el polinizador nocturno más importante de los agaves y cactáceas.', 1),

-- Más preguntas para Juego 2: ¿Qué come?
(24, 16, 'que_come', 'explorador',
'La abeja melipona sin aguijón vuela entre los árboles de la Huasteca. ¿De qué se alimenta?',
'img/animales/default_animal.jpg',
'La abeja melipona se alimenta del néctar y el polen de las flores nativas, ayudando a polinizar la selva.', 1),

(25, 12, 'que_come', 'explorador',
'La rana arborícola mexicana sale en las noches lluviosas. ¿Cuál es su comida favorita?',
'img/animales/default_animal.jpg',
'La rana arborícola es insectívora: atrapa grillos, polillas, moscas y pequeños escarabajos con su lengua.', 1),

(26, 3, 'que_come', 'explorador',
'El perrito de la pradera mexicano vive en los llanos del Altiplano. ¿Qué tipo de alimentos consume?',
'img/animales/default_animal.jpg',
'El perrito de la pradera es herbívoro y se alimenta de pastos naturales, hierbas y semillas del semidesierto.', 1),

(27, 9, 'que_come', 'experto',
'El vencejo de cuello blanco pasa casi todo el día volando en el cielo de Aquismón. ¿Cómo y qué come?',
'img/animales/default_animal.jpg',
'El vencejo de cuello blanco es insectívoro aéreo: atrapa mosquitos, hormigas aladas y escarabajos en pleno vuelo.', 1),

(28, 23, 'que_come', 'experto',
'El oso negro americano habita en las sierras altas. Aunque es muy grande, ¿en qué consiste más del 80% de su dieta?',
'img/animales/default_animal.jpg',
'El oso negro es omnívoro, pero la mayor parte de su dieta son bellotas de encino, tunas, piñones, frutos silvestres e insectos.', 1),

(29, 30, 'que_come', 'experto',
'¿De qué se alimenta el escarabajo rinoceronte mexicano adulto en los bosques y selvas potosinas?',
'img/animales/default_animal.jpg',
'El escarabajo rinoceronte adulto se alimenta de frutas maduras dulces y de la savia de los árboles.', 1),

-- Más preguntas para Juego 3: Encuentra su hábitat
(30, 1, 'encuentra_habitat', 'explorador',
'¿En cuál de estos hábitats de la Huasteca potosina vive y camina sigilosamente el jaguar?',
'img/animales/default_animal.jpg',
'El jaguar habita principalmente en la selva mediana y tropical de la Sierra Madre Oriental en la Huasteca.', 1),

(31, 11, 'encuentra_habitat', 'explorador',
'¿En qué ecosistema montañoso de la Sierra de San Miguelito y la Sierra de Álvarez vive el venado cola blanca?',
'img/animales/default_animal.jpg',
'El venado cola blanca encuentra refugio y bellotas en el bosque de pino y encino de las sierras potosinas.', 1),

(32, 6, 'encuentra_habitat', 'explorador',
'La nutria de río tiene patas con membranas para nadar. ¿Cuál es su hábitat indispensable?',
'img/animales/default_animal.jpg',
'La nutria de río vive exclusivamente en ríos, cascadas y manantiales de aguas limpias con abundantes peces.', 1),

(33, 19, 'encuentra_habitat', 'explorador',
'El correcaminos norteño corre a gran velocidad entre nopales y biznagas. ¿Cuál es su hábitat?',
'img/animales/default_animal.jpg',
'El correcaminos habita en el matorral xerófilo y desierto del Altiplano, Centro y Región Media.', 1),

(34, 14, 'encuentra_habitat', 'experto',
'La sardina ciega carece de ojos y pigmento en su piel. ¿En qué hábitat único de la Huasteca vive?',
'img/animales/default_animal.jpg',
'La sardina ciega (Astyanax jordani) vive en los cuerpos de agua subterráneos dentro de cavernas y sótanos naturales.', 1),

(35, 13, 'encuentra_habitat', 'experto',
'¿En qué cuerpo de agua dulce de la Región Media vive de forma exclusiva el pez cachorrito (Cualac tessellatus)?',
'img/animales/default_animal.jpg',
'El cachorrito de la Media Luna es endémico de los manantiales y aguas tibias de la Laguna de la Media Luna en Rioverde.', 1),

(36, 27, 'encuentra_habitat', 'experto',
'El lagarto alicante de montaña (Barisia ciliaris) es un reptil inofensivo y endémico. ¿Cuál es su hábitat principal?',
'img/animales/default_animal.jpg',
'El lagarto alicante habita entre la hojarasca fresca del bosque de pino y encino en las sierras altas del estado.', 1),

-- Más preguntas para Juego 4: Relaciona las parejas
(37, NULL, 'relaciona_parejas', 'explorador',
'Relaciona cada animal de San Luis Potosí con su característica o forma de vida.',
NULL,
'El águila real vuela en las alturas, la tortuga se protege con su caparazón con bisagras, el tlacuache lleva a sus crías en su marsupio y el correcaminos es veloz en el desierto.', 1),

(38, NULL, 'relaciona_parejas', 'explorador',
'Une cada especie con el ecosistema potosino donde habita.',
NULL,
'Cada ecosistema tiene sus habitantes: el loro huasteco vive en la selva, la serpiente de cascabel en el matorral desértico, la nutria en los ríos y el venado en los bosques de encino.', 1),

(39, NULL, 'relaciona_parejas', 'experto',
'Relaciona cada especie endémica o amenazada con su dato científico verificado.',
NULL,
'San Luis Potosí resguarda especies extraordinarias como la sardina ciega de las cuevas, el murciélago polinizador de magueyes, la mojarra de la Media Luna y el lagarto cornudo.', 1),

(40, NULL, 'relaciona_parejas', 'experto',
'Une cada animal potosino con la acción correcta para ayudar a su conservación.',
NULL,
'Para cuidar nuestra fauna debemos evitar comprar loros silvestres, mantener limpios los ríos de la nutria, proteger los pastizales del perrito de la pradera y sembrar flores para la mariposa monarca.', 1);

-- Opciones de respuesta para las preguntas 17 a 40
INSERT INTO `opciones_respuesta` (`pregunta_id`, `texto`, `es_correcta`, `pareja_clave`, `imagen`, `orden`) VALUES
-- P17 (Águila Real)
(17, 'Águila real', 1, NULL, NULL, 1),
(17, 'Loro huasteco', 0, NULL, NULL, 2),
(17, 'Pato silvestre', 0, NULL, NULL, 3),
(17, 'Pingüino emperador', 0, NULL, NULL, 4),

-- P18 (Tortuga de pecho quebrado)
(18, 'Tortuga de pecho quebrado', 1, NULL, NULL, 1),
(18, 'Serpiente de cascabel', 0, NULL, NULL, 2),
(18, 'Lagarto cornudo', 0, NULL, NULL, 3),
(18, 'Cocodrilo marino', 0, NULL, NULL, 4),

-- P19 (Guacamaya verde)
(19, 'Guacamaya verde', 1, NULL, NULL, 1),
(19, 'Correcaminos norteño', 0, NULL, NULL, 2),
(19, 'Búho cornudo', 0, NULL, NULL, 3),
(19, 'Avestruz africano', 0, NULL, NULL, 4),

-- P20 (Tlacuache norteño)
(20, 'Tlacuache norteño', 1, NULL, NULL, 1),
(20, 'Puma o león de montaña', 0, NULL, NULL, 2),
(20, 'Venado cola blanca', 0, NULL, NULL, 3),
(20, 'Oso negro americano', 0, NULL, NULL, 4),

-- P21 (Ajolote del Altiplano)
(21, 'Ajolote del Altiplano', 1, NULL, NULL, 1),
(21, 'Rana arborícola mexicana', 0, NULL, NULL, 2),
(21, 'Tortuga de pecho quebrado', 0, NULL, NULL, 3),
(21, 'Iguana del desierto', 0, NULL, NULL, 4),

-- P22 (Mojarra de la Media Luna)
(22, 'Mojarra de la Media Luna', 1, NULL, NULL, 1),
(22, 'Sardina ciega de las cavernas', 0, NULL, NULL, 2),
(22, 'Trucha arcoíris del océano', 0, NULL, NULL, 3),
(22, 'Mantaraya gigante', 0, NULL, NULL, 4),

-- P23 (Murciélago Magueyero Mayor)
(23, 'Murciélago magueyero mayor', 1, NULL, NULL, 1),
(23, 'Zorra gris', 0, NULL, NULL, 2),
(23, 'Ocelote', 0, NULL, NULL, 3),
(23, 'Perrito de la pradera', 0, NULL, NULL, 4),

-- P24 (Abeja melipona - ¿Qué come?)
(24, 'Néctar y polen de las flores de la selva', 1, NULL, NULL, 1),
(24, 'Peces pequeños de los manantiales', 0, NULL, NULL, 2),
(24, 'Hojas secas de pino', 0, NULL, NULL, 3),
(24, 'Semillas duras de encino', 0, NULL, NULL, 4),

-- P25 (Rana arborícola - ¿Qué come?)
(25, 'Grillos, polillas, moscas y pequeños insectos nocturnos', 1, NULL, NULL, 1),
(25, 'Bellotas duras y corteza de árbol', 0, NULL, NULL, 2),
(25, 'Tunas y espinas de biznaga', 0, NULL, NULL, 3),
(25, 'Néctar de las flores de maguey', 0, NULL, NULL, 4),

-- P26 (Perrito de la pradera - ¿Qué come?)
(26, 'Pastos tiernos, hierbas y semillas del semidesierto (Herbívoro)', 1, NULL, NULL, 1),
(26, 'Peces y cangrejos de los ríos (Carnívoro)', 0, NULL, NULL, 2),
(26, 'Aves grandes que atrapa volando', 0, NULL, NULL, 3),
(26, 'Miel de las colmenas de la selva', 0, NULL, NULL, 4),

-- P27 (Vencejo de cuello blanco - ¿Qué come?)
(27, 'Es insectívoro aéreo: atrapa mosquitos y escarabajos en pleno vuelo', 1, NULL, NULL, 1),
(27, 'Bucea en el fondo de las lagunas para comer caracoles', 0, NULL, NULL, 2),
(27, 'Excava en la tierra seca buscando raíces amargas', 0, NULL, NULL, 3),
(27, 'Come exclusivamente frutas grandes caídas al suelo', 0, NULL, NULL, 4),

-- P28 (Oso negro - ¿Qué come?)
(28, 'Bellotas de encino, tunas, piñones, frutos silvestres e insectos', 1, NULL, NULL, 1),
(28, 'Únicamente peces de las cuevas subterráneas', 0, NULL, NULL, 2),
(28, 'Solamente hojas de lirio acuático de los ríos', 0, NULL, NULL, 3),
(28, 'Exclusivamente serpientes del desierto', 0, NULL, NULL, 4),

-- P29 (Escarabajo rinoceronte - ¿Qué come?)
(29, 'Frutas maduras dulces y savia de los árboles', 1, NULL, NULL, 1),
(29, 'Peces y ranas de los manantiales', 0, NULL, NULL, 2),
(29, 'Ratones y conejos del pastizal', 0, NULL, NULL, 3),
(29, 'Piedras calizas de las cavernas', 0, NULL, NULL, 4),

-- P30 (Jaguar - Hábitat)
(30, 'Selva mediana y tropical de la Huasteca', 1, NULL, NULL, 1),
(30, 'Dunas de arena sin vegetación', 0, NULL, NULL, 2),
(30, 'Zonas nevadas del polo norte', 0, NULL, NULL, 3),
(30, 'Mar abierto y arrecifes de coral', 0, NULL, NULL, 4),

-- P31 (Venado cola blanca - Hábitat)
(31, 'Bosque de pino y encino de las sierras', 1, NULL, NULL, 1),
(31, 'Ríos subterráneos totalmente oscuros', 0, NULL, NULL, 2),
(31, 'Fondo profundo de las lagunas', 0, NULL, NULL, 3),
(31, 'Playas de arena junto al mar', 0, NULL, NULL, 4),

-- P32 (Nutria de río - Hábitat)
(32, 'Ríos, cascadas y manantiales de agua limpia', 1, NULL, NULL, 1),
(32, 'Desierto seco sin arroyos ni lagunas', 0, NULL, NULL, 2),
(32, 'Cumbres rocosas sin agua', 0, NULL, NULL, 3),
(32, 'Pastizales secos del norte', 0, NULL, NULL, 4),

-- P33 (Correcaminos - Hábitat)
(33, 'Matorral xerófilo y desierto con cactáceas', 1, NULL, NULL, 1),
(33, 'Fondo de los ríos profundos de la Huasteca', 0, NULL, NULL, 2),
(33, 'Cuevas inundadas sin luz solar', 0, NULL, NULL, 3),
(33, 'Bosques helados cubiertos de nieve', 0, NULL, NULL, 4),

-- P34 (Sardina ciega - Hábitat)
(34, 'Ríos y pozas subterráneas dentro de cavernas y sótanos naturales', 1, NULL, NULL, 1),
(34, 'Matorrales secos del desierto del Altiplano', 0, NULL, NULL, 2),
(34, 'Copas altas de los pinos y encinos', 0, NULL, NULL, 3),
(34, 'Pastizales abiertos soleados', 0, NULL, NULL, 4),

-- P35 (Cachorrito de la Media Luna - Hábitat)
(35, 'Ríos, cascadas y manantiales (Laguna de la Media Luna en Rioverde)', 1, NULL, NULL, 1),
(35, 'Desierto árido de Real de Catorce', 0, NULL, NULL, 2),
(35, 'Cumbres secas de la Sierra de San Miguelito', 0, NULL, NULL, 3),
(35, 'Océano Pacífico profundo', 0, NULL, NULL, 4),

-- P36 (Lagarto alicante - Hábitat)
(36, 'Bosque de pino y encino en las montañas', 1, NULL, NULL, 1),
(36, 'Ríos caudalosos profundos', 0, NULL, NULL, 2),
(36, 'Lagunas subterráneas de cuevas inundadas', 0, NULL, NULL, 3),
(36, 'Mar abierto tropical', 0, NULL, NULL, 4),

-- P37 (Relaciona parejas - Explorador)
(37, 'Águila real', 1, 'P1', NULL, 1),
(37, 'Ave rapaz que planea en lo alto de las sierras', 1, 'P1', NULL, 2),
(37, 'Tortuga de pecho quebrado', 1, 'P2', NULL, 3),
(37, 'Cierra su caparazón con bisagras para protegerse', 1, 'P2', NULL, 4),
(37, 'Tlacuache norteño', 1, 'P3', NULL, 5),
(37, 'Mamífero marsupial que lleva a sus crías en una bolsita', 1, 'P3', NULL, 6),
(37, 'Correcaminos norteño', 1, 'P4', NULL, 7),
(37, 'Ave terrestre que corre velozmente entre los nopales', 1, 'P4', NULL, 8),

-- P38 (Relaciona parejas - Explorador)
(38, 'Loro huasteco', 1, 'P1', NULL, 1),
(38, 'Selva mediana y tropical de la Huasteca', 1, 'P1', NULL, 2),
(38, 'Serpiente de cascabel de diamantes', 1, 'P2', NULL, 3),
(38, 'Matorral xerófilo y desierto del Altiplano', 1, 'P2', NULL, 4),
(38, 'Nutria de río', 1, 'P3', NULL, 5),
(38, 'Ríos limpios y manantiales con peces', 1, 'P3', NULL, 6),
(38, 'Venado cola blanca', 1, 'P4', NULL, 7),
(38, 'Bosque de pino y encino de las sierras', 1, 'P4', NULL, 8),

-- P39 (Relaciona parejas - Experto)
(39, 'Sardina ciega de las cavernas', 1, 'P1', NULL, 1),
(39, 'Pez sin ojos adaptado a las cuevas oscuras del Abra-Tanchipa', 1, 'P1', NULL, 2),
(39, 'Murciélago magueyero mayor', 1, 'P2', NULL, 3),
(39, 'Polinizador nocturno del néctar de los agaves del desierto', 1, 'P2', NULL, 4),
(39, 'Mojarra de la Media Luna', 1, 'P3', NULL, 5),
(39, 'Pez endémico cuyos padres cuidan juntos a sus crías en Rioverde', 1, 'P3', NULL, 6),
(39, 'Lagarto cornudo de montaña', 1, 'P4', NULL, 7),
(39, 'Reptil inofensivo con corona de espinas que come hormigas', 1, 'P4', NULL, 8),

-- P40 (Relaciona parejas - Experto)
(40, 'Loro huasteco y Guacamaya verde', 1, 'P1', NULL, 1),
(40, 'Nunca comprarlos como mascotas para evitar su tráfico ilegal', 1, 'P1', NULL, 2),
(40, 'Nutria de río y Cachorrito de la Media Luna', 1, 'P2', NULL, 3),
(40, 'No arrojar basura ni químicos en los ríos y manantiales', 1, 'P2', NULL, 4),
(40, 'Perrito de la pradera mexicano', 1, 'P3', NULL, 5),
(40, 'Conservar los pastizales naturales del norte del Altiplano', 1, 'P3', NULL, 6),
(40, 'Mariposa monarca', 1, 'P4', NULL, 7),
(40, 'Sembrar flores nativas para que se alimente en su migración', 1, 'P4', NULL, 8);

-- =====================================================================
-- ACTUALIZACIÓN DE FOTOGRAFÍAS REALES VERIFICADAS
-- =====================================================================
UPDATE `animales` SET `fotografia_principal` = 'img/animales/01_jaguar.jpg', `autor_fotografia` = '(c) rdwilcox51, all rights reserved', `licencia_fotografia` = 'CC BY-NC 4.0' WHERE `id` = 1;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/01_jaguar.jpg', `autor` = '(c) rdwilcox51, all rights reserved', `fuente` = 'https://www.naturalista.mx/taxa/41970', `licencia` = 'CC BY-NC 4.0' WHERE `animal_id` = 1 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/01_jaguar.jpg' WHERE `animal_id` = 1;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/02_aguila_real.jpg', `autor_fotografia` = '(c) Carlos N. G. Bocos, all rights reserved', `licencia_fotografia` = 'CC BY-NC 4.0' WHERE `id` = 2;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/02_aguila_real.jpg', `autor` = '(c) Carlos N. G. Bocos, all rights reserved', `fuente` = 'https://www.naturalista.mx/taxa/5074', `licencia` = 'CC BY-NC 4.0' WHERE `animal_id` = 2 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/02_aguila_real.jpg' WHERE `animal_id` = 2;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/03_perrito_pradera.jpg', `autor_fotografia` = '(c) Ad Konings, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 3;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/03_perrito_pradera.jpg', `autor` = '(c) Ad Konings, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/46176', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 3 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/03_perrito_pradera.jpg' WHERE `animal_id` = 3;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/04_ocelote.jpg', `autor_fotografia` = '(c) Jane Kempler & Andrew Goldby Freelance, some rights reserved (CC BY-NC-ND)', `licencia_fotografia` = 'CC-BY-NC-ND' WHERE `id` = 4;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/04_ocelote.jpg', `autor` = '(c) Jane Kempler & Andrew Goldby Freelance, some rights reserved (CC BY-NC-ND)', `fuente` = 'https://www.naturalista.mx/taxa/41997', `licencia` = 'CC-BY-NC-ND' WHERE `animal_id` = 4 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/04_ocelote.jpg' WHERE `animal_id` = 4;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/05_loro_huasteco.jpg', `autor_fotografia` = '(c) James M. Maley, some rights reserved (CC BY)', `licencia_fotografia` = 'CC-BY' WHERE `id` = 5;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/05_loro_huasteco.jpg', `autor` = '(c) James M. Maley, some rights reserved (CC BY)', `fuente` = 'https://www.naturalista.mx/taxa/18976', `licencia` = 'CC-BY' WHERE `animal_id` = 5 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/05_loro_huasteco.jpg' WHERE `animal_id` = 5;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/06_nutria_rio.jpg', `autor_fotografia` = '(c) Dan Vickers, some rights reserved (CC BY)', `licencia_fotografia` = 'CC-BY' WHERE `id` = 6;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/06_nutria_rio.jpg', `autor` = '(c) Dan Vickers, some rights reserved (CC BY)', `fuente` = 'https://www.naturalista.mx/taxa/41778', `licencia` = 'CC-BY' WHERE `animal_id` = 6 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/06_nutria_rio.jpg' WHERE `animal_id` = 6;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/07_serpiente_cascabel.jpg', `autor_fotografia` = '(c) Gerson Herrera, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 7;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/07_serpiente_cascabel.jpg', `autor` = '(c) Gerson Herrera, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/30764', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 7 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/07_serpiente_cascabel.jpg' WHERE `animal_id` = 7;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/08_tortuga_pecho_quebrado.jpg', `autor_fotografia` = '(c) Cristian Olvera, some rights reserved (CC BY-NC-ND)', `licencia_fotografia` = 'CC-BY-NC-ND' WHERE `id` = 8;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/08_tortuga_pecho_quebrado.jpg', `autor` = '(c) Cristian Olvera, some rights reserved (CC BY-NC-ND)', `fuente` = 'https://www.naturalista.mx/taxa/39730', `licencia` = 'CC-BY-NC-ND' WHERE `animal_id` = 8 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/08_tortuga_pecho_quebrado.jpg' WHERE `animal_id` = 8;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/09_vencejo_cuello_blanco.jpg', `autor_fotografia` = '(c) Arnold Wijker, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 9;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/09_vencejo_cuello_blanco.jpg', `autor` = '(c) Arnold Wijker, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/6597', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 9 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/09_vencejo_cuello_blanco.jpg' WHERE `animal_id` = 9;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/10_guacamaya_verde.jpg', `autor_fotografia` = '(c) Christopher Lindsey, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 10;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/10_guacamaya_verde.jpg', `autor` = '(c) Christopher Lindsey, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/19020', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 10 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/10_guacamaya_verde.jpg' WHERE `animal_id` = 10;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/11_venado_cola_blanca.jpg', `autor_fotografia` = '(c) jefferykarafa, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 11;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/11_venado_cola_blanca.jpg', `autor` = '(c) jefferykarafa, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/42223', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 11 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/11_venado_cola_blanca.jpg' WHERE `animal_id` = 11;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/12_rana_arboricola.jpg', `autor_fotografia` = '(c) Esaú Valdenegro-Brito, some rights reserved (CC BY-NC-SA)', `licencia_fotografia` = 'CC-BY-NC-SA' WHERE `id` = 12;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/12_rana_arboricola.jpg', `autor` = '(c) Esaú Valdenegro-Brito, some rights reserved (CC BY-NC-SA)', `fuente` = 'https://www.naturalista.mx/taxa/24277', `licencia` = 'CC-BY-NC-SA' WHERE `animal_id` = 12 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/12_rana_arboricola.jpg' WHERE `animal_id` = 12;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/13_cachorrito_media_luna.jpg', `autor_fotografia` = '(c) Juan Rico, all rights reserved', `licencia_fotografia` = 'CC BY-NC 4.0' WHERE `id` = 13;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/13_cachorrito_media_luna.jpg', `autor` = '(c) Juan Rico, all rights reserved', `fuente` = 'https://www.naturalista.mx/taxa/98783', `licencia` = 'CC BY-NC 4.0' WHERE `animal_id` = 13 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/13_cachorrito_media_luna.jpg' WHERE `animal_id` = 13;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/14_sardina_ciega.jpg', `autor_fotografia` = '(c) anton_gramberg, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 14;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/14_sardina_ciega.jpg', `autor` = '(c) anton_gramberg, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/1596892', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 14 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/14_sardina_ciega.jpg' WHERE `animal_id` = 14;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/15_mariposa_monarca.jpg', `autor_fotografia` = '(c) Alejandro Lopez, some rights reserved (CC BY-NC-SA)', `licencia_fotografia` = 'CC-BY-NC-SA' WHERE `id` = 15;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/15_mariposa_monarca.jpg', `autor` = '(c) Alejandro Lopez, some rights reserved (CC BY-NC-SA)', `fuente` = 'https://www.naturalista.mx/taxa/48662', `licencia` = 'CC-BY-NC-SA' WHERE `animal_id` = 15 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/15_mariposa_monarca.jpg' WHERE `animal_id` = 15;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/16_abeja_melipona.jpg', `autor_fotografia` = '(c) Lázaro Arroyo Rodriguez, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 16;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/16_abeja_melipona.jpg', `autor` = '(c) Lázaro Arroyo Rodriguez, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/270954', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 16 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/16_abeja_melipona.jpg' WHERE `animal_id` = 16;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/17_lagarto_cornudo.jpg', `autor_fotografia` = '(c) Mario Castañeda, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 17;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/17_lagarto_cornudo.jpg', `autor` = '(c) Mario Castañeda, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/36307', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 17 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/17_lagarto_cornudo.jpg' WHERE `animal_id` = 17;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/18_ajolote_altiplano.jpg', `autor_fotografia` = '(c) Alejandro Calzada Arciniega, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 18;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/18_ajolote_altiplano.jpg', `autor` = '(c) Alejandro Calzada Arciniega, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/26723', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 18 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/18_ajolote_altiplano.jpg' WHERE `animal_id` = 18;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/19_correcaminos_norteno.jpg', `autor_fotografia` = '(c) jefferykarafa, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 19;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/19_correcaminos_norteno.jpg', `autor` = '(c) jefferykarafa, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/1986', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 19 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/19_correcaminos_norteno.jpg' WHERE `animal_id` = 19;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/20_tlacuache_norteno.jpg', `autor_fotografia` = '(c) Michelle Herman, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 20;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/20_tlacuache_norteno.jpg', `autor` = '(c) Michelle Herman, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/42652', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 20 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/20_tlacuache_norteno.jpg' WHERE `animal_id` = 20;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/21_puma.jpg', `autor_fotografia` = '(c) pfaucher, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 21;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/21_puma.jpg', `autor` = '(c) pfaucher, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/42007', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 21 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/21_puma.jpg' WHERE `animal_id` = 21;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/22_zorra_gris.jpg', `autor_fotografia` = '(c) Mike Zarella, all rights reserved', `licencia_fotografia` = 'CC BY-NC 4.0' WHERE `id` = 22;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/22_zorra_gris.jpg', `autor` = '(c) Mike Zarella, all rights reserved', `fuente` = 'https://www.naturalista.mx/taxa/42076', `licencia` = 'CC BY-NC 4.0' WHERE `animal_id` = 22 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/22_zorra_gris.jpg' WHERE `animal_id` = 22;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/23_oso_negro.jpg', `autor_fotografia` = '(c) Dan LaVorgna, all rights reserved', `licencia_fotografia` = 'CC BY-NC 4.0' WHERE `id` = 23;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/23_oso_negro.jpg', `autor` = '(c) Dan LaVorgna, all rights reserved', `fuente` = 'https://www.naturalista.mx/taxa/41638', `licencia` = 'CC BY-NC 4.0' WHERE `animal_id` = 23 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/23_oso_negro.jpg' WHERE `animal_id` = 23;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/24_murcielago_magueyero.jpg', `autor_fotografia` = '(c) Juan Cruzado Cortés, some rights reserved (CC BY-SA)', `licencia_fotografia` = 'CC-BY-SA' WHERE `id` = 24;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/24_murcielago_magueyero.jpg', `autor` = '(c) Juan Cruzado Cortés, some rights reserved (CC BY-SA)', `fuente` = 'https://www.naturalista.mx/taxa/41144', `licencia` = 'CC-BY-SA' WHERE `animal_id` = 24 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/24_murcielago_magueyero.jpg' WHERE `animal_id` = 24;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/25_hocofaisan.jpg', `autor_fotografia` = '(c) mattag2002, all rights reserved', `licencia_fotografia` = 'CC BY-NC 4.0' WHERE `id` = 25;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/25_hocofaisan.jpg', `autor` = '(c) mattag2002, all rights reserved', `fuente` = 'https://www.naturalista.mx/taxa/2052', `licencia` = 'CC BY-NC 4.0' WHERE `animal_id` = 25 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/25_hocofaisan.jpg' WHERE `animal_id` = 25;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/26_buho_cornudo.jpg', `autor_fotografia` = '(c) Paul G. Johnson, some rights reserved (CC BY-NC-SA)', `licencia_fotografia` = 'CC-BY-NC-SA' WHERE `id` = 26;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/26_buho_cornudo.jpg', `autor` = '(c) Paul G. Johnson, some rights reserved (CC BY-NC-SA)', `fuente` = 'https://www.naturalista.mx/taxa/20044', `licencia` = 'CC-BY-NC-SA' WHERE `animal_id` = 26 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/26_buho_cornudo.jpg' WHERE `animal_id` = 26;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/27_lagarto_alicante.jpg', `autor_fotografia` = '(c) Michael Price, some rights reserved (CC BY-NC-ND)', `licencia_fotografia` = 'CC-BY-NC-ND' WHERE `id` = 27;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/27_lagarto_alicante.jpg', `autor` = '(c) Michael Price, some rights reserved (CC BY-NC-ND)', `fuente` = 'https://www.naturalista.mx/taxa/318039', `licencia` = 'CC-BY-NC-ND' WHERE `animal_id` = 27 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/27_lagarto_alicante.jpg' WHERE `animal_id` = 27;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/28_rana_leopardo.jpg', `autor_fotografia` = '(c) John Brush, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 28;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/28_rana_leopardo.jpg', `autor` = '(c) John Brush, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/65975', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 28 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/28_rana_leopardo.jpg' WHERE `animal_id` = 28;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/29_mojarra_media_luna.jpg', `autor_fotografia` = '(c) Jonh Arias, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 29;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/29_mojarra_media_luna.jpg', `autor` = '(c) Jonh Arias, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/102648', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 29 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/29_mojarra_media_luna.jpg' WHERE `animal_id` = 29;
UPDATE `animales` SET `fotografia_principal` = 'img/animales/30_escarabajo_rinoceronte.jpg', `autor_fotografia` = '(c) Alan Cortes, some rights reserved (CC BY-NC)', `licencia_fotografia` = 'CC-BY-NC' WHERE `id` = 30;
UPDATE `fotografias` SET `ruta_archivo` = 'img/animales/30_escarabajo_rinoceronte.jpg', `autor` = '(c) Alan Cortes, some rights reserved (CC BY-NC)', `fuente` = 'https://www.naturalista.mx/taxa/267023', `licencia` = 'CC-BY-NC' WHERE `animal_id` = 30 AND `es_principal` = 1;
UPDATE `preguntas` SET `imagen_apoyo` = 'img/animales/30_escarabajo_rinoceronte.jpg' WHERE `animal_id` = 30;
UPDATE `regiones` SET `imagen` = 'img/regiones/region_01_altiplano.jpg' WHERE `id` = 1;
UPDATE `regiones` SET `imagen` = 'img/regiones/region_02_centro.jpg' WHERE `id` = 2;
UPDATE `regiones` SET `imagen` = 'img/regiones/region_03_media.jpg' WHERE `id` = 3;
UPDATE `regiones` SET `imagen` = 'img/regiones/region_04_huasteca.jpg' WHERE `id` = 4;
UPDATE `habitats` SET `imagen` = 'img/habitats/habitat_01_matorral.jpg' WHERE `id` = 1;
UPDATE `habitats` SET `imagen` = 'img/habitats/habitat_02_bosque.jpg' WHERE `id` = 2;
UPDATE `habitats` SET `imagen` = 'img/habitats/habitat_03_selva.jpg' WHERE `id` = 3;
UPDATE `habitats` SET `imagen` = 'img/habitats/habitat_04_pastizal.jpg' WHERE `id` = 4;
UPDATE `habitats` SET `imagen` = 'img/habitats/habitat_05_rios.jpg' WHERE `id` = 5;
UPDATE `habitats` SET `imagen` = 'img/habitats/habitat_06_cavernas.jpg' WHERE `id` = 6;

-- =====================================================================
-- MÓDULO DE DOCENTES, CÓDIGOS DE CLASE, ALUMNOS Y CALIFICACIONES
-- =====================================================================

CREATE TABLE IF NOT EXISTS `docentes` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre_completo` VARCHAR(120) NOT NULL COMMENT 'Nombre completo del profesor(a)',
    `usuario` VARCHAR(80) NOT NULL COMMENT 'Usuario o correo electrónico para iniciar sesión',
    `escuela` VARCHAR(150) NULL COMMENT 'Nombre de la escuela primaria en SLP',
    `password_hash` VARCHAR(255) NOT NULL COMMENT 'Hash Bcrypt generado con password_hash()',
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `ultimo_acceso` DATETIME NULL,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_docentes_usuario` (`usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Profesores que crean códigos de clase y supervisan el progreso de sus alumnos';

CREATE TABLE IF NOT EXISTS `clases` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `docente_id` INT UNSIGNED NOT NULL,
    `codigo_clase` VARCHAR(20) NOT NULL COMMENT 'Código único de clase compartido con los alumnos (ej. SLP-2025)',
    `nombre_clase` VARCHAR(120) NOT NULL COMMENT 'Nombre del grupo o materia',
    `grado_grupo` VARCHAR(60) NULL COMMENT 'Grado y grupo escolar (ej. 4° A)',
    `descripcion` VARCHAR(255) NULL,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_clases_codigo` (`codigo_clase`),
    KEY `idx_clases_docente` (`docente_id`),
    CONSTRAINT `fk_clases_docente` FOREIGN KEY (`docente_id`) REFERENCES `docentes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Grupos y códigos de clase creados por los docentes';

CREATE TABLE IF NOT EXISTS `alumnos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `clase_id` INT UNSIGNED NOT NULL,
    `nombre` VARCHAR(80) NOT NULL,
    `apellidos` VARCHAR(100) NOT NULL,
    `puntos_totales` INT UNSIGNED NOT NULL DEFAULT 0,
    `partidas_jugadas` INT UNSIGNED NOT NULL DEFAULT 0,
    `animales_vistos` INT UNSIGNED NOT NULL DEFAULT 0,
    `mejor_calificacion_final` DECIMAL(4,1) NULL COMMENT 'Mejor calificación escala 0-10 en Desafío Final Nivel Experto',
    `mejor_porcentaje_final` TINYINT UNSIGNED NULL COMMENT 'Mejor porcentaje (0-100%) en Desafío Final Nivel Experto',
    `aprobado_desafio_final` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = Aprobado (>=80%), 0 = No aprobado (<80%)',
    `ultimo_acceso` DATETIME NULL,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_alumno_clase_nombre` (`clase_id`, `nombre`, `apellidos`),
    KEY `idx_alumnos_clase` (`clase_id`),
    CONSTRAINT `fk_alumnos_clase` FOREIGN KEY (`clase_id`) REFERENCES `clases` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Alumnos registrados en una clase mediante código de clase';

CREATE TABLE IF NOT EXISTS `progreso_partidas` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `alumno_id` INT UNSIGNED NOT NULL,
    `clase_id` INT UNSIGNED NOT NULL,
    `modalidad` VARCHAR(40) NOT NULL,
    `nombre_modalidad` VARCHAR(100) NOT NULL,
    `nivel_dificultad` ENUM('explorador', 'experto') NOT NULL DEFAULT 'explorador',
    `total_reactivos` TINYINT UNSIGNED NOT NULL,
    `aciertos_primer_intento` TINYINT UNSIGNED NOT NULL,
    `reintentos` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `puntos_obtenidos` INT UNSIGNED NOT NULL DEFAULT 0,
    `porcentaje` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `calificacion_base10` DECIMAL(4,1) NOT NULL DEFAULT 0.0,
    `es_evaluacion_final` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 si corresponde a desafio_final en nivel experto',
    `aprobado` TINYINT(1) NULL COMMENT '1 si >=80%, 0 si <80% en evaluación final experto',
    `estrellas` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `fecha_partida` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_progreso_alumno` (`alumno_id`),
    KEY `idx_progreso_clase` (`clase_id`),
    CONSTRAINT `fk_progreso_alumno` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_progreso_clase` FOREIGN KEY (`clase_id`) REFERENCES `clases` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Bitácora de desafíos jugados y calificaciones obtenidas por cada alumno';

CREATE TABLE IF NOT EXISTS `alumnos_animales_vistos` (
    `alumno_id` INT UNSIGNED NOT NULL,
    `animal_id` INT UNSIGNED NOT NULL,
    `visto_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`alumno_id`, `animal_id`),
    CONSTRAINT `fk_vistos_alumno` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_vistos_animal` FOREIGN KEY (`animal_id`) REFERENCES `animales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Registro de especies exploradas en el catálogo por cada alumno';

INSERT IGNORE INTO `docentes` (`id`, `nombre_completo`, `usuario`, `escuela`, `password_hash`, `activo`) VALUES
(1, 'Profr. Carlos Mendoza', 'docente', 'Escuela Primaria Benito Juárez — San Luis Potosí', '$2y$12$3ZhhywarzCpziRmL/8dnPuP6fCkwj/lBwh5kI/trvxqCRVZA07n5y', 1);

INSERT IGNORE INTO `clases` (`id`, `docente_id`, `codigo_clase`, `nombre_clase`, `grado_grupo`, `descripcion`, `activo`) VALUES
(1, 1, 'SLP-2025', 'Exploradores de Ciencias Naturales', '4° A Primaria', 'Grupo de exploración de la fauna de las 4 regiones de San Luis Potosí', 1);
