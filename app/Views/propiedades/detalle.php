<?php
$p=$propiedad;
$enLinea=$p['estado_listado']==='en_linea';
$money=static fn($valor):string=>$valor===null?'Sin registrar':'US$ '.number_format((float)$valor,0,',','.');
$comps = $comparables ?? [];
$totalComps=count($comps);
$sumaComps=array_reduce($comps,static fn(float $s,array $c):float=>$s+(float)$c['precio'],0.0);
$vdr=$totalComps>=3?$sumaComps/$totalComps:null;
$maxBid=$vdr===null?null:$vdr*0.70;
$taxPct=((float)($p['precio_lista']??0)>0 && $p['taxes_anuales']!==null)
  ? (float)$p['taxes_anuales']/(float)$p['precio_lista']*100 : null;
$diasMercado=null;
if (!empty($p['fecha_listado'])) {
    try {
      $zona=new \DateTimeZone('America/Chicago');
      $fechaInicio=new \DateTimeImmutable((string)$p['fecha_listado'], $zona);
      $hoy=new \DateTimeImmutable('today',$zona);
      if ($fechaInicio<=$hoy) $diasMercado=(int)$fechaInicio->diff($hoy)->format('%a');
    } catch (\Exception $e) { $diasMercado=null; }
}
$renta = $renta ?? null;
$nombresTipo=['single_family'=>'Single Family','duplex'=>'Duplex','triplex'=>'Triplex','fourplex'=>'Fourplex','multifamily'=>'Multifamily'];
$val=static fn($valor):string=>$valor===null||$valor===''?'Sin registrar':(string)$valor;
?>
<div class="ap-topline"><a href="<?= e(url('propiedades')) ?>">← Volver a propiedades</a><span> / Ficha #<?= (int)$p['id_propiedad'] ?></span></div>
<div class="ap-head"><div><div class="ap-eyebrow">ARDILA PROPERTY · FICHA DE INVERSIÓN</div><h1><?= e($p['direccion']) ?></h1><p><span class="ap-chip <?= $enLinea?'ap-chip-live':'ap-chip-archived' ?>"><?= $enLinea?'En línea':'Descartada' ?></span> · Registro: <?= e($p['fecha_registro']) ?></p></div><div class="ap-detail-price"><?= $money($p['precio_lista']) ?><small>Precio de lista</small></div></div>
<div class="ap-layout">
<?php require __DIR__.'/_menu.php'; ?>
<section class="ap-main ap-detail-stack">
  <article class="ap-card ap-detail-card">
    <div class="ap-section-heading"><div><div class="ap-eyebrow">VISTA PRINCIPAL</div><h2>Resumen de la propiedad</h2><p>Los datos más importantes para revisar rápidamente una oportunidad.</p></div><span class="ap-reference">#<?= (int)$p['id_propiedad'] ?></span></div>
    <div class="ap-summary-price"><span>PRECIO PUBLICADO</span><strong><?= $money($p['precio_lista']) ?></strong></div>
    <div class="ap-summary-facts">
      <div><span>Habitaciones</span><strong><?= e($val($p['habitaciones'])) ?></strong></div>
      <div><span>Baños</span><strong><?= e($val($p['banos'])) ?></strong></div>
      <div><span>Área construida</span><strong><?= $p['sqft']!==null?number_format((int)$p['sqft'],0,',','.').' sqft':'Sin registrar' ?></strong></div>
      <div><span>Remodelación</span><strong><?= e($p['tipo_remodelacion']?ucfirst((string)$p['tipo_remodelacion']):'Sin evaluar') ?></strong></div>
    </div>
    <div class="ap-brief-note"><strong>Observaciones</strong><p><?= $p['descripcion']!==null && trim((string)$p['descripcion'])!==''?nl2br(e((string)$p['descripcion'])):'No hay observaciones registradas.' ?></p></div>
    <details class="ap-more-details"><summary>Ver información completa de la propiedad <span aria-hidden="true">⌄</span></summary>
      <div class="ap-detail-grid">
        <div><span>Dirección</span><b><?= e($p['direccion']) ?></b></div>
        <div><span>Estado</span><b><?= $enLinea?'En línea':'Descartada' ?></b></div>
        <div><span>Precio de lista</span><b><?= $money($p['precio_lista']) ?></b></div>
        <div><span>Habitaciones</span><b><?= e($val($p['habitaciones'])) ?></b></div>
        <div><span>Baños</span><b><?= e($val($p['banos'])) ?></b></div>
        <div><span>Área construida</span><b><?= $p['sqft']!==null?number_format((int)$p['sqft'],0,',','.').' sqft':'Sin registrar' ?></b></div>
        <div><span>Garaje</span><b><?= e(['si'=>'Sí','no'=>'No','no_se'=>'No se sabe'][$p['garaje']]??'No se sabe') ?></b></div>
        <div><span>Impuestos anuales</span><b><?= $money($p['taxes_anuales']) ?></b></div>
        <div><span>Último precio de compra</span><b><?= $money($p['ultimo_valor_compra']) ?></b></div>
        <div><span>Fecha de listado</span><b><?= e($val($p['fecha_listado'])) ?></b></div>
        <div><span>Tipo de propiedad</span><b><?= $renta?e($nombresTipo[$renta['tipo_propiedad']] ?? $renta['tipo_propiedad']):'Sin registrar' ?></b></div>
        <div><span>Unidades</span><b><?= $renta?(int)$renta['numero_unidades']:'Sin registrar' ?></b></div>
        <div><span>Renta mensual total</span><b><?= $renta?$money($renta['total_mensual']):'Sin registrar' ?></b></div>
        <div><span>Remodelación estimada</span><b><?= e($p['tipo_remodelacion']?ucfirst((string)$p['tipo_remodelacion']):'Sin evaluar') ?></b></div>
        <div><span>Registrada por</span><b><?= e($p['registrado_por']) ?></b></div>
        <div><span>Fecha de registro</span><b><?= e($p['fecha_registro']) ?></b></div>
      </div>
    </details>
  </article>
  <article class="ap-card ap-manager-card" id="analisis-gerencia">
    <div class="ap-section-heading"><div><div class="ap-eyebrow">CÁLCULO CON DATOS REGISTRADOS</div><h2>Análisis para gerencia</h2><p>Indicadores calculados automáticamente con los datos guardados en esta propiedad.</p></div><span class="ap-pending"><?= $vdr===null?'Sin comparables':'Calculado' ?></span></div>
    <div class="ap-manager-preview">
      <div><span>Valor después de reparación (VDR / ARV) · promedio de <?= $totalComps ?> comparables</span><b><?= $vdr===null?'Sin calcular':$money($vdr) ?></b></div>
      <div><span>Oferta máxima (VDR × 70%)</span><b><?= $maxBid===null?'Sin calcular':$money($maxBid) ?></b></div>
      <div><span>Impuestos anuales / precio de lista × 100</span><b><?= $taxPct===null?'Sin datos suficientes':number_format($taxPct,2,',','.').' %' ?></b></div>
      <div><span>Días en el mercado (desde fecha de listado)</span><b><?= $diasMercado===null?'Sin fecha válida':$diasMercado.' días' ?></b></div>
      <div><span>Valor estimado por renta</span><b><?= $renta?$money($renta['valor_renta']):'Sin calcular' ?></b></div>
      <div><span>Renta mensual total · <?= $renta?(int)$renta['numero_unidades']:0 ?> unidad(es)</span><b><?= $renta?$money($renta['total_mensual']):'Sin registrar' ?></b></div>
    </div>
    <div class="ap-rent-summary" style="margin-top:14px">
      <strong>Valor estimado por renta:</strong>
      <?= $renta?$money($renta['valor_renta']):'Sin calcular' ?>
      <?php if($renta): ?> · <?= e($nombresTipo[$renta['tipo_propiedad']]??$renta['tipo_propiedad']) ?> · <?= (int)$renta['numero_unidades'] ?> unidad(es) · renta mensual total <?= $money($renta['total_mensual']) ?> · factor <?= e((string)$renta['factor_renta']) ?><?php endif; ?>
    </div>
    <details class="ap-more-details ap-analysis-details"><summary>Ver rentas por unidad y fórmula <span aria-hidden="true">⌄</span></summary>
      <?php if(!$renta): ?><p>Esta propiedad no tiene información de renta registrada.</p><?php else: ?>
        <div class="ap-comp-results">
          <?php foreach($renta['rentas'] as $unidad): ?>
          <div class="ap-comp-result"><span>Unidad <?= (int)$unidad['numero_unidad'] ?></span><strong><?= $money($unidad['renta_mensual']) ?> / mes</strong></div>
          <?php endforeach; ?>
          <div class="ap-comp-result ap-comp-total"><span>Renta mensual total</span><strong><?= $money($renta['total_mensual']) ?></strong><span>÷ <?= e((string)$renta['factor_renta']) ?> = <?= $money($renta['valor_renta']) ?></span></div>
        </div>
      <?php endif; ?>
    </details>
    <details class="ap-more-details ap-analysis-details"><summary>Agregar o actualizar rentas <span aria-hidden="true">⌄</span></summary>
      <div class="ap-comp-editor">
      <p>La renta mensual es estimada e ingresada manualmente. Puedes corregir el número de unidades y sus rentas sin recrear la propiedad.</p>
      <form method="post" action="<?= e(url('propiedades/renta')) ?>" data-rent-form>
        <?= csrf_campo() ?>
        <input type="hidden" name="id" value="<?= (int)$p['id_propiedad'] ?>">
        <div class="ap-form-grid">
          <div class="ap-field"><label for="tipo_propiedad">Tipo de propiedad *</label><select name="tipo_propiedad" id="tipo_propiedad" required>
            <option value="">Selecciona un tipo</option>
            <?php foreach($nombresTipo as $code=>$label): ?><option value="<?= e($code) ?>" <?= $renta && $renta['tipo_propiedad']===$code?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?>
          </select></div>
          <div class="ap-field"><label for="numero_unidades">Número de unidades *</label><input name="numero_unidades" id="numero_unidades" type="number" min="1" max="100" step="1" value="<?= (int)($renta['numero_unidades']??1) ?>" required></div>
          <div class="ap-field"><label for="modalidad_renta">Distribución de rentas *</label><select name="modalidad_renta" id="modalidad_renta"><option value="iguales" <?= !$renta || $renta['modalidad']==='iguales'?'selected':'' ?>>Iguales</option><option value="diferentes" <?= $renta && $renta['modalidad']==='diferentes'?'selected':'' ?>>Diferentes por unidad</option></select></div>
          <div class="ap-field"><label for="factor_renta">Factor *</label><input id="factor_renta" name="factor_renta" type="number" step="0.00001" min="0.001" max="0.1" value="<?= e((string)($renta['factor_renta']??'0.015')) ?>" required></div>
        </div>
        <div class="ap-field" id="ap-renta-igual"><label for="renta_igual">Renta mensual por unidad (USD) *</label><input id="renta_igual" name="renta_igual" type="number" min="0.01" step="0.01" max="999999999" required></div>
        <div id="ap-rentas-diferentes" class="ap-rent-unit-grid" hidden></div>
        <div class="ap-live-calc"><span>Renta mensual total</span><strong id="ap-preview-renta-total">Pendiente</strong><span>Valor por renta</span><strong id="ap-preview-valor-renta">Pendiente</strong></div>
        <div class="ap-actions"><button type="submit" class="ap-btn ap-btn-primary">Guardar rentas y recalcular</button></div>
      </form></div>
    </details>
    <script>window.__apRentasIniciales = <?= json_encode($renta?array_map(static fn($u)=>(string)$u['renta_mensual'],$renta['rentas']):[],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;</script>
    <script src="<?= e(asset('js/rentas-v5.js')) ?>" defer></script>
    <details class="ap-more-details ap-analysis-details"><summary>Ver comparables y cálculo del VDR <span aria-hidden="true">⌄</span></summary>
      <div class="ap-comp-results">
        <?php if (!$comps): ?><p>Esta propiedad no tiene comparables registrados. Los inmuebles existentes antes de V4 conservarán su ficha sin cálculos de VDR.</p><?php else: ?>
          <?php foreach ($comps as $i=>$c): ?>
            <div class="ap-comp-result"><span>Comparable <?= $i+1 ?></span><a href="<?= e($c['url']) ?>" target="_blank" rel="noopener noreferrer">Abrir fuente ↗</a><strong><?= $money($c['precio']) ?></strong></div>
          <?php endforeach; ?>
          <div class="ap-comp-result ap-comp-total"><span>Suma</span><strong><?= $money($sumaComps) ?></strong><span>÷ <?= $totalComps ?> = <?= $vdr===null?'Sin calcular':$money($vdr) ?></span></div>
        <?php endif; ?>
      </div>
    </details>
    <details class="ap-more-details ap-analysis-details"><summary>Agregar o actualizar comparables <span aria-hidden="true">⌄</span></summary>
      <div class="ap-comp-editor"><p>Registra o modifica los comparables de esta propiedad. Al guardar se sustituye la lista anterior y se recalcula el VDR (mínimo 3, máximo 10).</p>
        <form method="post" action="<?= e(url('propiedades/comparables')) ?>" id="ap-edit-comparables">
          <?= csrf_campo() ?>
          <input type="hidden" name="id" value="<?= (int)$p['id_propiedad'] ?>">
          <div id="ap-edit-comps">
          <?php $editRows=count($comps)>=3?$comps:array_fill(0,3,['url'=>'','precio'=>'']); foreach ($editRows as $i=>$c): ?>
            <div class="ap-comparable-row"><div class="ap-comparable-title"><strong>Comparable <span class="ap-comp-number"><?= $i+1 ?></span></strong><button type="button" class="ap-remove-comp">Eliminar</button></div>
              <div class="ap-form-grid"><div class="ap-field"><label>URL de la propiedad *</label><input type="url" required maxlength="500" name="comparables_url[]" value="<?= e($c['url']) ?>" placeholder="https://www.zillow.com/..."></div>
              <div class="ap-field"><label>Precio (USD) *</label><input type="number" min="1" max="4294967295" step="1" required name="comparables_precio[]" value="<?= e((string)$c['precio']) ?>"></div></div>
            </div>
          <?php endforeach; ?>
          </div>
          <div class="ap-comp-edit-actions"><button class="ap-btn ap-btn-muted" type="button" id="ap-edit-add">+ Añadir comparable</button><button class="ap-btn ap-btn-primary" type="submit">Guardar comparables y recalcular</button></div>
        </form>
      </div>
    </details>
    <script src="<?= e(asset('js/comparables-editar.js')) ?>" defer></script>
    <details class="ap-more-details ap-analysis-details"><summary>Presentación ejecutiva y futura API <span aria-hidden="true">⌄</span></summary>
      <div class="ap-api-notice">La API aún no está conectada. El VDR es el promedio simple de los precios aportados manualmente; no es una tasación verificada. Los días en mercado usan la fecha de listado y la fecha actual de Minnesota.</div>
      <p>Los cuatro indicadores pueden presentarse a gerencia. Más adelante, la API podrá obtener información de anuncios y ampliar los criterios de revisión sin alterar estas fórmulas.</p>
    </details>
  </article>
  <div class="ap-actions ap-detail-actions"><form method="post" action="<?= e(url($enLinea?'propiedades/descartar':'propiedades/restaurar')) ?>"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= (int)$p['id_propiedad'] ?>"><button type="submit" class="ap-btn ap-btn-muted"><?= $enLinea?'Mover a descartadas':'Restaurar a En línea' ?></button></form><a class="ap-btn ap-btn-primary" href="<?= e(url('propiedades')) ?>">Volver al inventario →</a></div>
</section></div>
