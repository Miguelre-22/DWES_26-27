-- Catálogos sin dependencias.
CREATE TABLE planetas (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL CHECK (char_length(trim(nombre)) BETWEEN 1 AND 80)
);

CREATE TABLE facciones (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL CHECK (char_length(trim(nombre)) BETWEEN 1 AND 80)
);

CREATE TABLE naves (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL CHECK (char_length(trim(nombre)) BETWEEN 1 AND 80)
);

CREATE TABLE personajes (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL CHECK (char_length(trim(nombre)) BETWEEN 1 AND 80)
);

-- Las claves foráneas no llevan ON DELETE: PostgreSQL rechaza (23503)
-- el borrado de una fila mientras otra la referencie.
CREATE TABLE bases (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL CHECK (char_length(trim(nombre)) BETWEEN 1 AND 80),
    planeta_id INTEGER NOT NULL REFERENCES planetas (id)
);

CREATE TABLE expediciones (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL CHECK (char_length(trim(nombre)) BETWEEN 1 AND 80),
    fecha_salida DATE NOT NULL,
    base_id INTEGER NOT NULL REFERENCES bases (id),
    faccion_id INTEGER NOT NULL REFERENCES facciones (id),
    nave_id INTEGER NOT NULL REFERENCES naves (id)
);

-- La clave compuesta evita repetir a un personaje en la misma expedición.
CREATE TABLE participaciones (
    expedicion_id INTEGER NOT NULL REFERENCES expediciones (id),
    personaje_id INTEGER NOT NULL REFERENCES personajes (id),
    cometido VARCHAR(80) NOT NULL CHECK (char_length(trim(cometido)) BETWEEN 1 AND 80),
    PRIMARY KEY (expedicion_id, personaje_id)
);
