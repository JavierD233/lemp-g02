CREATE DATABASE IF NOT EXISTS lemp_g02 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lemp_g02;


CREATE TABLE IF NOT EXISTS categorias (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  descripcion VARCHAR(200)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS libros (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  autor VARCHAR(100) NOT NULL,
  anio SMALLINT,
  isbn VARCHAR(20),
  resumen TEXT,
  categoria_id INT UNSIGNED NOT NULL,
  CONSTRAINT fk_libros_categoria FOREIGN KEY (categoria_id)
    REFERENCES categorias(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categorias (nombre, descripcion) VALUES
('Novela', 'Narrativa de ficción'),
('Ciencia ficción', 'Futuros y tecnología'),
('Informática', 'Computación y sistemas'),
('Historia', 'Hechos y procesos históricos'),
('Poesía', 'Obras en verso');

INSERT INTO libros (titulo, autor, anio, isbn, resumen, categoria_id) VALUES
('Cien años de soledad', 'Gabriel García Márquez', 1967, '978-0307474728', 'Saga de la familia Buendía en Macondo.', 1),
('El Quijote', 'Miguel de Cervantes', 1605, '978-8420412146', 'Las aventuras de un hidalgo y su escudero.', 1),
('Huasipungo', 'Jorge Icaza', 1934, '978-9978180013', 'Novela indigenista ecuatoriana.', 1),
('Fundación', 'Isaac Asimov', 1951, '978-0553293357', 'La caída de un imperio galáctico.', 2),
('Dune', 'Frank Herbert', 1965, '978-0441172719', 'Intriga política en el planeta Arrakis.', 2),
('1984', 'George Orwell', 1949, '978-0451524935', 'Sociedad vigilada por el Gran Hermano.', 2),
('Sistemas operativos modernos', 'Andrew Tanenbaum', 2014, '978-0133591620', 'Fundamentos de sistemas operativos.', 3),
('UNIX y Linux', 'Evi Nemeth', 2017, '978-0134277554', 'Administración de sistemas Unix y Linux.', 3),
('Breve historia del Ecuador', 'Varios autores', 2010, '978-9978000000', 'Panorama histórico del país.', 4),
('Veinte poemas de amor', 'Pablo Neruda', 1924, '978-0140422320', 'Poemas de amor y desesperación.', 5),
('Hojas de hierba', 'Walt Whitman', 1855, '978-0486456767', 'Poemario fundacional.', 5);
