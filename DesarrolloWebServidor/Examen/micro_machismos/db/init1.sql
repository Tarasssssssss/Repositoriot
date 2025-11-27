SET NAMES machismos_db;
SET CHARACTER SET machismos_db;
CREATE TABLE machismos_table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(255) NOT NULL,
    contexto VARCHAR(50) NOT NULL,
    gravedad ENUM('baja', 'media', 'alta') NOT NULL
);

INSERT INTO obras (id, descripcion, contexto, gravedad) VALUES
(7,'No te enfades que te vas mas guapa cuando sonries','ocio','alta'),
(8,'Las chicas no suelen ser buenas en matematicas','escuela','alta'),
(12,'No te enfades que te vas mas guapa cuando sonries','ocio','alta'),
(17,'No te enfades que te vas mas guapa cuando sonries','trabajo','alta'),