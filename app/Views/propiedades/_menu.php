<?php /** @var string $seccion  @var array $totales */ ?>
<aside class="menu-lateral" aria-label="Menú de propiedades">
    <a class="btn btn-primario" href="<?= e(url('propiedades/nueva')) ?>">+ Agregar propiedad</a>
    <nav>
        <a href="<?= e(url('propiedades')) ?>"<?= $seccion === 'en_linea' ? ' class="activo" aria-current="page"' : '' ?>>Propiedades en línea <span class="contador"><?= (int) $totales['en_linea'] ?></span></a>
        <a href="<?= e(url('propiedades/descartadas')) ?>"<?= $seccion === 'descartada' ? ' class="activo" aria-current="page"' : '' ?>>Descartadas <span class="contador"><?= (int) $totales['descartada'] ?></span></a>
    </nav>
</aside>
