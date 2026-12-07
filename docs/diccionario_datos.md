# Diccionario de Datos — Base de Datos `fauna_potosina`

## 1. Visión General
- **Motor de Almacenamiento:** `InnoDB` (soporte completo de transacciones ACID e integridad referencial).
- **Juego de Caracteres:** `utf8mb4`
- **Colación:** `utf8mb4_unicode_ci`
- **Propósito:** Almacenar de forma normalizada y relacional la información zoológica, geográfica, fotográfica y pedagógica de la fauna de San Luis Potosí para el proyecto **"Exploradores de la Fauna Potosina"**.
- **Regla Fundamental de Privacidad Escolar:** Los datos de los alumnos (nombre, puntos acumulados, estrellas, historial de partidas y progreso) **no se almacenan en MySQL**, sino exclusivamente en el navegador mediante `sessionStorage`.

---

## 2. Diagrama Entidad-Relación (Mermaid)

```mermaid
erDiagram
    administradores {
        int id PK
        string usuario UK
        string password_hash
        string nombre
        string email
        tinyint activo
        datetime ultimo_acceso
        timestamp creado_en
        timestamp actualizado_en
    }

    regiones {
        int id PK
        string slug UK
        string nombre UK
        text descripcion
        text caracteristicas_geograficas
        string clima_predominante
        string color_tema
        string imagen
        tinyint orden
        tinyint activo
    }

    categorias {
        int id PK
        string slug UK
        string nombre UK
        text descripcion
        string icono
        tinyint orden
        tinyint activo
    }

    habitats {
        int id PK
        string slug UK
        string nombre UK
        text descripcion
        string imagen
        tinyint activo
    }

    tipos_alimentacion {
        int id PK
        string slug UK
        string nombre UK
        string descripcion_infantil
        string icono
        tinyint activo
    }

    animales {
        int id PK
        string nombre_comun
        string nombre_cientifico UK
        int categoria_id FK
        int tipo_alimentacion_id FK
        enum condicion_especie
        text descripcion_alimentacion
        text descripcion_fisica
        text caracteristicas
        text dato_curioso
        string estado_conservacion
        text consejo_proteccion
        text fuente_informacion
        string fotografia_principal
        string autor_fotografia
        string licencia_fotografia
        tinyint activo
    }

    animales_regiones {
        int animal_id PK, FK
        int region_id PK, FK
        enum tipo_presencia
        string notas
    }

    animales_habitats {
        int animal_id PK, FK
        int habitat_id PK, FK
        tinyint es_principal
    }

    fotografias {
        int id PK
        int animal_id FK
        string ruta_archivo
        string titulo
        string autor
        string fuente
        string licencia
        tinyint es_principal
        tinyint orden
        tinyint activo
    }

    preguntas {
        int id PK
        int animal_id FK
        enum modalidad
        enum nivel_dificultad
        text enunciado
        string imagen_apoyo
        text explicacion_educativa
        tinyint activo
    }

    opciones_respuesta {
        int id PK
        int pregunta_id FK
        string texto
        tinyint es_correcta
        string pareja_clave
        string imagen
        tinyint orden
    }

    categorias ||--o{ animales : "clasifica (ON DELETE RESTRICT)"
    tipos_alimentacion ||--o{ animales : "define dieta (ON DELETE SET NULL)"
    animales ||--o{ animales_regiones : "se distribuye en (ON DELETE CASCADE)"
    regiones ||--o{ animales_regiones : "alberga (ON DELETE RESTRICT)"
    animales ||--o{ animales_habitats : "habita en (ON DELETE CASCADE)"
    habitats ||--o{ animales_habitats : "es hogar de (ON DELETE RESTRICT)"
    animales ||--o{ fotografias : "tiene galeria (ON DELETE CASCADE)"
    animales ||--o{ preguntas : "protagoniza (ON DELETE SET NULL)"
    preguntas ||--|{ opciones_respuesta : "posee opciones (ON DELETE CASCADE)"
```

---

## 3. Reglas de Integridad Referencial (`ON DELETE` y `ON UPDATE`)

Siguiendo la **Sección 18 del Prompt Maestro** (*"Elegir las reglas ON DELETE y ON UPDATE según el significado de cada relación, sin aplicar eliminación en cascada indiscriminadamente"*):

