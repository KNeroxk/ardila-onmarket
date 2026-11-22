<?php /** @var string $seccion @var array $totales */ ?>
<aside class="ap-sidebar" aria-label="Navegación de propiedades">
  <a class="ap-side-brand" href="<?= e(url('propiedades')) ?>"><span class="ap-monogram">AP</span><span><strong>ARDILA</strong><small>PROPERTY MANAGER</small></span></a>
  <div class="ap-nav-label">GESTIÓN INMOBILIARIA</div>
  <nav class="ap-side-links">
    <a class="<?= $seccion==='en_linea'?'ap-active':'' ?>" href="<?= e(url('propiedades')) ?>"><span>⌂</span> En línea <em><?= (int)$totales['en_linea'] ?></em></a>
    <a class="<?= $seccion==='descartada'?'ap-active':'' ?>" href="<?= e(url('propiedades/descartadas')) ?>"><span>▤</span> Descartadas <em><?= (int)$totales['descartada'] ?></em></a>
    <a class="<?= $seccion==='nueva'?'ap-active':'' ?>" href="<?= e(url('propiedades/nueva')) ?>"><span>＋</span> Agregar propiedad</a>
  </nav>
  <div class="ap-side-footer"><span class="ap-side-dot"></span> Registro y seguimiento<br><small>On Market · Minnesota</small></div>
</aside>
