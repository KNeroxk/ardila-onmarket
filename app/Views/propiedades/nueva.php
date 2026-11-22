<?php
/** @var array $viejo */
$v=static fn(string $campo):string=>e((string)($viejo[$campo]??''));
$sel=static fn(string $campo,string $valor,string $defecto=''):string=>((string)($viejo[$campo]??$defecto))===$valor?' selected':'';
?>
<div class="ap-topline"><a href="<?= e(url('')) ?>">← Panel principal</a><span> / Propiedades / Agregar</span></div>
<div class="ap-head"><div><div class="ap-eyebrow">ARDILA PROPERTY · ON MARKET</div><h1>Agregar propiedad</h1><p>Registra un inmueble en cinco pasos, sin necesidad de fotografías. Validaremos la dirección antes de continuar.</p></div></div>
<div class="ap-layout">
<?php require __DIR__.'/_menu.php'; ?>
<section class="ap-main">
  <div class="ap-stepper"><div class="ap-step is-current" data-mark="1"><b>1</b><span>Dirección</span></div><div class="ap-step" data-mark="2"><b>2</b><span>Características</span></div><div class="ap-step" data-mark="3"><b>3</b><span>Tipo y rentas</span></div><div class="ap-step" data-mark="4"><b>4</b><span>Comparables</span></div><div class="ap-step" data-mark="5"><b>5</b><span>Observaciones</span></div></div>
  <form id="ap-wizard" method="post" action="<?= e(url('propiedades/crear')) ?>" data-verificar="<?= e(url('propiedades/verificar-direccion')) ?>" novalidate>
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
      <div class="ap-actions"><button class="ap-btn ap-btn-muted" type="button" data-back="1">← Volver</button><button class="ap-btn ap-btn-primary" type="button" data-next="3">Continuar a tipo y rentas →</button></div>
    </section>
    <section class="ap-card ap-page" data-page="3" hidden>
      <div class="ap-card-title"><span class="ap-icon">$</span><div><h2>Tipo de propiedad y valoración por renta</h2><p>Define las unidades y su renta mensual estimada. Calcularemos el valor de compra por renta.</p></div></div>
      <div class="ap-form-grid">
        <div class="ap-field"><label for="tipo_propiedad">Tipo de propiedad <strong>*</strong></label><select name="tipo_propiedad" id="tipo_propiedad" required>
          <option value="">Selecciona un tipo</option>
          <option value="single_family">Single Family (1 unidad)</option>
          <option value="duplex">Duplex (2 unidades)</option>
          <option value="triplex">Triplex (3 unidades)</option>
          <option value="fourplex">Fourplex (4 unidades)</option>
          <option value="multifamily">Multifamily (5 o más unidades)</option>
        </select></div>
        <div class="ap-field"><label for="numero_unidades">Número de unidades <strong>*</strong></label><input id="numero_unidades" name="numero_unidades" type="number" min="1" max="100" step="1" value="1" required readonly><small>Solo editable si seleccionas Multifamily (5 a 100).</small></div>
        <div class="ap-field"><label for="modalidad_renta">¿Todas las unidades tienen la misma renta? <strong>*</strong></label><select name="modalidad_renta" id="modalidad_renta" required><option value="iguales">Sí, renta igual por unidad</option><option value="diferentes">No, rentas diferentes por unidad</option></select></div>
        <div class="ap-field"><label for="factor_renta">Factor de valoración <strong>*</strong></label><input type="number" id="factor_renta" name="factor_renta" value="0.015" min="0.001" max="0.1" step="0.00001" required><small>Predeterminado: 0.015 (1,5 % mensual). Puede ajustarse según el inmueble.</small></div>
      </div>
      <div id="ap-renta-igual" class="ap-field"><label for="renta_igual">Renta mensual por unidad (USD) <strong>*</strong></label><input id="renta_igual" name="renta_igual" type="number" min="0.01" max="999999999" step="0.01" placeholder="1500" required></div>
      <div id="ap-rentas-diferentes" class="ap-rent-unit-grid" hidden></div>
      <div class="ap-live-calc" aria-live="polite"><span>Renta mensual total</span><strong id="ap-preview-renta-total">Pendiente</strong><span>Valor estimado por renta (total ÷ factor)</span><strong id="ap-preview-valor-renta">Pendiente</strong></div>
      <div class="ap-info">Ejemplo: Triplex, US$1.500 por unidad → US$4.500 de renta mensual total ÷ 0.015 = <b>US$300.000</b>. Este cálculo es una referencia y no equivale a una tasación.</div>
      <div class="ap-actions"><button class="ap-btn ap-btn-muted" type="button" data-back="2">← Volver</button><button class="ap-btn ap-btn-primary" type="button" data-next="4">Continuar a comparables →</button></div>
    </section>
    <section class="ap-card ap-page" data-page="4" hidden>
      <div class="ap-card-title"><span class="ap-icon">≋</span><div><h2>Comparables para calcular el VDR / ARV</h2><p>Registra al menos tres propiedades comparables. El promedio de sus precios será el VDR calculado.</p></div></div>
      <div class="ap-info">Registra el enlace de cada anuncio y su precio en USD. Estos datos son aportados manualmente; la aplicación no consulta ni valida los anuncios en páginas externas.</div>
      <div id="ap-comparables" class="ap-comparables">
        <?php for ($i=0;$i<3;$i++): ?>
        <div class="ap-comparable-row">
          <div class="ap-comparable-title"><strong>Comparable <span class="ap-comp-number"><?= $i+1 ?></span></strong><button type="button" class="ap-remove-comp" aria-label="Eliminar comparable">Eliminar</button></div>
          <div class="ap-form-grid">
            <div class="ap-field"><label>URL de la propiedad <strong>*</strong></label><input type="url" name="comparables_url[]" placeholder="https://www.zillow.com/..." maxlength="500" required></div>
            <div class="ap-field"><label>Precio comparable (USD) <strong>*</strong></label><input type="number" name="comparables_precio[]" class="ap-comp-price" min="1" max="4294967295" step="1" placeholder="300000" required></div>
          </div>
        </div>
        <?php endfor; ?>
      </div>
      <button class="ap-btn ap-btn-muted" type="button" id="ap-add-comparable">+ Añadir comparable (máximo 10)</button>
      <div class="ap-live-calc" aria-live="polite"><span>VDR / ARV (promedio)</span><strong id="ap-preview-vdr">Pendiente</strong><span>Oferta máxima (VDR × 70%)</span><strong id="ap-preview-max">Pendiente</strong></div>
      <div class="ap-actions"><button class="ap-btn ap-btn-muted" type="button" data-back="3">← Volver</button><button class="ap-btn ap-btn-primary" type="button" data-next="5">Continuar a observaciones →</button></div>
    </section>
    <section class="ap-card ap-page" data-page="5" hidden>
      <div class="ap-card-title"><span class="ap-icon">▧</span><div><h2>Descripción y observaciones</h2><p>Deja información que ayude a evaluar el inmueble y preparar el análisis para gerencia.</p></div></div>
      <div class="ap-field"><label for="descripcion">Descripción y observaciones</label><textarea id="descripcion" name="descripcion" rows="5" maxlength="10000" placeholder="Estado del inmueble, reparaciones, información del anuncio, notas del analista…"><?= $v('descripcion') ?></textarea></div>
      <div class="ap-info">La propiedad se guardará en <b>En línea</b> y quedará vinculada al usuario que inició sesión.</div>
      <div class="ap-actions"><button class="ap-btn ap-btn-muted" type="button" data-back="4">← Volver</button><button class="ap-btn ap-btn-primary" type="submit" id="ap-save">Guardar propiedad ✓</button></div>
    </section>
  </form>
</section>
</div>
<dialog id="ap-duplicate" class="ap-dialog"><div class="ap-modal-symbol">!</div><h2 id="ap-modal-title">Propiedad ya registrada</h2><p id="ap-modal-message"></p><div class="ap-modal-actions"><a id="ap-modal-go" class="ap-btn ap-btn-primary" href="<?= e(url('propiedades')) ?>">Ver propiedad</a><button type="button" class="ap-btn ap-btn-muted" id="ap-modal-close">Cerrar</button></div></dialog>
<script src="<?= e(asset('js/propiedades-v2.js')) ?>" defer></script>
<script src="<?= e(asset('js/rentas-v5.js')) ?>" defer></script>
