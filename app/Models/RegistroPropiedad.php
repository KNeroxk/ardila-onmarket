<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Database;

final class RegistroPropiedad
{
    public const EN_LINEA = 'en_linea';
    public const DESCARTADA = 'descartada';

    /** Propiedades de un solo estado, con búsqueda opcional por dirección. */
    public static function listar(string $estado, string $busqueda = ''): array
    {
        [$filtro, $params] = self::filtroBusqueda($busqueda);
        $sql = 'SELECT p.id_propiedad, p.direccion, p.precio_lista, p.habitaciones, p.banos, p.sqft, p.tipo_remodelacion, p.fecha_registro, u.nombre AS registrado_por '
            . 'FROM propiedad p INNER JOIN usuario u ON u.id_usuario = p.id_usuario_registro '
            . 'WHERE p.estado_listado = :estado' . $filtro
            . ' ORDER BY p.fecha_registro DESC, p.id_propiedad DESC LIMIT 250';
        $st = Database::conexion()->prepare($sql);
        $st->execute(['estado' => $estado] + $params);
        return $st->fetchAll();
    }

    /** Cuántas propiedades coinciden con la búsqueda en un estado (para avisar si están en el otro panel). */
    public static function contarCoincidencias(string $estado, string $busqueda): int
    {
        [$filtro, $params] = self::filtroBusqueda($busqueda);
        $st = Database::conexion()->prepare('SELECT COUNT(*) FROM propiedad p WHERE p.estado_listado = :estado' . $filtro);
        $st->execute(['estado' => $estado] + $params);
        return (int) $st->fetchColumn();
    }

    /** @return array{en_linea:int,descartada:int} */
    public static function totales(): array
    {
        $tot = [self::EN_LINEA => 0, self::DESCARTADA => 0];
        $filas = Database::conexion()->query('SELECT estado_listado, COUNT(*) AS n FROM propiedad GROUP BY estado_listado')->fetchAll();
        foreach ($filas as $f) {
            $tot[$f['estado_listado']] = (int) $f['n'];
        }
        return $tot;
    }

    public static function cambiarEstado(int $id, string $estado): bool
    {
        $st = Database::conexion()->prepare('UPDATE propiedad SET estado_listado = :estado WHERE id_propiedad = :id AND estado_listado <> :estado2');
        $st->execute(['estado' => $estado, 'estado2' => $estado, 'id' => $id]);
        return $st->rowCount() > 0;
    }

    /** Estado de la propiedad que ya tiene esa dirección (o null si no existe). Usa la misma normalización que la columna calculada. */
    public static function estadoPorDireccion(string $direccion): ?string
    {
        $st = Database::conexion()->prepare("SELECT estado_listado FROM propiedad WHERE direccion_normalizada = LOWER(TRIM(REGEXP_REPLACE(REGEXP_REPLACE(:direccion, '[^A-Za-z0-9 ]', ''), ' +', ' '))) LIMIT 1");
        $st->execute(['direccion' => $direccion]);
        $estado = $st->fetchColumn();
        return $estado === false ? null : (string) $estado;
    }

    public static function crear(array $d): void
    {
        $sql = 'INSERT INTO propiedad (direccion, precio_lista, habitaciones, banos, garaje, sqft, taxes_anuales, ultimo_valor_compra, fecha_listado, tipo_remodelacion, descripcion, id_usuario_registro) VALUES (:direccion, :precio_lista, :habitaciones, :banos, :garaje, :sqft, :taxes_anuales, :ultimo_valor_compra, :fecha_listado, :tipo_remodelacion, :descripcion, :id_usuario_registro)';
        Database::conexion()->prepare($sql)->execute($d);
    }

    /**
     * Condición de búsqueda por dirección. Encuentra "123 main st" aunque se haya guardado como "123 Main St., Saint Paul".
     * @return array{0:string,1:array<string,string>}
     */
    private static function filtroBusqueda(string $busqueda): array
    {
        $busqueda = trim($busqueda);
        if ($busqueda === '') {
            return ['', []];
        }
        $normal = trim((string) preg_replace('/ +/', ' ', (string) preg_replace('/[^a-z0-9 ]/', '', mb_strtolower($busqueda))));
        $literal = '%' . addcslashes($busqueda, '\\%_') . '%';
        $limpio = '%' . addcslashes($normal !== '' ? $normal : $busqueda, '\\%_') . '%';
        return [' AND (p.direccion LIKE :q1 OR p.direccion_normalizada LIKE :q2)', ['q1' => $literal, 'q2' => $limpio]];
    }
}
