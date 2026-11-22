<?php
/** @var array $viejo */
$v=static fn(string $campo):string=>e((string)($viejo[$campo]??''));
$sel=static fn(string $campo,string $valor,string $defecto=''):string=>((string)($viejo[$campo]??$defecto))===$valor?' selected':'';
?>
<div class="ap-topline"><a href="<?= e(url('')) ?>">← Panel principal</a><span> / Propiedades / Agregar</span></div>
<div class="ap-head"><div><div class="ap-eyebrow">ARDILA PROPERTY · ON MARKET</div><h1>Agregar propiedad</h1><p>Registra un inmueble en tres pasos. Validaremos la dirección antes de continuar.</p></div></div>
<div class="ap-layout">
<?php require __DIR__.'/_menu.php'; ?>
<section class="ap-main">
  <div class="ap-stepper"><div class="ap-step is-current" data-mark="1"><b>1</b><span>Dirección</span></div><div class="ap-step" data-mark="2"><b>2</b><span>Características</span></div><div class="ap-step" data-mark="3"><b>3</b><span>Fotos y notas</span></div></div>
  <form id="ap-wizard" method="post" action="<?= e(url('propiedades/crear')) ?>" enctype="multipart/form-data" data-verificar="<?= e(url('propiedades/verificar-direccion')) ?>" novalidate>
    <?= csrf_campo() ?>
    <section class="ap-card ap-page" data-page="1">
      <div class="ap-card-title"><span class="ap-icon">⌖</span><div><h2>¿Dónde está ubicada?</h2><p>Primero comprobaremos si la propiedad ya existe en el sistema.</p></div></div>
      <div class="ap-field"><label for="direccion">Dirección completa <strong>*</strong></label><input id="direccion" name="direccion" type="text" minlength="8" maxlength="150" autocomplete="street-address" required placeholder="Ej.: 1621 Concord St N, South Saint Paul, MN 55075" value="<?= $v('direccion') ?>"><small>Incluye número, calle, ciudad, estado y código ZIP. La dirección debe ser única.</small></div>
      <div class="ap-info">ⓘ Si ya está registrada, te mostraremos si se encuentra en <b>En línea</b> o <b>Descartadas</b> y no podrás continuar.</div>
      <div class="ap-actions"><a class="ap-btn ap-btn-muted" href="<?= e(url('propiedades')) ?>">Cancelar</a><button class="ap-btn ap-btn-primary" type="button" id="ap-check">Verificar y continuar <span>→</span></button></div>
    </section>
    <section class="ap-card ap-page" data-page="2" hidden>
      <div class="ap-card-title"><span class="ap-icon">⌂</span><div><h2>Características del inmueble</h2><p>Completa la información del anuncio. Los montos se expresan en USD.</p></div></div>
      <div class="ap-form-grid">
        <div class="ap-field"><label for="precio_lista">Precio de lista (USD) <strong>*</strong></label><input type="number" min="1" max="4294967295" step="1" required id="precio_lista" name="precio_lista" placeholder="278000" value="<?= $v('precio_lista') ?>"><small>Solo números, sin comas ni símbolos.</small></div>
        <div class="ap-field"><label for="fecha_listado">Fecha de listado</label><input type="date" id="fecha_listado" name="fecha_listado" value="<?= $v('fecha_listado') ?>"></div>
        <div class="ap-field"><label for="habitaciones">Habitaciones</label><input type="number" min="0" max="255" id="habitaciones" name="habitaciones" placeholder="4" value="<?= $v('habitaciones') ?>"></div>
        <div class="ap-field"><label for="banos">Baños</label><input type="number" min="0" max="99.9" step="0.5" id="banos" name="banos" placeholder="2.5" value="<?= $v('banos') ?>"></div>
        <div class="ap-field"><label for="sqft">Área construida (sqft)</label><input type="number" min="0" id="sqft" name="sqft" placeholder="2136" value="<?= $v('sqft') ?>"></div>
        <div class="ap-field"><label for="garaje">Garaje</label><select id="garaje" name="garaje"><option value="no_se"<?= $sel('garaje','no_se','no_se') ?>>No se sabe</option><option value="si"<?= $sel('garaje','si') ?>>Sí</option><option value="no"<?= $sel('garaje','no') ?>>No</option></select></div>
        <div class="ap-field"><label for="taxes_anuales">Impuestos anuales (USD)</label><input type="number" min="0" id="taxes_anuales" name="taxes_anuales" placeholder="2700" value="<?= $v('taxes_anuales') ?>"></div>
        <div class="ap-field"><label for="ultimo_valor_compra">Último precio de compra (USD)</label><input type="number" min="0" id="ultimo_valor_compra" name="ultimo_valor_compra" placeholder="98000" value="<?= $v('ultimo_valor_compra') ?>"></div>
        <div class="ap-field ap-full"><label for="tipo_remodelacion">Nivel de remodelación estimado</label><select id="tipo_remodelacion" name="tipo_remodelacion"><option value=""<?= $sel('tipo_remodelacion','') ?>>Sin evaluar</option><option value="liviana"<?= $sel('tipo_remodelacion','liviana') ?>>Liviana</option><option value="mediana"<?= $sel('tipo_remodelacion','mediana') ?>>Mediana</option><option value="pesada"<?= $sel('tipo_remodelacion','pesada') ?>>Pesada</option></select><small>Liviana: acabados · Mediana: varias áreas · Pesada: remodelación integral.</small></div>
      </div>
      <div class="ap-actions"><button class="ap-btn ap-btn-muted" type="button" data-back="1">← Volver</button><button class="ap-btn ap-btn-primary" type="button" data-next="3">Continuar a fotografías →</button></div>
    </section>
    <section class="ap-card ap-page" data-page="3" hidden>
      <div class="ap-card-title"><span class="ap-icon">▧</span><div><h2>Fotografías y observaciones</h2><p>Las fotografías quedarán asociadas a la propiedad y aparecerán en su ficha.</p></div></div>
      <div class="ap-field"><label for="descripcion">Descripción y observaciones</label><textarea id="descripcion" name="descripcion" rows="5" maxlength="10000" placeholder="Estado del inmueble, reparaciones, información del anuncio, notas del analista…"><?= $v('descripcion') ?></textarea></div>
      <div class="ap-field"><label for="imagenes">Fotografías de la propiedad</label><label class="ap-dropzone" for="imagenes"><span>▧</span><b>Haz clic para seleccionar las imágenes</b><small>JPG, PNG o WEBP · máximo 8 fotografías · 5 MB cada una</small></label><input type="file" id="imagenes" name="imagenes[]" accept="image/jpeg,image/png,image/webp" multiple hidden><div id="ap-previews" class="ap-previews"></div></div>
      <div class="ap-info">La propiedad se guardará en <b>En línea</b> y quedará vinculada al usuario que inició sesión.</div>
      <div class="ap-actions"><button class="ap-btn ap-btn-muted" type="button" data-back="2">← Volver</button><button class="ap-btn ap-btn-primary" type="submit" id="ap-save">Guardar propiedad ✓</button></div>
    </section>
  </form>
</section>
</div>
<dialog id="ap-duplicate" class="ap-dialog"><div class="ap-modal-symbol">!</div><h2 id="ap-modal-title">Propiedad ya registrada</h2><p id="ap-modal-message"></p><div class="ap-modal-actions"><a id="ap-modal-go" class="ap-btn ap-btn-primary" href="<?= e(url('propiedades')) ?>">Ver propiedad</a><button type="button" class="ap-btn ap-btn-muted" id="ap-modal-close">Cerrar</button></div></dialog>
<script src="<?= e(asset('js/propiedades-v2.js')) ?>" defer></script>
