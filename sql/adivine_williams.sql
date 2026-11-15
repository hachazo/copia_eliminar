-- =============================================================================
--  Base de datos "adivine_williams"
--  Proyecto integrador: Adivine el número
--  Alumno: WILLIAMS
--  UNPSJB - Facultad de Ingeniería - Laboratorio de Programación y Lenguajes
--
--  Script de creación de la base y de todas las tablas.
--  Importación: mysql -u root < adivine_williams.sql
--  (en phpMyAdmin: Importar -> seleccionar este archivo)
-- =============================================================================

CREATE DATABASE IF NOT EXISTS adivine_williams
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE adivine_williams;

-- Se borran primero las tablas hijas para respetar el orden de las claves foráneas.
DROP TABLE IF EXISTS intentos;
DROP TABLE IF EXISTS partidas;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS paises;

-- -----------------------------------------------------------------------------
--  paises: catálogo de países de residencia para el formulario de registro.
-- -----------------------------------------------------------------------------
CREATE TABLE paises (
    id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(80)  NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uk_paises_nombre (nombre)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
--  usuarios: jugadores registrados. La clave se guarda encriptada (password_hash).
-- -----------------------------------------------------------------------------
CREATE TABLE usuarios (
    id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre_usuario    VARCHAR(30)  NOT NULL,
    email             VARCHAR(120) NOT NULL,
    clave_hash        VARCHAR(255) NOT NULL,
    fecha_nacimiento  DATE         NOT NULL,
    id_pais           INT UNSIGNED NOT NULL,
    fecha_registro    DATETIME     NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uk_usuarios_nombre_usuario (nombre_usuario),
    KEY idx_usuarios_email (email),
    KEY fk_usuarios_pais (id_pais),
    CONSTRAINT fk_usuarios_pais FOREIGN KEY (id_pais)
        REFERENCES paises (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
--  partidas: una fila por partida jugada.
--  El estado se guarda siempre en la base (y no en la sesión) porque una partida
--  interrumpida puede retomarse días después, en otro dispositivo.
--
--  estado:    en_curso | interrumpida | finalizada | perdida
--  resultado: acerto | no_acerto | vencida  (NULL mientras la partida no terminó)
--  rango_menos / rango_mas: Y y Z de la primera pista (X-Y , X+Z).
--  inicio_tramo: momento en que arrancó el tramo de juego en curso.
--                 NULL significa "reloj pausado" (partida interrumpida).
--  tiempo_segundos: tiempo efectivo acumulado de todos los tramos jugados.
-- -----------------------------------------------------------------------------
CREATE TABLE partidas (
    id                   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_usuario           INT UNSIGNED NOT NULL,
    nivel                ENUM('bajo', 'medio', 'alto') NOT NULL,
    numero_secreto       INT UNSIGNED NOT NULL,
    rango_menos          INT UNSIGNED NOT NULL,
    rango_mas            INT UNSIGNED NOT NULL,
    estado               ENUM('en_curso', 'interrumpida', 'finalizada', 'perdida') NOT NULL DEFAULT 'en_curso',
    resultado            ENUM('acerto', 'no_acerto', 'vencida') DEFAULT NULL,
    tiempo_segundos      INT UNSIGNED NOT NULL DEFAULT 0,
    inicio_tramo         DATETIME DEFAULT NULL,
    fecha_inicio         DATETIME NOT NULL,
    fecha_ultima_actividad DATETIME NOT NULL,
    fecha_fin            DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_partidas_usuario_estado (id_usuario, estado),
    KEY idx_partidas_ranking (nivel, resultado, tiempo_segundos),
    CONSTRAINT fk_partidas_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuarios (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
--  intentos: números arriesgados por partida, en orden.
--  La clave única garantiza que el número de intento no tenga huecos.
-- -----------------------------------------------------------------------------
CREATE TABLE intentos (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_partida INT UNSIGNED NOT NULL,
    nro_intento TINYINT UNSIGNED NOT NULL,
    numero    INT UNSIGNED NOT NULL,
    fecha_hora DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uk_intentos_partida_nro (id_partida, nro_intento),
    CONSTRAINT fk_intentos_partida FOREIGN KEY (id_partida)
        REFERENCES partidas (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
--  Catálogo de países (residencia del jugador).
-- -----------------------------------------------------------------------------
INSERT INTO paises (nombre) VALUES
    ('Afganistán'), ('Albania'), ('Alemania'), ('Andorra'), ('Angola'),
    ('Antigua y Barbuda'), ('Arabia Saudita'), ('Argelia'), ('Argentina'), ('Armenia'),
    ('Australia'), ('Austria'), ('Azerbaiyán'), ('Bahamas'), ('Bahréin'),
    ('Bangladesh'), ('Barbados'), ('Bélgica'), ('Belice'), ('Benín'),
    ('Bhután'), ('Bielorrusia'), ('Birmania'), ('Bolivia'), ('Bosnia y Herzegovina'),
    ('Botsuana'), ('Brasil'), ('Brunéi'), ('Bulgaria'), ('Burkina Faso'),
    ('Burundi'), ('Cabo Verde'), ('Camboya'), ('Camerún'), ('Canadá'),
    ('Catar'), ('República Centroafricana'), ('Chad'), ('Chile'), ('China'),
    ('Chipre'), ('Colombia'), ('Comoras'), ('Congo'), ('Corea del Norte'),
    ('Corea del Sur'), ('Costa de Marfil'), ('Costa Rica'), ('Croacia'), ('Cuba'),
    ('Dinamarca'), ('Dominica'), ('República Dominicana'), ('Ecuador'), ('Egipto'),
    ('El Salvador'), ('Emiratos Árabes Unidos'), ('Eritrea'), ('Esuatini'), ('Eslovaquia'),
    ('Eslovenia'), ('España'), ('Estados Unidos'), ('Estonia'), ('Etiopía'),
    ('Fiji'), ('Filipinas'), ('Finlandia'), ('Francia'), ('Gabón'),
    ('Gambia'), ('Georgia'), ('Ghana'), ('Grecia'), ('Granada'),
    ('Guatemala'), ('Guinea'), ('Guinea-Bisáu'), ('Guinea Ecuatorial'), ('Guyana'),
    ('Haití'), ('Honduras'), ('Hungría'), ('India'), ('Indonesia'),
    ('Irán'), ('Irak'), ('Irlanda'), ('Islandia'), ('Islas Marshall'),
    ('Islas Salomón'), ('Israel'), ('Italia'), ('Jamaica'), ('Japón'),
    ('Jordania'), ('Kazajistán'), ('Kenia'), ('Kirguistán'), ('Kiribati'),
    ('Kuwait'), ('Laos'), ('Lesoto'), ('Letonia'), ('Líbano'),
    ('Liberia'), ('Libia'), ('Liechtenstein'), ('Lituania'), ('Luxemburgo'),
    ('Macedonia del Norte'), ('Madagascar'), ('Malaui'), ('Malasia'), ('Maldivas'),
    ('Malí'), ('Malta'), ('Marruecos'), ('Mauricio'), ('Mauritania'),
    ('México'), ('Micronesia'), ('Moldavia'), ('Mónaco'), ('Mongolia'),
    ('Montenegro'), ('Mozambique'), ('Namibia'), ('Nauru'), ('Nepal'),
    ('Nicaragua'), ('Níger'), ('Nigeria'), ('Noruega'), ('Nueva Zelanda'),
    ('Omán'), ('Pakistán'), ('Palau'), ('Palestina'), ('Panamá'),
    ('Papúa Nueva Guinea'), ('Paraguay'), ('Países Bajos'), ('Perú'), ('Polonia'),
    ('Portugal'), ('Qatar'), ('Reino Unido'), ('República de Congo'), ('República Islámica de Mauritania'),
    ('Rumanía'), ('Rusia'), ('Ruanda'), ('San Cristóbal y Nieves'), ('San Marino'),
    ('San Vicente y las Granadinas'), ('Santa Lucía'), ('San Tomé y Príncipe'), ('Samoa'), ('Senegal'),
    ('Serbia'), ('Seychelles'), ('Sierra Leona'), ('Singapur'), ('Siria'),
    ('Somalia'), ('Sri Lanka'), ('Sudán'), ('Sudán del Sur'), ('Suecia'),
    ('Suiza'), ('Surinam'), ('Tailandia'), ('Tanzania'), ('Tayikistán'),
    ('Timor Oriental'), ('Togo'), ('Tonga'), ('Trinidad y Tobago'), ('Túnez'),
    ('Turkmenistán'), ('Turquía'), ('Tuvalu'), ('Ucrania'),
    ('Uganda'), ('Uruguay'), ('Uzbekistán'), ('Vanuatu'), ('Vaticano'),
    ('Venezuela'), ('Vietnam'), ('Yemen'), ('Yibuti'), ('Zambia'),
    ('Zimbabue');
