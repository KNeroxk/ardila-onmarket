-- Agrega el estado "en línea / descartada" a las propiedades.
-- Es seguro ejecutarlo más de una vez: solo agrega la columna si todavía no existe.
-- Ejecútalo en HeidiSQL (pestaña de consulta) si tu base ya estaba creada antes de este cambio.
USE ardila_onmarket;

SET @existe := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'propiedad' AND COLUMN_NAME = 'estado_listado'
);
SET @sql := IF(@existe = 0,
  "ALTER TABLE propiedad ADD COLUMN estado_listado ENUM('en_linea','descartada') NOT NULL DEFAULT 'en_linea' AFTER resultado_oferta, ADD KEY ix_propiedad_estado_listado (estado_listado)",
  'SELECT ''La columna estado_listado ya existe: no se hizo ningún cambio.'' AS aviso');
PREPARE instruccion FROM @sql;
EXECUTE instruccion;
DEALLOCATE PREPARE instruccion;
