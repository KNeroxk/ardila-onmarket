<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\View;
use App\Models\RegistroPropiedad;
use PDOException;

final class PropiedadesController
{
    /** Entrada por defecto: propiedades en línea. */
    public function index(): void
    {
        $this->listado(RegistroPropiedad::EN_LINEA);
    }

    public function descartadas(): void
    {
        $this->listado(RegistroPropiedad::DESCARTADA);
    }

    public function nueva(): void
    {
        $viejo = $_SESSION['_viejo_propiedad'] ?? [];
        unset($_SESSION['_viejo_propiedad']);
        View::mostrar('propiedades/nueva', [
            'titulo' => 'Agregar propiedad',
            'viejo' => is_array($viejo) ? $viejo : [],
            'totales' => RegistroPropiedad::totales(),
            'seccion' => 'nueva',
        ]);
    }

    public function descartar(): void
    {
        $this->mover(RegistroPropiedad::DESCARTADA, 'La propiedad pasó a Descartadas.', 'propiedades');
    }

    public function restaurar(): void
    {
        $this->mover(RegistroPropiedad::EN_LINEA, 'La propiedad volvió a En línea.', 'propiedades/descartadas');
    }

    public function crear(): void
    {
        $campos = ['direccion', 'precio_lista', 'habitaciones', 'banos', 'garaje', 'sqft', 'taxes_anuales', 'ultimo_valor_compra', 'fecha_listado', 'tipo_remodelacion', 'descripcion'];
        $datos = [];
        foreach ($campos as $campo) {
            $datos[$campo] = trim((string) ($_POST[$campo] ?? ''));
        }
        if (mb_strlen($datos['direccion']) < 8 || mb_strlen($datos['direccion']) > 150) {
            $this->rechazar('Escribe una dirección completa (entre 8 y 150 caracteres).', $datos);
        }
        foreach (['precio_lista', 'habitaciones', 'sqft', 'taxes_anuales', 'ultimo_valor_compra'] as $campo) {
            if ($datos[$campo] !== '' && (!ctype_digit($datos[$campo]) || (float) $datos[$campo] > 4294967295)) {
                $this->rechazar('Revisa los campos numéricos: deben ser cantidades positivas sin signos ni comas.', $datos);
            }
        }
        if ($datos['precio_lista'] === '' || (int) $datos['precio_lista'] < 1 || ($datos['habitaciones'] !== '' && (int) $datos['habitaciones'] > 255)) {
            $this->rechazar('Precio obligatorio mayor que cero; habitaciones entre 0 y 255.', $datos);
        }
        if ($datos['banos'] !== '' && (!preg_match('/^\d{1,2}(\.\d)?$/', $datos['banos']) || (float) $datos['banos'] > 99.9)) {
            $this->rechazar('Baños debe ser un número válido, por ejemplo 1, 1.5 o 2.', $datos);
        }
        if (!in_array($datos['garaje'], ['si', 'no', 'no_se'], true) || !in_array($datos['tipo_remodelacion'], ['', 'liviana', 'mediana', 'pesada'], true)) {
            $this->rechazar('Selecciona opciones válidas de garaje y remodelación.', $datos);
        }
        if ($datos['fecha_listado'] !== '') {
            $fecha = \DateTimeImmutable::createFromFormat('!Y-m-d', $datos['fecha_listado']);
            if (!$fecha || $fecha->format('Y-m-d') !== $datos['fecha_listado']) {
                $this->rechazar('La fecha de listado no es válida.', $datos);
            }
        }
        if (mb_strlen($datos['descripcion']) > 10000) {
            $this->rechazar('La descripción no puede superar 10.000 caracteres.', $datos);
        }
        $original = $datos;
        foreach (['habitaciones', 'banos', 'sqft', 'taxes_anuales', 'ultimo_valor_compra', 'fecha_listado', 'tipo_remodelacion', 'descripcion'] as $campo) {
            if ($datos[$campo] === '') $datos[$campo] = null;
        }
        $datos['id_usuario_registro'] = (int) (usuario_actual()['id'] ?? 0);
        try {
            RegistroPropiedad::crear($datos);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $donde = RegistroPropiedad::estadoPorDireccion($original['direccion']) === RegistroPropiedad::DESCARTADA ? 'Descartadas' : 'En línea';
                $this->rechazar('Ya existe una propiedad con esa dirección: búscala en ' . $donde . '.', $original);
            }
            registrar_log('ERROR', 'Crear propiedad: ' . $e->getMessage());
            $this->rechazar('No fue posible guardar la propiedad.', $original);
        }
        flash('exito', 'Propiedad registrada correctamente.');
        redirigir('propiedades');
    }

    private function listado(string $estado): void
    {
        $busqueda = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 100);
        $otro = $estado === RegistroPropiedad::EN_LINEA ? RegistroPropiedad::DESCARTADA : RegistroPropiedad::EN_LINEA;
        $propiedades = RegistroPropiedad::listar($estado, $busqueda);
        View::mostrar('propiedades/index', [
            'titulo' => $estado === RegistroPropiedad::EN_LINEA ? 'Propiedades en línea' : 'Propiedades descartadas',
            'estado' => $estado,
            'seccion' => $estado,
            'busqueda' => $busqueda,
            'propiedades' => $propiedades,
            'totales' => RegistroPropiedad::totales(),
            // Si se busca algo y no está en este panel, avisa si existe en el otro (nunca se mezclan los listados).
            'enElOtro' => $busqueda !== '' ? RegistroPropiedad::contarCoincidencias($otro, $busqueda) : 0,
        ]);
    }

    private function mover(string $estado, string $mensaje, string $ruta): never
    {
        $id = (string) ($_POST['id'] ?? '');
        $busqueda = mb_substr(trim((string) ($_POST['q'] ?? '')), 0, 100);
        if (!ctype_digit($id) || (int) $id < 1) {
            flash('error', 'Propiedad no válida.');
        } elseif (RegistroPropiedad::cambiarEstado((int) $id, $estado)) {
            flash('exito', $mensaje);
        } else {
            flash('aviso', 'La propiedad ya estaba en ese listado o no existe.');
        }
        redirigir($ruta . ($busqueda !== '' ? '?q=' . rawurlencode($busqueda) : ''));
    }

    private function rechazar(string $mensaje, array $datos): never
    {
        $_SESSION['_viejo_propiedad'] = $datos;
        flash('error', $mensaje);
        redirigir('propiedades/nueva');
    }
}
