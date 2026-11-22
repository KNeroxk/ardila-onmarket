<?php
/** @var array $viejo */
$v = static fn(string $campo): string => e((string) ($viejo[$campo] ?? ''));
$sel = static fn(string $campo, string $valor, string $defecto = ''): string => ((string) ($viejo[$campo] ?? $defecto)) === $valor ? ' selected' : '';
?>
<p><a class="enlace" href="<?= e(url('')) ?>">← Volver al panel</a></p>
<h1>Agregar propiedad</h1>
<div class="modulo-panel">
<?php require __DIR__ . '/_menu.php'; ?>
<section class="contenido-panel">
<div class="tarjeta">
<p class="suave">Los campos con * son obligatorios. Montos en USD y superficies en pies cuadrados (sqft). El usuario responsable se registra automáticamente y la propiedad entra a <strong>En línea</strong>.</p>
<form method="post" action="<?= e(url('propiedades/crear')) ?>">
<?= csrf_campo() ?>
<div class="modulo-form-grid">
<div class="campo-ancho"><label for="direccion">Dirección completa *</label><input id="direccion" name="direccion" type="text" maxlength="150" minlength="8" value="<?= $v('direccion') ?>" placeholder="Ej.: 123 Main St, Saint Paul, MN 55104" required><small>Incluye número, calle, ciudad, estado y ZIP. No registres la misma dirección dos veces.</small></div>
<div><label for="precio_lista">Precio de lista (USD) *</label><input id="precio_lista" name="precio_lista" type="number" min="1" max="4294967295" step="1" value="<?= $v('precio_lista') ?>" required placeholder="Ej.: 145000"><small>Solo números, sin $ ni comas.</small></div>
<div><label for="fecha_listado">Fecha de listado</label><input id="fecha_listado" name="fecha_listado" type="date" value="<?= $v('fecha_listado') ?>"><small>Fecha en que se publicó el anuncio.</small></div>
<div><label for="habitaciones">Habitaciones</label><input id="habitaciones" name="habitaciones" type="number" min="0" max="255" step="1" value="<?= $v('habitaciones') ?>" placeholder="Ej.: 3"></div>
<div><label for="banos">Baños</label><input id="banos" name="banos" type="number" min="0" max="99.9" step="0.5" value="<?= $v('banos') ?>" placeholder="Ej.: 1.5"><small>Utiliza 1, 1.5, 2, 2.5, etc.</small></div>
<div><label for="sqft">Área construida (sqft)</label><input id="sqft" name="sqft" type="number" min="0" max="4294967295" step="1" value="<?= $v('sqft') ?>" placeholder="Ej.: 1400"></div>
<div><label for="garaje">Garaje</label><select id="garaje" name="garaje"><option value="no_se"<?= $sel('garaje', 'no_se', 'no_se') ?>>No se sabe</option><option value="si"<?= $sel('garaje', 'si') ?>>Sí</option><option value="no"<?= $sel('garaje', 'no') ?>>No</option></select></div>
<div><label for="taxes_anuales">Impuestos anuales (USD)</label><input id="taxes_anuales" name="taxes_anuales" type="number" min="0" max="4294967295" step="1" value="<?= $v('taxes_anuales') ?>" placeholder="Ej.: 2700"></div>
<div><label for="ultimo_valor_compra">Último precio de compra (USD)</label><input id="ultimo_valor_compra" name="ultimo_valor_compra" type="number" min="0" max="4294967295" step="1" value="<?= $v('ultimo_valor_compra') ?>" placeholder="Ej.: 98000"></div>
<div><label for="tipo_remodelacion">Nivel de remodelación estimado</label><select id="tipo_remodelacion" name="tipo_remodelacion"><option value=""<?= $sel('tipo_remodelacion', '') ?>>Sin evaluar</option><option value="liviana"<?= $sel('tipo_remodelacion', 'liviana') ?>>Liviana</option><option value="mediana"<?= $sel('tipo_remodelacion', 'mediana') ?>>Mediana</option><option value="pesada"<?= $sel('tipo_remodelacion', 'pesada') ?>>Pesada</option></select><small>Liviana: acabados. Mediana: varias áreas. Pesada: intervención integral. Es una estimación preliminar.</small></div>
<div class="campo-ancho"><label for="descripcion">Descripción y observaciones</label><textarea id="descripcion" name="descripcion" rows="4" maxlength="10000" placeholder="Estado del inmueble, reparaciones, información del anuncio y observaciones..."><?= $v('descripcion') ?></textarea></div>
</div>
<button class="btn btn-primario" type="submit">Guardar propiedad</button>
</form>
</div>
</section>
</div>
