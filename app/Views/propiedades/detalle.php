<?php
$p=$propiedad;
$enLinea=$p['estado_listado']==='en_linea';
$money=static fn($valor):string=>$valor===null?'Sin registrar':'US$ '.number_format((float)$valor,0,',','.');
$val=static fn($valor):string=>$valor===null||$valor===''?'Sin registrar':(string)$valor;
?>
<div class="ap-topline"><a href="<?= e(url('propiedades')) ?>">← Volver a propiedades</a><span> / Ficha #<?= (int)$p['id_propiedad'] ?></span></div>
<div class="ap-head"><div><div class="ap-eyebrow">FICHA INMOBILIARIA · #<?= (int)$p['id_propiedad'] ?></div><h1><?= e($p['direccion']) ?></h1><p><span class="ap-chip <?= $enLinea?'ap-chip-live':'ap-chip-archived' ?>"><?= $enLinea?'En línea':'Descartada' ?></span> Registrada por <?= e($p['registrado_por']) ?> · <?= e($p['fecha_registro']) ?></p></div><div class="ap-detail-price"><?= $money($p['precio_lista']) ?><small>Precio de lista</small></div></div>
<div class="ap-layout">
<?php require __DIR__.'/_menu.php'; ?>
<section class="ap-main">
<div class="ap-card ap-detail-card">
<?php if($imagenes): ?>
<div class="ap-gallery"><a class="ap-gallery-hero" href="<?= e(url($imagenes[0]['ruta'])) ?>" target="_blank" rel="noopener"><img src="<?= e(url($imagenes[0]['ruta'])) ?>" alt="Fotografía principal de la propiedad"></a><div class="ap-gallery-thumbs"><?php foreach(array_slice($imagenes,1) as $img): ?><a target="_blank" rel="noopener" href="<?= e(url($img['ruta'])) ?>"><img loading="lazy" src="<?= e(url($img['ruta'])) ?>" alt="Fotografía adicional de propiedad"></a><?php endforeach; ?></div></div>
<?php else: ?><div class="ap-gallery-empty"><span>⌂</span><p>Esta propiedad todavía no tiene fotografías.</p></div><?php endif; ?>
<h2>Información de la propiedad</h2><div class="ap-detail-grid">
<div><span>Habitaciones</span><b><?= e($val($p['habitaciones'])) ?></b></div><div><span>Baños</span><b><?= e($val($p['banos'])) ?></b></div><div><span>Área construida</span><b><?= $p['sqft']!==null?number_format((int)$p['sqft'],0,',','.').' sqft':'Sin registrar' ?></b></div><div><span>Garaje</span><b><?= e(['si'=>'Sí','no'=>'No','no_se'=>'No se sabe'][$p['garaje']]??'No se sabe') ?></b></div><div><span>Impuestos anuales</span><b><?= $money($p['taxes_anuales']) ?></b></div><div><span>Último precio de compra</span><b><?= $money($p['ultimo_valor_compra']) ?></b></div><div><span>Fecha de listado</span><b><?= e($val($p['fecha_listado'])) ?></b></div><div><span>Remodelación estimada</span><b><?= e($p['tipo_remodelacion']?ucfirst((string)$p['tipo_remodelacion']):'Sin evaluar') ?></b></div>
</div><div class="ap-notes"><h2>Descripción y observaciones</h2><p><?= $p['descripcion']!==null && trim((string)$p['descripcion'])!==''?nl2br(e((string)$p['descripcion'])):'Sin observaciones registradas.' ?></p></div>
<div class="ap-actions">
<form method="post" action="<?= e(url($enLinea?'propiedades/descartar':'propiedades/restaurar')) ?>"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= (int)$p['id_propiedad'] ?>"><button type="submit" class="ap-btn ap-btn-muted"><?= $enLinea?'Mover a descartadas':'Restaurar a En línea' ?></button></form>
<a class="ap-btn ap-btn-primary" href="<?= e(url('propiedades')) ?>">Volver al inventario →</a>
</div>
</div></section></div>
