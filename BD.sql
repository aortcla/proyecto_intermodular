CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS focas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  especie VARCHAR(80) NOT NULL,
  fecha_ingreso DATE NOT NULL,
  estado VARCHAR(30) NOT NULL,
  observaciones TEXT
);

INSERT INTO focas (nombre, especie, fecha_ingreso, estado, observaciones) VALUES
 ('Luna', 'Foca común', '2026-10-02', 'Crítico', 'Desnutrición severa'),
 ('Nilo', 'Foca gris', '2026-10-15', 'En recuperación', 'Herida por red de pesca'),
 ('Brisa', 'Foca monje', '2026-11-01', 'Grave', 'Deshidratación');
