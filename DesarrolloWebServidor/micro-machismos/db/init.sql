USE machismos_db;

SET NAMES utf8mb4;

SET CHARACTER SET utf8mb4;

CREATE TABLE machismos_table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(100) NOT NULL,
    contexto VARCHAR(50) NOT NULL,
    gravedad ENUM('baja', 'media', 'alta') NOT NULL
);

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "No te preocupes por eso, yo te lo explico mejor",
        "trabajo",
        "media"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Las chicas no suelen ser buenas en matemáticas",
        "escuela",
        "alta"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "¿Quién cuida a los niños mientras trabajas?",
        "hogar",
        "media"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Qué exagerada, solo era un comentario",
        "redes",
        "baja"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "¿No te gustaría un trabajo más tranquilo?",
        "trabajo",
        "media"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Las mujeres conducen peor",
        "ocio",
        "alta"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Déjame a mí, que estas cosas son de hombres",
        "hogar",
        "media"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Seguro que exageras, no es para tanto",
        "redes",
        "baja"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Pon tú la mesa, que se te da mejor",
        "hogar",
        "baja"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "¿No tienes novio? Con lo guapa que eres...",
        "ocio",
        "media"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Tú sonríe, que para hablar ya estamos nosotros",
        "trabajo",
        "alta"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Déjame conducir a mí, que conduces muy despacio",
        "ocio",
        "baja"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Ella que llame, que tiene voz más agradable",
        "trabajo",
        "baja"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Ya te ayudo yo con la tecnología, tranquila",
        "hogar",
        "media"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Eres demasiado sensible para estos temas",
        "trabajo",
        "media"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Las chicas son mejores para decorar la clase",
        "escuela",
        "baja"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "¿Te pongo yo la contraseña? Estas cosas son complicadas",
        "hogar",
        "baja"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Eres muy mandona para ser mujer",
        "trabajo",
        "alta"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Pídele a tu hermano que te acompañe, no vayas sola",
        "ocio",
        "media"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Tú encárgate de cuidar a los más pequeños",
        "escuela",
        "baja"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Con esa ropa vas llamando la atención",
        "ocio",
        "alta"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "¿Puedes sonreír para la foto del equipo?",
        "trabajo",
        "baja"
    );

INSERT INTO
    machismos_table (
        descripcion,
        contexto,
        gravedad
    )
VALUES (
        "Para ser una chica, no lo haces nada mal",
        "redes",
        "media"
    );