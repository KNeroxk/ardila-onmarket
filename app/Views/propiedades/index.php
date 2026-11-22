<?php
$enLinea=$estado==='en_linea';
$base=$enLinea?'propiedades':'propiedades/descartadas';
$otro=$enLinea?'propiedades/descartadas':'propiedades';
$otroNombre=$enLinea?'Descartadas':'En línea';
?>
<div class="ap-topline"><a href="<?= e(url('')) ?>">← Panel principal</a><span> / Propiedades / <?= $enLinea?'En línea':'Descartadas' ?></span></div>
<div class="ap-head"><div><div class="ap-eyebrow">ARDILA PROPERTY · PORTAFOLIO</div><h1><?= $enLinea?'Propiedades en línea':'Propiedades descartadas' ?></h1><p>Consulta, analiza y organiza los inmuebles registrados por tu equipo.</p></div><a class="ap-btn ap-btn-primary" href="<?= e(url('propiedades/nueva')) ?>">＋ Agregar propiedad</a></div>
<div class="ap-layout">
<?php require __DIR__.'/_menu.php'; ?>
<section class="ap-main">
<div class="ap-stats"><a class="ap-stat" href="<?= e(url('propiedades')) ?>"><span>PROPIEDADES EN LÍNEA</span><strong><?= (int)$totales['en_linea'] ?></strong><small>Portafolio activo</small></a><a class="ap-stat" href="<?= e(url('propiedades/descartadas')) ?>"><span>DESCARTADAS</span><strong><?= (int)$totales['descartada'] ?></strong><small>Historial disponible</small></a><div class="ap-stat"><span>RESULTADOS MOSTRADOS</span><strong><?= count($propiedades) ?></strong><small>Máximo 250 registros</small></div></div>
<div class="ap-card ap-list-card">
<div class="ap-list-top"><div><h2>Inventario de propiedades</h2><p>Selecciona una tarjeta para ver sus fotos, descripción y características.</p></div></div>
<form class="ap-search" method="get" action="<?= e(url($base)) ?>"><label class="ap-sr" for="q">Buscar por dirección</label><input id="q" type="search" name="q" maxlength="100" value="<?= e($busqueda) ?>" placeholder="Buscar por calle, ciudad o ZIP"><button type="submit" class="ap-btn ap-btn-primary">Buscar</button><?php if($busqueda!==''): ?><a class="ap-btn ap-btn-muted" href="<?= e(url($base)) ?>">Limpiar</a><?php endif; ?></form>
<?php if($busqueda!=='' && $enElOtro>0): ?><div class="ap-info">También se encontraron <?= (int)$enElOtro ?> resultado(s) en <b><?= e($otroNombre) ?></b>. <a href="<?= e(url($otro.'?q='.rawurlencode($busqueda))) ?>">Verlos</a></div><?php endif; ?>
<?php if(!$propiedades): ?><div class="ap-empty"><span>⌂</span><h3>No hay propiedades para mostrar</h3><p><?= $busqueda!==''?'Prueba con otra dirección o ZIP.':'Agrega tu primera propiedad para comenzar.' ?></p><a class="ap-btn ap-btn-primary" href="<?= e(url('propiedades/nueva')) ?>">Agregar propiedad</a></div>
<?php else: ?><div class="ap-property-grid">
<?php foreach($propiedades as $p): ?><article class="ap-property-card">
<a href="<?= e(url('propiedades/detalle?id='.(int)$p['id_propiedad'])) ?>" class="ap-property-photo">
<?php if(!empty($p['portada'])): ?><img loading="lazy" src="<?= e(url($p['portada'])) ?>" alt="Foto de <?= e($p['direccion']) ?>"><?php else: ?><div class="ap-placeholder"><span>⌂</span><small>Fotografía pendiente</small></div><?php endif; ?>
<span class="ap-chip <?= $enLinea?'ap-chip-live':'ap-chip-archived' ?>"><?= $enLinea?'En línea':'Descartada' ?></span>
</a>
<div class="ap-property-body"><div class="ap-price">US$ <?= number_format((float)$p['precio_lista'],0,',','.') ?></div><h3><a href="<?= e(url('propiedades/detalle?id='.(int)$p['id_propiedad'])) ?>"><?= e($p['direccion']) ?></a></h3><div class="ap-facts"><span>⌂ <?= $p['habitaciones']!==null?(int)$p['habitaciones']:'—' ?> hab.</span><span>◉ <?= $p['banos']!==null?e((string)$p['banos']):'—' ?> baños</span><span>▧ <?= $p['sqft']!==null?number_format((int)$p['sqft'],0,',','.'):'—' ?> sqft</span></div><div class="ap-property-foot"><small>Registrada por <?= e($p['registrado_por']) ?></small><a href="<?= e(url('propiedades/detalle?id='.(int)$p['id_propiedad'])) ?>">Ver detalle →</a></div></div>
</article><?php endforeach; ?>
</div><?php endif; ?>
</div>
</section></div>
