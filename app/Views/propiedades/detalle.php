<?php
$p=$propiedad;
$enLinea=$p['estado_listado']==='en_linea';
$money=static fn($valor):string=>$valor===null?'Sin registrar':'US$ '.number_format((float)$valor,0,',','.');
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
        <div><span>Remodelación estimada</span><b><?= e($p['tipo_remodelacion']?ucfirst((string)$p['tipo_remodelacion']):'Sin evaluar') ?></b></div>
        <div><span>Registrada por</span><b><?= e($p['registrado_por']) ?></b></div>
        <div><span>Fecha de registro</span><b><?= e($p['fecha_registro']) ?></b></div>
      </div>
    </details>
  </article>
  <article class="ap-card ap-manager-card" id="analisis-gerencia">
    <div class="ap-section-heading"><div><div class="ap-eyebrow">PRÓXIMA INTEGRACIÓN · API</div><h2>Análisis para gerencia</h2><p>Un espacio separado para presentar una recomendación de inversión a tu jefe.</p></div><span class="ap-pending">Pendiente</span></div>
    <div class="ap-manager-preview">
      <div><span>Valor después de reparación (VDR / ARV)</span><b>Sin calcular</b></div>
      <div><span>Reparaciones estimadas</span><b>Sin calcular</b></div>
      <div><span>Oferta máxima (70% VDR − reparaciones)</span><b>Sin calcular</b></div>
      <div><span>Clasificación de oportunidad</span><b>Pendiente de análisis</b></div>
    </div>
    <details class="ap-more-details ap-analysis-details"><summary>Ver estructura del futuro análisis <span aria-hidden="true">⌄</span></summary>
      <div class="ap-api-notice">La API todavía no está conectada. Esta sección es un esquema visual: no consulta fuentes externas, no crea comparables ni genera recomendaciones automáticas.</div>
      <p>El análisis se organizará en: datos de la propiedad, comparables y fuentes, VDR/ARV, presupuesto de reparaciones, oferta máxima, riesgos, clasificación y recomendación para gerencia.</p>
    </details>
  </article>
  <div class="ap-actions ap-detail-actions"><form method="post" action="<?= e(url($enLinea?'propiedades/descartar':'propiedades/restaurar')) ?>"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= (int)$p['id_propiedad'] ?>"><button type="submit" class="ap-btn ap-btn-muted"><?= $enLinea?'Mover a descartadas':'Restaurar a En línea' ?></button></form><a class="ap-btn ap-btn-primary" href="<?= e(url('propiedades')) ?>">Volver al inventario →</a></div>
</section></div>
