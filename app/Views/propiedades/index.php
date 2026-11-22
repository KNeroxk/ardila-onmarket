<?php
/** @var string $estado  @var string $busqueda  @var array $propiedades  @var int $enElOtro */
$enLinea = $estado === 'en_linea';
$base = $enLinea ? 'propiedades' : 'propiedades/descartadas';
$otraRuta = $enLinea ? 'propiedades/descartadas' : 'propiedades';
$otroNombre = $enLinea ? 'Descartadas' : 'En línea';
?>
<p><a class="enlace" href="<?= e(url('')) ?>">← Volver al panel</a></p>
<h1><?= $enLinea ? 'Propiedades en línea' : 'Propiedades descartadas' ?></h1>
<div class="modulo-panel">
<?php require __DIR__ . '/_menu.php'; ?>
<section class="contenido-panel">
    <form class="buscador" method="get" action="<?= e(url($base)) ?>" role="search">
        <label class="solo-lectores" for="q">Buscar por dirección</label>
        <input id="q" name="q" type="search" value="<?= e($busqueda) ?>" maxlength="100" placeholder="Buscar por dirección, calle, ciudad o ZIP…">
        <button class="btn btn-primario" type="submit">Buscar</button>
        <?php if ($busqueda !== ''): ?><a class="btn btn-claro" href="<?= e(url($base)) ?>">Limpiar</a><?php endif; ?>
    </form>

    <?php if ($busqueda !== '' && $enElOtro > 0): ?>
        <p class="aviso-busqueda">También hay <strong><?= (int) $enElOtro ?></strong> resultado(s) para «<?= e($busqueda) ?>» en <strong><?= e($otroNombre) ?></strong>.
            <a class="enlace" href="<?= e(url($otraRuta . '?q=' . rawurlencode($busqueda))) ?>">Verlos →</a></p>
    <?php endif; ?>

    <?php if (!$propiedades): ?>
        <div class="tarjeta vacio">
            <?php if ($busqueda !== ''): ?>
                <p>No se encontraron propiedades <?= $enLinea ? 'en línea' : 'descartadas' ?> para «<?= e($busqueda) ?>».</p>
            <?php else: ?>
                <p><?= $enLinea ? 'No hay propiedades en línea.' : 'No hay propiedades descartadas.' ?></p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="tarjeta">
            <p class="suave"><?= count($propiedades) ?> propiedad(es)<?= count($propiedades) >= 250 ? ' (se muestran las 250 más recientes; afina la búsqueda)' : '' ?>.</p>
            <div class="tabla-scroll"><table><thead><tr><th>Dirección</th><th>Precio</th><th>Hab.</th><th>Baños</th><th>sqft</th><th>Registró</th><th>Fecha</th><th><span class="solo-lectores">Acción</span></th></tr></thead><tbody>
            <?php foreach ($propiedades as $p): ?>
                <tr>
                    <td><?= e($p['direccion']) ?></td>
                    <td>US$ <?= number_format((float) $p['precio_lista'], 0, '.', ',') ?></td>
                    <td><?= e((string) ($p['habitaciones'] ?? '—')) ?></td>
                    <td><?= e((string) ($p['banos'] ?? '—')) ?></td>
                    <td><?= e((string) ($p['sqft'] ?? '—')) ?></td>
                    <td><?= e($p['registrado_por']) ?></td>
                    <td><?= e(substr((string) $p['fecha_registro'], 0, 10)) ?></td>
                    <td>
                        <form method="post" action="<?= e(url($enLinea ? 'propiedades/descartar' : 'propiedades/restaurar')) ?>">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="id" value="<?= (int) $p['id_propiedad'] ?>">
                            <input type="hidden" name="q" value="<?= e($busqueda) ?>">
                            <button class="btn btn-claro" type="submit"><?= $enLinea ? 'Descartar' : 'Restaurar' ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody></table></div>
        </div>
    <?php endif; ?>
</section>
</div>