| Relación (Tabla Hija → Tabla Padre) | `ON UPDATE` | `ON DELETE` | Justificación Técnica y Semántica |
|---|---|---|---|
| `animales.categoria_id` → `categorias.id` | `CASCADE` | `RESTRICT` | Impide eliminar una categoría zoológica mientras existan especies registradas en ella. |
| `animales.tipo_alimentacion_id` → `tipos_alimentacion.id` | `CASCADE` | `SET NULL` | Si se elimina una clasificación de dieta, la especie conserva su ficha y su texto descriptivo de alimentación sin perderse. |
| `animales_regiones.animal_id` → `animales.id` | `CASCADE` | `CASCADE` | Al eliminar un animal, se limpian automáticamente sus asignaciones en la tabla puente regional. |
| `animales_regiones.region_id` → `regiones.id` | `CASCADE` | `RESTRICT` | Protege las 4 regiones tradicionales de San Luis Potosí contra borrados accidentales. |
| `animales_habitats.animal_id` → `animales.id` | `CASCADE` | `CASCADE` | Al eliminar un animal, se eliminan sus vínculos en la tabla intermedia de hábitats. |
| `animales_habitats.habitat_id` → `habitats.id` | `CASCADE` | `RESTRICT` | Impide borrar un ecosistema si tiene especies asociadas a él. |
| `fotografias.animal_id` → `animales.id` | `CASCADE` | `CASCADE` | Las fotografías dependen directamente del animal al que pertenecen. |
| `preguntas.animal_id` → `animales.id` | `CASCADE` | `SET NULL` | Preserva el historial del banco de reactivos si un animal se da de baja, permitiendo al administrador reasignar o revisar la pregunta. |
| `opciones_respuesta.pregunta_id` → `preguntas.id` | `CASCADE` | `CASCADE` | Las opciones de respuesta existen únicamente como parte de su pregunta matriz. |

---

## 4. Detalle de Tablas y Columnas

### 4.1. `administradores`
Almacena el usuario administrativo único encargado de gestionar el contenido educativo.
- **PK:** `id` (`INT UNSIGNED AUTO_INCREMENT`)
- **UK:** `uk_administradores_usuario` (`usuario`)
- **Seguridad:** `password_hash` almacena exclusivamente hashes generados con `password_hash(..., PASSWORD_BCRYPT)`.

### 4.2. `regiones`
Representa las cuatro regiones tradicionales de San Luis Potosí: **Altiplano**, **Centro**, **Media** y **Huasteca**.
- **PK:** `id` (`INT UNSIGNED AUTO_INCREMENT`)
- **UK:** `uk_regiones_slug` (`slug`), `uk_regiones_nombre` (`nombre`)

### 4.3. `categorias`
Clasificación zoológica escolar: **Mamíferos**, **Aves**, **Reptiles**, **Anfibios**, **Peces** e **Insectos y otros invertebrados**.
- **PK:** `id` (`INT UNSIGNED AUTO_INCREMENT`)
- **UK:** `uk_categorias_slug` (`slug`), `uk_categorias_nombre` (`nombre`)

### 4.4. `habitats`
Ecosistemas representativos del estado (matorral xerófilo, bosque de pino-encino, selva tropical, pastizales naturales, ríos/manantiales, cavernas/sótanos).
- **PK:** `id` (`INT UNSIGNED AUTO_INCREMENT`)
- **UK:** `uk_habitats_slug` (`slug`), `uk_habitats_nombre` (`nombre`)

### 4.5. `tipos_alimentacion`
Clasificación pedagógica de la dieta (Carnívoro, Herbívoro, Omnívoro, Insectívoro, Frugívoro).
- **PK:** `id` (`INT UNSIGNED AUTO_INCREMENT`)
- **UK:** `uk_tipos_alimentacion_slug` (`slug`), `uk_tipos_alimentacion_nombre` (`nombre`)

### 4.6. `animales`
Catálogo único de especies de San Luis Potosí. Cumple con todos los campos obligatorios de las Secciones 10 y 11:
- `nombre_comun`, `nombre_cientifico` (Único), `categoria_id` (FK), `tipo_alimentacion_id` (FK), `condicion_especie` (`'Nativa'`, `'Endémica'`, `'Representativa'`), `descripcion_alimentacion` (*¿Qué como?*), `descripcion_fisica` (*¿Cómo soy?*), `caracteristicas`, `dato_curioso` (*¿Sabías que...?*), `estado_conservacion` (NOM-059-SEMARNAT-2010 / UICN), `consejo_proteccion` (*¿Cómo puedes cuidarme?*), `fuente_informacion`, `fotografia_principal`, `autor_fotografia` y `licencia_fotografia`.

### 4.7. `animales_regiones` y `animales_habitats`
Tablas intermedias **Muchos a Muchos (N:M)** con clave primaria compuesta `(animal_id, region_id)` y `(animal_id, habitat_id)` respectivamente, garantizando que una especie pueda pertenecer a varias regiones y varios hábitats sin duplicarse.

### 4.8. `fotografias`
Permite asociar múltiples fotografías reales a un mismo animal, almacenando en MySQL únicamente la ruta (`ruta_archivo`) y sus metadatos legales (`autor`, `fuente`, `licencia`).

### 4.9. `preguntas` y `opciones_respuesta`
Banco de reactivos educativos clasificados por `modalidad` (`'adivina_animal'`, `'que_come'`, `'encuentra_habitat'`, `'relaciona_parejas'`) y `nivel_dificultad` (`'explorador'`, `'experto'`). El Juego 5 (*Desafío final*) selecciona aleatoriamente reactivos verificados de las modalidades anteriores.
