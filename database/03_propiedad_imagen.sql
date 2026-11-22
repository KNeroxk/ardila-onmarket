-- Ejecutar UNA SOLA VEZ en HeidiSQL sobre ardila_onmarket (no elimina datos).
USE ardila_onmarket;
CREATE TABLE IF NOT EXISTS propiedad_imagen (
  id_imagen INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_propiedad INT UNSIGNED NOT NULL,
  ruta VARCHAR(255) NOT NULL,
  nombre_original VARCHAR(180) NULL,
  orden TINYINT UNSIGNED NOT NULL DEFAULT 0,
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_imagen),
  KEY ix_propiedad_imagen (id_propiedad),
  CONSTRAINT fk_propiedad_imagen FOREIGN KEY (id_propiedad)
    REFERENCES propiedad(id_propiedad) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
