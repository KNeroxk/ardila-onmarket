<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Database;

final class RegistroPropiedad
{
    public const EN_LINEA = 'en_linea';
    public const DESCARTADA = 'descartada';

    public static function listar(string $estado, string $busqueda = ''): array
    {
        [$filtro, $params] = self::filtroBusqueda($busqueda);
        $sql = 'SELECT p.id_propiedad, p.direccion, p.precio_lista, p.habitaciones, p.banos, p.sqft, p.tipo_remodelacion, p.fecha_registro, '
            . 'u.nombre AS registrado_por '
            . 'FROM propiedad p INNER JOIN usuario u ON u.id_usuario = p.id_usuario_registro '
            . 'WHERE p.estado_listado = :estado' . $filtro
            . ' ORDER BY p.fecha_registro DESC, p.id_propiedad DESC LIMIT 250';
        $st = Database::conexion()->prepare($sql);
        $st->execute(['estado' => $estado] + $params);
        return $st->fetchAll();
    }
    public static function contarCoincidencias(string $estado, string $busqueda): int
    {
        [$filtro, $params] = self::filtroBusqueda($busqueda);
        $st = Database::conexion()->prepare('SELECT COUNT(*) FROM propiedad p WHERE p.estado_listado=:estado' . $filtro);
        $st->execute(['estado'=>$estado] + $params);
        return (int) $st->fetchColumn();
    }
    public static function totales(): array
    {
        $tot = [self::EN_LINEA => 0, self::DESCARTADA => 0];
        $filas = Database::conexion()->query('SELECT estado_listado, COUNT(*) AS n FROM propiedad GROUP BY estado_listado')->fetchAll();
        foreach ($filas as $f) $tot[$f['estado_listado']] = (int) $f['n'];
        return $tot;
    }
    public static function cambiarEstado(int $id, string $estado): bool
    {
        $st = Database::conexion()->prepare('UPDATE propiedad SET estado_listado=:estado WHERE id_propiedad=:id AND estado_listado<>:actual');
        $st->execute(['estado'=>$estado,'actual'=>$estado,'id'=>$id]);
        return $st->rowCount() > 0;
    }
    public static function buscarPorDireccion(string $direccion): ?array
    {
        $st = Database::conexion()->prepare("SELECT id_propiedad, direccion, estado_listado FROM propiedad WHERE direccion_normalizada = LOWER(TRIM(REGEXP_REPLACE(REGEXP_REPLACE(:direccion, '[^A-Za-z0-9 ]', ''), ' +', ' '))) LIMIT 1");
        $st->execute(['direccion'=>$direccion]);
        $fila = $st->fetch();
        return $fila ?: null;
    }
    public static function estadoPorDireccion(string $direccion): ?string
    {
        return self::buscarPorDireccion($direccion)['estado_listado'] ?? null;
    }
    public static function crear(array $d): int
    {
        $sql = 'INSERT INTO propiedad (direccion, precio_lista, habitaciones, banos, garaje, sqft, taxes_anuales, ultimo_valor_compra, fecha_listado, tipo_remodelacion, descripcion, id_usuario_registro) VALUES (:direccion, :precio_lista, :habitaciones, :banos, :garaje, :sqft, :taxes_anuales, :ultimo_valor_compra, :fecha_listado, :tipo_remodelacion, :descripcion, :id_usuario_registro)';
        Database::conexion()->prepare($sql)->execute($d);
        return (int) Database::conexion()->lastInsertId();
    }
    /** Registra inmueble y comparables en una sola transacción. */
    public static function crearConComparables(array $datos, array $comparables, array $renta): int
    {
        $db = Database::conexion();
        $db->beginTransaction();
        try {
            $id = self::crear($datos);
            $st = $db->prepare('INSERT INTO comparable (id_propiedad, url, precio_venta) VALUES (:id_propiedad, :url, :precio)');
            foreach ($comparables as $c) {
                $st->execute(['id_propiedad'=>$id, 'url'=>$c['url'], 'precio'=>$c['precio']]);
            }
            RentaPropiedad::guardar($db,$id,$renta);
            $db->commit();
            return $id;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            throw $e;
        }
    }

    /** Reemplaza los comparables existentes de una propiedad en una transacción. */
    public static function reemplazarComparables(int $id, array $comparables): void
    {
        $db=Database::conexion();
        $db->beginTransaction();
        try {
            $del=$db->prepare('DELETE FROM comparable WHERE id_propiedad=:id');
            $del->execute(['id'=>$id]);
            $ins=$db->prepare('INSERT INTO comparable (id_propiedad, url, precio_venta) VALUES (:id,:url,:precio)');
            foreach ($comparables as $c) $ins->execute(['id'=>$id,'url'=>$c['url'],'precio'=>$c['precio']]);
            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            throw $e;
        }
    }

    public static function comparablesManuales(int $id): array
    {
        $st = Database::conexion()->prepare('SELECT id_comparable, url, precio_venta AS precio FROM comparable WHERE id_propiedad=:id ORDER BY id_comparable');
        $st->execute(['id'=>$id]);
        return $st->fetchAll();
    }

    public static function obtener(int $id): ?array
    {
        $st = Database::conexion()->prepare('SELECT p.*,u.nombre AS registrado_por FROM propiedad p JOIN usuario u ON u.id_usuario=p.id_usuario_registro WHERE p.id_propiedad=:id LIMIT 1');
        $st->execute(['id'=>$id]);
        return $st->fetch() ?: null;
    }
    private static function filtroBusqueda(string $busqueda): array
    {
        $busqueda = trim($busqueda);
        if ($busqueda === '') return ['', []];
        $normal = trim((string) preg_replace('/ +/', ' ', (string) preg_replace('/[^a-z0-9 ]/', '', mb_strtolower($busqueda))));
        $literal = '%' . addcslashes($busqueda, '\\%_') . '%';
        $limpio = '%' . addcslashes($normal !== '' ? $normal : $busqueda, '\\%_') . '%';
        return [' AND (p.direccion LIKE :q1 OR p.direccion_normalizada LIKE :q2)', ['q1'=>$literal, 'q2'=>$limpio]];
    }
}
