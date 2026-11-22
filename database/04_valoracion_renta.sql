-- ARDILA PROPERTY V5
-- Ejecutar UNA VEZ en HeidiSQL seleccionando ardila_onmarket.
-- No borra ni modifica la tabla propiedad ni comparable.
-- La renta mensual se registra por unidad incluso cuando todas son iguales.
USE ardila_onmarket;

CREATE TABLE IF NOT EXISTS propiedad_renta_config (
    id_propiedad INT UNSIGNED NOT NULL PRIMARY KEY,
    tipo_propiedad VARCHAR(20) NOT NULL,
    numero_unidades SMALLINT UNSIGNED NOT NULL,
    modalidad VARCHAR(15) NOT NULL,
    factor_renta DECIMAL(7,5) NOT NULL DEFAULT 0.01500,
    CONSTRAINT fk_renta_config_prop FOREIGN KEY (id_propiedad)
        REFERENCES propiedad(id_propiedad) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS propiedad_renta_unidad (
    id_propiedad INT UNSIGNED NOT NULL,
    numero_unidad SMALLINT UNSIGNED NOT NULL,
    renta_mensual DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (id_propiedad, numero_unidad),
    CONSTRAINT fk_renta_unidad_config FOREIGN KEY (id_propiedad)
        REFERENCES propiedad_renta_config(id_propiedad) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
